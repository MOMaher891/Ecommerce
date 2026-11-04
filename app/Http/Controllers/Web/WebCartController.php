<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebCartController extends Controller
{
    /**
     * Get items in bag for current session / user.
     */
    protected function getCartItems(Request $request)
    {
        $user = $request->user();
        $sessionId = $request->session()->getId();

        return CartItem::query()
            ->when($user, fn ($q) => $q->where('user_id', $user->id))
            ->when(! $user, fn ($q) => $q->where('session_id', $sessionId))
            ->with(['product.primaryImage', 'variant'])
            ->get();
    }

    /**
     * Display Shopping Bag.
     */
    public function index(Request $request): View
    {
        $cartItems = $this->getCartItems($request);

        $subtotal = $cartItems->sum(fn (CartItem $item) => $item->total_price);
        $freeShippingThreshold = (float) setting('free_shipping_threshold', 1000.00);
        $amountForFreeShipping = max(0, $freeShippingThreshold - $subtotal);
        $shippingProgress = min(100, (int) (($subtotal / $freeShippingThreshold) * 100));

        return view('storefront.cart', compact(
            'cartItems',
            'subtotal',
            'freeShippingThreshold',
            'amountForFreeShipping',
            'shippingProgress'
        ));
    }

    /**
     * Add garment variant to bag.
     */
    public function add(Request $request)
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

        $availableStock = $variant ? $variant->stock_quantity : $product->stock_quantity;
        if ($availableStock < $validated['quantity']) {
            return back()->with('error', "Only {$availableStock} items available in selected size/color.");
        }

        $user = $request->user();
        $sessionId = $request->session()->getId();

        $cartItem = CartItem::where('product_id', $product->id)
            ->where('variant_id', $variant?->id)
            ->when($user, fn ($q) => $q->where('user_id', $user->id))
            ->when(! $user, fn ($q) => $q->where('session_id', $sessionId))
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $validated['quantity'];
            if ($newQuantity > $availableStock) {
                return back()->with('error', "Cannot add more. Inventory limit of {$availableStock} reached.");
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'user_id' => $user?->id,
                'session_id' => ! $user ? $sessionId : null,
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'quantity' => $validated['quantity'],
            ]);
        }

        if ($request->wantsJson()) {
            $items = $this->getCartItems($request);

            return response()->json([
                'status' => true,
                'message' => 'Garment added to bag.',
                'total_items' => $items->sum('quantity'),
                'subtotal' => round($items->sum(fn ($i) => $i->total_price), 2),
            ]);
        }

        return redirect()->route('cart.index')->with('success', "'{$product->name}' added to your shopping bag.");
    }

    /**
     * Update quantity.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $user = $request->user();
        $sessionId = $request->session()->getId();

        $cartItem = CartItem::where('id', $id)
            ->when($user, fn ($q) => $q->where('user_id', $user->id))
            ->when(! $user, fn ($q) => $q->where('session_id', $sessionId))
            ->firstOrFail();

        $availableStock = $cartItem->variant ? $cartItem->variant->stock_quantity : $cartItem->product->stock_quantity;
        if ($validated['quantity'] > $availableStock) {
            return back()->with('error', "Only {$availableStock} units in stock for this variant.");
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Bag updated.');
    }

    /**
     * Remove item.
     */
    public function remove(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();
        $sessionId = $request->session()->getId();

        CartItem::where('id', $id)
            ->when($user, fn ($q) => $q->where('user_id', $user->id))
            ->when(! $user, fn ($q) => $q->where('session_id', $sessionId))
            ->delete();

        return back()->with('success', 'Item removed from bag.');
    }
}
