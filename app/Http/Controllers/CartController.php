<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Add or increment a product variant inside the authenticated user's cart.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $variant = ProductVariant::query()->with('product')->findOrFail($validated['product_variant_id']);
        if (! $variant->product->is_active || $variant->stock_quantity <= 0) {
            return back()->withErrors(['cart' => 'Maaf, stok varian produk ini sedang habis.']);
        }

        $cart = Cart::query()->firstOrCreate(['user_id' => $request->user()->id]);
        $requestedQty = (int) ($validated['quantity'] ?? 1);

        $cartItem = CartItem::query()
            ->where('cart_id', $cart->id)
            ->where('product_variant_id', $variant->id)
            ->first();

        if ($cartItem) {
            $cartItem->update([
                'quantity' => min($variant->stock_quantity, $cartItem->quantity + $requestedQty),
            ]);
        } else {
            CartItem::query()->create([
                'cart_id' => $cart->id,
                'product_variant_id' => $variant->id,
                'quantity' => min($variant->stock_quantity, $requestedQty),
            ]);
        }

        $cart->touch();

        return back()->with('status', "{$variant->product->name} ({$variant->size}) ditambahkan ke keranjang.");
    }

    /**
     * Update quantity for an existing cart item.
     */
    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        if ((int) $validated['quantity'] <= 0) {
            $cartItem->delete();
        } else {
            $maxStock = max(1, (int) $cartItem->variant->stock_quantity);
            $cartItem->update([
                'quantity' => min($maxStock, (int) $validated['quantity']),
            ]);
        }

        $cartItem->cart->touch();

        return back()->with('status', 'Keranjang diperbarui.');
    }

    /**
     * Remove an item from the cart.
     */
    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === $request->user()->id, 403);
        $cart = $cartItem->cart;
        $cartItem->delete();
        $cart->touch();

        return back()->with('status', 'Produk dihapus dari keranjang.');
    }
}
