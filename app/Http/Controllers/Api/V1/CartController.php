<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartItemResource;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    use ApiResponseTrait;

    /**
     * Resolve cart items for authenticated user or guest session id.
     */
    protected function getCartQuery(Request $request)
    {
        $user = $request->user();
        $sessionId = $request->header('X-Session-Id') ?? $request->session()->getId();

        return CartItem::query()
            ->when($user, fn ($q) => $q->where('user_id', $user->id))
            ->when(! $user, fn ($q) => $q->where('session_id', $sessionId))
            ->with(['product.primaryImage', 'variant']);
    }

    /**
     * Retrieve cart items and summary totals.
     */
    public function index(Request $request): JsonResponse
    {
        $items = $this->getCartQuery($request)->get();

        $subtotal = $items->sum(fn (CartItem $item) => $item->total_price);
        $totalItems = $items->sum('quantity');

        return $this->successResponse([
            'items' => CartItemResource::collection($items),
            'summary' => [
                'total_items' => $totalItems,
                'subtotal' => round($subtotal, 2),
            ],
        ]);
    }

    /**
     * Add an item to cart or increment quantity.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'variant_id' => ['nullable', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $variant = ! empty($validated['variant_id'])
            ? ProductVariant::where('product_id', $product->id)->findOrFail($validated['variant_id'])
            : null;

        // Check stock
        $availableStock = $variant ? $variant->stock_quantity : $product->stock_quantity;
        if ($availableStock < $validated['quantity']) {
            return $this->errorResponse("Insufficient stock. Only {$availableStock} items available.", 422);
        }

        $user = $request->user();
        $sessionId = $request->header('X-Session-Id') ?? $request->session()->getId();

        $cartItem = CartItem::where('product_id', $product->id)
            ->where('variant_id', $variant?->id)
            ->when($user, fn ($q) => $q->where('user_id', $user->id))
            ->when(! $user, fn ($q) => $q->where('session_id', $sessionId))
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $validated['quantity'];
            if ($newQuantity > $availableStock) {
                return $this->errorResponse("Cannot add more. Reached available stock limit of {$availableStock}.", 422);
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            $cartItem = CartItem::create([
                'user_id' => $user?->id,
                'session_id' => ! $user ? $sessionId : null,
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'quantity' => $validated['quantity'],
            ]);
        }

        $cartItem->load(['product.primaryImage', 'variant']);

        return $this->successResponse(new CartItemResource($cartItem), 'Item added to bag.', 201);
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem = $this->getCartQuery($request)->findOrFail($id);

        $availableStock = $cartItem->variant ? $cartItem->variant->stock_quantity : $cartItem->product->stock_quantity;
        if ($validated['quantity'] > $availableStock) {
            return $this->errorResponse("Cannot exceed available stock of {$availableStock}.", 422);
        }

        $cartItem->update(['quantity' => $validated['quantity']]);
        $cartItem->load(['product.primaryImage', 'variant']);

        return $this->successResponse(new CartItemResource($cartItem), 'Bag updated.');
    }

    /**
     * Remove item from bag.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $cartItem = $this->getCartQuery($request)->findOrFail($id);
        $cartItem->delete();

        return $this->successResponse(null, 'Item removed from bag.');
    }

    /**
     * Clear all items in current bag.
     */
    public function clear(Request $request): JsonResponse
    {
        $this->getCartQuery($request)->delete();

        return $this->successResponse(null, 'Bag emptied.');
    }
}
