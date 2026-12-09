<?php

namespace App\Providers;

use App\Enums\OrderStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(
            ['layouts.app', 'partials.navbar', 'partials.cart-drawer', 'partials.footer'],
            function (BladeView $view): void {
                $data = $view->getData();

                if (! array_key_exists('navCategories', $data)) {
                    $navCategories = $data['categories'] ?? Category::query()
                        ->whereNull('parent_id')
                        ->with('children')
                        ->orderBy('id')
                        ->get();
                    $view->with('navCategories', $navCategories);
                }

                if (! array_key_exists('navBrands', $data)) {
                    $navBrands = $data['brands'] ?? Brand::query()
                        ->orderBy('name')
                        ->get();
                    $view->with('navBrands', $navBrands);
                }

                if (! array_key_exists('cartItems', $data)) {
                    $user = Auth::user();
                    $cartItems = $user
                        ? ($user->cart?->items()->with('variant.product.brand', 'variant.product.images')->get() ?? collect())
                        : collect();
                    $view->with('cartItems', $cartItems);
                }
            }
        );

        View::composer('partials.admin-sidebar', function (BladeView $view): void {
            $pendingOrdersBadgeCount = Order::query()
                ->whereIn('status', [
                    OrderStatus::Pending->value,
                    OrderStatus::Paid->value,
                    OrderStatus::Packed->value,
                ])
                ->count();

            $view->with('pendingOrdersBadgeCount', $pendingOrdersBadgeCount);
        });
    }
}
