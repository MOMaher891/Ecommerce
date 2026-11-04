<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Address;
use App\Models\CartItem;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Notifications\OrderConfirmationNotification;
use App\Traits\ApiResponseTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    use ApiResponseTrait;

    /**
     * Preview checkout totals, coupon discounts, and shipping fees.
     */
    public function preview(Request $request): JsonResponse
    {
        $user = $request->user();
        $couponCode = $request->input('coupon_code');

        $cartItems = CartItem::where('user_id', $user->id)
            ->with(['product', 'variant'])
            ->get();

        if ($cartItems->isEmpty()) {
            return $this->errorResponse('Your shopping bag is empty.', 400);
        }

        $subtotal = 0.0;
        foreach ($cartItems as $item) {
            $unitPrice = $item->variant
                ? (float) ($item->product->price + $item->variant->additional_price)
                : (float) $item->product->price;
            $subtotal += $unitPrice * $item->quantity;
        }

        $discountAmount = 0.0;
        $appliedCoupon = null;
        $couponError = null;

        if ($couponCode) {
            $discount = Discount::where('code', strtoupper(trim($couponCode)))->first();
            if ($discount && $discount->isValidForSubtotal($subtotal, $couponError)) {
                $discountAmount = $discount->calculateDiscount($subtotal);
                $appliedCoupon = [
                    'code' => $discount->code,
                    'type' => $discount->type,
                    'value' => (float) $discount->value,
                    'discount_amount' => round($discountAmount, 2),
                ];
            } else {
                $couponError = $couponError ?: 'Invalid coupon code.';
            }
        }

        // Complimentary shipping on orders over $200
        $shippingFee = ($subtotal - $discountAmount) >= 200 ? 0.00 : 15.00;
        $total = max(0, ($subtotal - $discountAmount) + $shippingFee);

        return $this->successResponse([
            'items_count' => $cartItems->sum('quantity'),
            'subtotal' => round($subtotal, 2),
            'discount_amount' => round($discountAmount, 2),
            'shipping_fee' => round($shippingFee, 2),
            'total' => round($total, 2),
            'coupon' => $appliedCoupon,
            'coupon_error' => $couponError,
        ]);
    }

    /**
     * Process checkout with transactional safety and stock locks.
     */
    public function checkout(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        // 1. Strict verification guard
        if (! $user->hasVerifiedEmail()) {
            return $this->errorResponse(
                'Please verify your email address before placing an order. A 6-digit OTP code was sent to your registered Gmail.',
                403,
                ['requires_verification' => true]
            );
        }

        $validated = $request->validate([
            'address_id' => ['nullable', 'exists:addresses,id'],
            'new_address' => ['nullable', 'array'],
            'new_address.recipient_name' => ['required_with:new_address', 'string', 'max:255'],
            'new_address.phone_number' => ['required_with:new_address', 'string', 'regex:/^(\+20|0)?1[0125][0-9]{8}$/'],
            'new_address.governorate' => ['required_with:new_address', 'string', Rule::in(AddressController::EGYPT_GOVERNORATES)],
            'new_address.city' => ['required_with:new_address', 'string', 'max:100'],
            'new_address.street_address' => ['required_with:new_address', 'string', 'max:500'],
            'new_address.building_number' => ['nullable', 'string', 'max:50'],
            'new_address.floor_apartment' => ['nullable', 'string', 'max:50'],
            'new_address.notes' => ['nullable', 'string', 'max:500'],
            'coupon_code' => ['nullable', 'string'],
            'payment_method' => ['required', 'string', Rule::in(['Cash on Delivery', 'Card'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $order = DB::transaction(function () use ($user, $validated) {
                // Resolve shipping address
                $shippingData = null;
                if (! empty($validated['address_id'])) {
                    $address = Address::where('user_id', $user->id)->findOrFail($validated['address_id']);
                    $shippingData = [
                        'recipient_name' => $address->recipient_name,
                        'phone_number' => $address->phone_number,
                        'governorate' => $address->governorate,
                        'city' => $address->city,
                        'street_address' => $address->street_address,
                        'building_number' => $address->building_number,
                        'floor_apartment' => $address->floor_apartment,
                        'notes' => $address->notes,
                    ];
                } elseif (! empty($validated['new_address'])) {
                    $new = $validated['new_address'];
                    $shippingData = [
                        'recipient_name' => $new['recipient_name'],
                        'phone_number' => $new['phone_number'],
                        'governorate' => $new['governorate'],
                        'city' => $new['city'],
                        'street_address' => $new['street_address'],
                        'building_number' => $new['building_number'] ?? null,
                        'floor_apartment' => $new['floor_apartment'] ?? null,
                        'notes' => $new['notes'] ?? null,
                    ];

                    // Optionally save to address book
                    $user->addresses()->create([
                        ...$shippingData,
                        'is_default' => $user->addresses()->count() === 0,
                    ]);
                } else {
                    $default = $user->defaultAddress ?? $user->addresses()->first();
                    if (! $default) {
                        throw new Exception('No shipping address provided or found on profile.');
                    }
                    $shippingData = [
                        'recipient_name' => $default->recipient_name,
                        'phone_number' => $default->phone_number,
                        'governorate' => $default->governorate,
                        'city' => $default->city,
                        'street_address' => $default->street_address,
                        'building_number' => $default->building_number,
                        'floor_apartment' => $default->floor_apartment,
                        'notes' => $default->notes,
                    ];
                }

                // Lock cart items for atomic stock check
                $cartItems = CartItem::where('user_id', $user->id)
                    ->with(['product', 'variant'])
                    ->lockForUpdate()
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new Exception('Your shopping bag is empty.');
                }

                $subtotal = 0.0;
                $itemsToCreate = [];

                foreach ($cartItems as $item) {
                    // Lock product and variant rows
                    $product = Product::where('id', $item->product_id)->lockForUpdate()->firstOrFail();
                    $variant = $item->variant_id
                        ? ProductVariant::where('id', $item->variant_id)->lockForUpdate()->firstOrFail()
                        : null;

                    $availableStock = $variant ? $variant->stock_quantity : $product->stock_quantity;
                    if ($availableStock < $item->quantity) {
                        $label = $product->name.($variant ? " ({$variant->size}/{$variant->color_name})" : '');
                        throw new Exception("Stock exceeded for '{$label}'. Available: {$availableStock}, requested: {$item->quantity}.");
                    }

                    $unitPrice = $variant
                        ? (float) ($product->price + $variant->additional_price)
                        : (float) $product->price;
                    $itemTotal = $unitPrice * $item->quantity;
                    $subtotal += $itemTotal;

                    // Deduct inventory
                    if ($variant) {
                        $variant->decrement('stock_quantity', $item->quantity);
                    }
                    $product->decrement('stock_quantity', $item->quantity);

                    $itemsToCreate[] = [
                        'product_id' => $product->id,
                        'variant_id' => $variant?->id,
                        'product_name' => $product->name,
                        'variant_details' => $variant ? [
                            'size' => $variant->size,
                            'color_name' => $variant->color_name,
                            'color_hex' => $variant->color_hex,
                            'sku' => $variant->sku,
                        ] : null,
                        'unit_price' => $unitPrice,
                        'quantity' => $item->quantity,
                        'total' => $itemTotal,
                    ];
                }

                // Handle Coupon validation & application
                $discountAmount = 0.0;
                $couponCode = null;
                if (! empty($validated['coupon_code'])) {
                    $discount = Discount::where('code', strtoupper(trim($validated['coupon_code'])))
                        ->lockForUpdate()
                        ->first();

                    if ($discount && $discount->isValidForSubtotal($subtotal)) {
                        $discountAmount = $discount->calculateDiscount($subtotal);
                        $discount->increment('used_count');
                        $couponCode = $discount->code;
                    }
                }

                $shippingFee = ($subtotal - $discountAmount) >= 200 ? 0.00 : 15.00;
                $total = max(0, ($subtotal - $discountAmount) + $shippingFee);

                // Create Order
                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id' => $user->id,
                    'status' => Order::STATUS_CONFIRMED,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'shipping_fee' => $shippingFee,
                    'total' => $total,
                    'coupon_code' => $couponCode,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => $validated['payment_method'] === 'Card' ? 'Paid' : 'Pending',
                    'notes' => $validated['notes'] ?? null,
                ]);

                // Create Order Address Snapshot
                OrderAddress::create([
                    'order_id' => $order->id,
                    ...$shippingData,
                ]);

                // Create Order Items
                foreach ($itemsToCreate as $data) {
                    $order->items()->create($data);
                }

                // Clear bag
                CartItem::where('user_id', $user->id)->delete();

                return $order;
            });

            $order->load(['items', 'address']);

            // Send notification
            $user->notify(new OrderConfirmationNotification($order));

            return $this->successResponse(
                new OrderResource($order),
                "Order {$order->order_number} confirmed successfully. Invoice and tracking details sent to your email.",
                201
            );
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
    }
}
