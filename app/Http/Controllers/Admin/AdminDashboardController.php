<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Render admin overview KPIs, order status breakdown, recent orders, and low-stock alerts.
     */
    public function index(): View
    {
        $totalRevenue = (float) Order::query()
            ->whereIn('status', [
                OrderStatus::Paid->value,
                OrderStatus::Packed->value,
                OrderStatus::Shipped->value,
                OrderStatus::Completed->value,
            ])
            ->sum('final_amount');

        $pendingOrdersCount = Order::query()
            ->whereIn('status', [OrderStatus::Pending->value, OrderStatus::Paid->value, OrderStatus::Packed->value])
            ->count();

        $totalProductsCount = Product::query()->count();
        $totalCustomersCount = User::query()->where('role', UserRole::Customer->value)->count();
        $totalOrdersCount = Order::query()->count();

        $rawCounts = Order::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statusCounts = collect(OrderStatus::cases())->mapWithKeys(
            fn (OrderStatus $status): array => [$status->value => (int) ($rawCounts[$status->value] ?? 0)]
        );

        $recentOrders = Order::query()
            ->with(['user', 'payment', 'shipment'])
            ->latest()
            ->limit(6)
            ->get();

        $lowStockVariants = ProductVariant::query()
            ->with('product.brand')
            ->where('stock_quantity', '<=', 12)
            ->orderBy('stock_quantity')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'totalRevenue' => $totalRevenue,
            'pendingOrdersCount' => $pendingOrdersCount,
            'totalProductsCount' => $totalProductsCount,
            'totalCustomersCount' => $totalCustomersCount,
            'totalOrdersCount' => $totalOrdersCount,
            'statusCounts' => $statusCounts,
            'recentOrders' => $recentOrders,
            'lowStockVariants' => $lowStockVariants,
        ]);
    }
}
