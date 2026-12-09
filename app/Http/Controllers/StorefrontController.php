<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    /**
     * Display the sports online store homepage backed by categories, brands, products, and variants.
     */
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('id')
            ->get();

        $brands = Brand::query()->orderBy('name')->get();

        $products = Product::query()
            ->where('is_active', true)
            ->with(['brand', 'category.parent', 'images', 'variants', 'reviews'])
            ->orderBy('id')
            ->get();

        $activeVoucher = Voucher::query()
            ->where(function ($q): void {
                $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
            })
            ->orderByDesc('id')
            ->first();

        $cartItems = $request->user()?->cart?->items()->with('variant.product.brand', 'variant.product.images')->get() ?? collect();

        return view('home', [
            'categories' => $categories,
            'brands' => $brands,
            'products' => $products,
            'activeVoucher' => $activeVoucher,
            'cartItems' => $cartItems,
        ]);
    }
}
