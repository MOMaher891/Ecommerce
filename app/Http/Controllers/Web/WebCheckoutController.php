<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\V1\AddressController;
use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\CartItem;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Notifications\OrderConfirmationNotification;
use App\Services\EgyptianLocations;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WebCheckoutController extends Controller
{
    /**
     * Display multi-step accordion checkout.
     */
    public function checkout(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        // Must verify email before checking out
        if (! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('error', 'Please verify your Gmail with the 6-digit code before proceeding to checkout.');
        }

        $cartItems = CartItem::where('user_id', $user->id)
            ->with(['product.primaryImage', 'variant'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your shopping bag is empty. Please add garments before checking out.');
        }

        $subtotal = $cartItems->sum(fn ($i) => $i->total_price);
        $savedAddresses = $user->addresses()->orderByDesc('is_default')->latest()->get();

        // If user has no saved addresses in profile, attempt to recover snapshot from their latest order
        if ($savedAddresses->isEmpty()) {
            $lastOrder = $user->orders()->with('address')->latest()->first();
            if ($lastOrder && $lastOrder->address) {
                $recovered = $user->addresses()->create([
                    'recipient_name' => $lastOrder->address->recipient_name,
                    'phone_number' => $lastOrder->address->phone_number,
                    'governorate' => $lastOrder->address->governorate,
                    'city' => $lastOrder->address->city,
                    'street_address' => $lastOrder->address->street_address,
                    'building_number' => $lastOrder->address->building_number,
                    'floor_apartment' => $lastOrder->address->floor_apartment,
                    'notes' => $lastOrder->address->notes,
                    'is_default' => true,
                ]);
                $savedAddresses = collect([$recovered]);
            }
        }

        $preferredAddress = $savedAddresses->firstWhere('is_default', true) ?? $savedAddresses->first();

        $initialAddress = [
            'recipient_name' => old('recipient_name', $preferredAddress?->recipient_name ?? $user->name ?? ''),
            'phone_number' => old('phone_number', $preferredAddress?->phone_number ?? $user->phone ?? ''),
            'governorate' => old('governorate', $preferredAddress?->governorate ?? ''),
            'city' => old('city', $preferredAddress?->city ?? ''),
            'street_address' => old('street_address', $preferredAddress?->street_address ?? ''),
            'building_number' => old('building_number', $preferredAddress?->building_number ?? ''),
            'floor_apartment' => old('floor_apartment', $preferredAddress?->floor_apartment ?? ''),
            'delivery_notes' => old('delivery_notes', $preferredAddress?->notes ?? ''),
            'address_id' => old('address_id', $preferredAddress?->id ?? ''),
        ];

        $governorates = AddressController::EGYPT_GOVERNORATES;
        $egyptianLocations = EgyptianLocations::all();

        // Check session coupon
        $couponCode = session('applied_coupon');
        $discountAmount = 0.0;
        $appliedDiscount = null;

        if ($couponCode) {
            $discount = Discount::where('code', $couponCode)->first();
            if ($discount && $discount->isValidForSubtotal($subtotal)) {
                $discountAmount = $discount->calculateDiscount($subtotal);
                $appliedDiscount = $discount;
            } else {
                session()->forget('applied_coupon');
            }
        }

        $freeThreshold = (float) setting('free_shipping_threshold', 1000.00);
        $standardShippingFee = (float) setting('shipping_fee', 65.00);
        $shippingFee = ($subtotal - $discountAmount) >= $freeThreshold ? 0.00 : $standardShippingFee;
        $total = max(0, ($subtotal - $discountAmount) + $shippingFee);

        return view('storefront.checkout', compact(
            'cartItems',
            'subtotal',
            'discountAmount',
            'appliedDiscount',
            'shippingFee',
            'total',
            'savedAddresses',
            'initialAddress',
            'governorates',
            'egyptianLocations'
        ));
    }

    /**
     * Apply coupon code to checkout session.
     */
    public function applyCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'coupon_code' => ['required', 'string'],
        ]);

        $code = strtoupper(trim($validated['coupon_code']));
        $discount = Discount::where('code', $code)->first();

        $user = $request->user();
        $subtotal = CartItem::where('user_id', $user->id)->get()->sum(fn ($i) => $i->total_price);

        $errorMessage = null;
        if (! $discount || ! $discount->isValidForSubtotal($subtotal, $errorMessage)) {
            return back()->with('coupon_error', $errorMessage ?: "Coupon '{$code}' is invalid or expired.");
        }

        session(['applied_coupon' => $code]);

        return back()->with('coupon_success', "Coupon '{$code}' applied successfully!");
    }

    /**
     * Remove applied coupon.
     */
    public function removeCoupon(): RedirectResponse
    {
        session()->forget('applied_coupon');

        return back()->with('info', 'Coupon removed.');
    }

    /**
     * Process checkout submission atomically.
     */
    public function process(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        $isLegacySavedOnly = $request->input('address_option') === 'saved'
            && ! empty($request->input('address_id'))
            && empty($request->input('recipient_name'));

        if ($isLegacySavedOnly) {
            $validated = $request->validate([
                'address_option' => ['required', 'in:saved,new,edit'],
                'address_id' => ['required', 'exists:addresses,id'],
                'payment_method' => ['required', 'in:Cash on Delivery,Card'],
                'order_notes' => ['nullable', 'string', 'max:1000'],
            ]);

            $addr = Address::where('user_id', $user->id)->findOrFail($validated['address_id']);
            $addressSnapshot = [
                'recipient_name' => $addr->recipient_name,
                'phone_number' => $addr->phone_number,
                'governorate' => $addr->governorate,
                'city' => $addr->city,
                'street_address' => $addr->street_address,
                'building_number' => $addr->building_number,
                'floor_apartment' => $addr->floor_apartment,
                'notes' => $addr->notes,
            ];
        } else {
            $validated = $request->validate([
                'recipient_name' => ['required', 'string', 'max:255'],
                'phone_number' => ['required', 'string', 'regex:/^(\+20|0)?1[0125][0-9]{8}$/'],
                'governorate' => ['required', Rule::in(AddressController::EGYPT_GOVERNORATES)],
                'city' => ['required', 'string', 'max:100'],
                'street_address' => ['required', 'string', 'max:500'],
                'building_number' => ['nullable', 'string', 'max:50'],
                'floor_apartment' => ['nullable', 'string', 'max:50'],
                'delivery_notes' => ['nullable', 'string', 'max:500'],
                'save_address' => ['nullable', 'boolean'],
                'address_id' => ['nullable'],
                'address_option' => ['nullable', 'string'],
                'payment_method' => ['required', 'in:Cash on Delivery,Card'],
                'order_notes' => ['nullable', 'string', 'max:1000'],
            ], [
                'phone_number.regex' => 'Please provide a valid Egyptian phone number (e.g. 01012345678).',
            ]);

            $addressSnapshot = [
                'recipient_name' => $validated['recipient_name'],
                'phone_number' => $validated['phone_number'],
                'governorate' => $validated['governorate'],
                'city' => $validated['city'],
                'street_address' => $validated['street_address'],
                'building_number' => $validated['building_number'] ?? null,
                'floor_apartment' => $validated['floor_apartment'] ?? null,
                'notes' => $validated['delivery_notes'] ?? null,
            ];

            // Save or update address
            $shouldSave = ! empty($validated['save_address']) || $user->addresses()->count() === 0;
            if ($shouldSave) {
                if (! empty($validated['address_id'])) {
                    $existingAddr = Address::where('user_id', $user->id)->find($validated['address_id']);
                    if ($existingAddr) {
                        $existingAddr->update($addressSnapshot);
                    } else {
                        $user->addresses()->create([
                            ...$addressSnapshot,
                            'is_default' => $user->addresses()->count() === 0,
                        ]);
                    }
                } else {
                    $user->addresses()->create([
                        ...$addressSnapshot,
                        'is_default' => $user->addresses()->count() === 0,
                    ]);
                }
            }
        }

        // Sync user phone if missing
        if (empty($user->phone) && ! empty($addressSnapshot['phone_number'])) {
            $user->update(['phone' => $addressSnapshot['phone_number']]);
        }

        try {
            $order = DB::transaction(function () use ($user, $validated, $addressSnapshot) {

                // 2. Lock cart items
                $cartItems = CartItem::where('user_id', $user->id)->lockForUpdate()->get();
                if ($cartItems->isEmpty()) {
                    throw new Exception('Your shopping bag is empty.');
                }

                $subtotal = 0.0;
                $itemsToCreate = [];

                foreach ($cartItems as $item) {
                    $product = Product::where('id', $item->product_id)->lockForUpdate()->firstOrFail();
                    $variant = $item->variant_id
                        ? ProductVariant::where('id', $item->variant_id)->lockForUpdate()->firstOrFail()
                        : null;

                    $availableStock = $variant ? $variant->stock_quantity : $product->stock_quantity;
                    if ($availableStock < $item->quantity) {
                        $label = $product->name.($variant ? " ({$variant->size}/{$variant->color_name})" : '');
                        throw new Exception("Inventory depleted for '{$label}'. Available: {$availableStock}, requested: {$item->quantity}.");
                    }

                    $unitPrice = $variant
                        ? (float) ($product->price + $variant->additional_price)
                        : (float) $product->price;
                    $itemTotal = $unitPrice * $item->quantity;
                    $subtotal += $itemTotal;

                    // Deduct stock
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

                // 3. Discount calculation
                $discountAmount = 0.0;
                $couponCode = session('applied_coupon');
                if ($couponCode) {
                    $discount = Discount::where('code', $couponCode)->lockForUpdate()->first();
                    if ($discount && $discount->isValidForSubtotal($subtotal)) {
                        $discountAmount = $discount->calculateDiscount($subtotal);
                        $discount->increment('used_count');
                    } else {
                        $couponCode = null;
                    }
                }

                $freeThreshold = (float) setting('free_shipping_threshold', 1000.00);
                $standardShippingFee = (float) setting('shipping_fee', 65.00);
                $shippingFee = ($subtotal - $discountAmount) >= $freeThreshold ? 0.00 : $standardShippingFee;
                $total = max(0, ($subtotal - $discountAmount) + $shippingFee);

                // 4. Create Order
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
                    'notes' => $validated['order_notes'] ?? null,
                ]);

                // 5. Create Order Address
                OrderAddress::create([
                    'order_id' => $order->id,
                    ...$addressSnapshot,
                ]);

                // 6. Create Order Items
                foreach ($itemsToCreate as $itemData) {
                    $order->items()->create($itemData);
                }

                // 7. Clear user cart and session coupon
                CartItem::where('user_id', $user->id)->delete();
                session()->forget('applied_coupon');

                return $order;
            });

            // Dispatch order confirmation email
            $user->notify(new OrderConfirmationNotification($order));

            return redirect()->route('checkout.confirmation', $order->order_number)
                ->with('success', "Order placed successfully! Reference code: {$order->order_number}");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Order confirmation view.
     */
    public function confirmation(string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product.primaryImage', 'address'])
            ->firstOrFail();

        return view('storefront.confirmation', compact('order'));
    }
}
