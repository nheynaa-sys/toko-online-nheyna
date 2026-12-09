<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a sports product detail page with variants, images, related gear, and verified reviews.
     */
    public function show(Request $request, Product $product): View
    {
        $product->load(['brand', 'category.parent', 'images', 'variants', 'reviews.user']);

        $eligibleOrder = null;
        $userDirectReview = null;
        if ($request->user()) {
            $eligibleOrder = Order::query()
                ->where('user_id', $request->user()->id)
                ->whereHas('items.variant', fn ($query) => $query->where('product_id', $product->id))
                ->whereDoesntHave('reviews', fn ($query) => $query
                    ->where('user_id', $request->user()->id)
                    ->where('product_id', $product->id))
                ->latest()
                ->first();

            $userDirectReview = $product->reviews
                ->where('user_id', $request->user()->id)
                ->whereNull('order_id')
                ->first();
        }

        $relatedProducts = Product::query()
            ->where('is_active', true)
            ->whereKeyNot($product->id)
            ->where(function ($query) use ($product): void {
                $query->where('category_id', $product->category_id)
                    ->orWhere('brand_id', $product->brand_id);
            })
            ->with(['brand', 'category.parent', 'images', 'variants', 'reviews'])
            ->limit(4)
            ->get();

        return view('products.show', [
            'product' => $product,
            'eligibleOrder' => $eligibleOrder,
            'userDirectReview' => $userDirectReview,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
