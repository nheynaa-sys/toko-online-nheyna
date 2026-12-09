<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store a product rating and review (linked to an eligible order when present).
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['nullable', 'integer', 'exists:orders,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $orderId = $validated['order_id'] ?? null;

        if ($orderId !== null) {
            $order = Order::query()
                ->where('id', $orderId)
                ->where('user_id', $user->id)
                ->whereHas('items.variant', fn ($q) => $q->where('product_id', $product->id))
                ->first();

            if (! $order) {
                return back()->withErrors(['review' => 'Hanya pembeli terverifikasi dari pesanan tersebut yang dapat menulis ulasan.']);
            }

            Review::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'order_id' => $order->id,
                ],
                [
                    'rating' => (int) $validated['rating'],
                    'comment' => $validated['comment'] ?? null,
                ]
            );
        } else {
            Review::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'order_id' => null,
                ],
                [
                    'rating' => (int) $validated['rating'],
                    'comment' => $validated['comment'] ?? null,
                ]
            );
        }

        return back()->with('status', __('Terima kasih! Rating & ulasan Anda telah disimpan.'));
    }
}
