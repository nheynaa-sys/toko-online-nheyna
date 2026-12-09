<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function __construct(
        private readonly OrderStatusService $orderStatusService,
    ) {
    }

    /**
     * Display admin order list with optional status and keyword filtering.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();
        $search = trim($request->string('q')->toString());

        $orders = Order::query()
            ->with(['user', 'address', 'items.variant.product', 'payment', 'shipment', 'voucher'])
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('order_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('full_name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->get();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
            'search' => $search,
        ]);
    }

    /**
     * Display detailed admin view for a single order.
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'address', 'items.variant.product.images', 'payment', 'shipment', 'voucher']);

        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }

    /**
     * Update an order status and shipment tracking number.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        $newStatus = OrderStatus::from($validated['status']);
        $this->orderStatusService->transition(
            $order,
            $newStatus,
            $validated['tracking_number'] ?? null
        );

        return back()->with('status', "Status pesanan {$order->order_number} diperbarui menjadi {$newStatus->label()}.");
    }
}
