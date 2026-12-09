<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderStatusService $orderStatusService,
    ) {
    }

    /**
     * List orders for the authenticated customer (or all orders for admin).
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $ordersQuery = Order::query()
            ->with(['items.variant.product.images', 'payment', 'shipment', 'address', 'user'])
            ->latest();

        if (! $user->isAdmin()) {
            $ordersQuery->where('user_id', $user->id);
        }

        return view('orders.index', [
            'orders' => $ordersQuery->get(),
            'isAdmin' => $user->isAdmin(),
        ]);
    }

    /**
     * Display full details, payment confirmation, and tracking timeline for an order.
     */
    public function show(Request $request, Order $order): View
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $order->user_id === $user->id, 403);

        $order->load(['items.variant.product.images', 'payment', 'shipment', 'address', 'voucher', 'reviews']);

        return view('orders.show', [
            'order' => $order,
            'isAdmin' => $user->isAdmin(),
        ]);
    }

    /**
     * Simulate payment gateway confirmation for an unpaid order.
     */
    public function pay(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $order->user_id === $user->id, 403);

        $payment = $order->payment;
        if (! $payment || $payment->status === PaymentStatus::Paid) {
            return back()->with('status', 'Pembayaran pesanan ini sudah lunas.');
        }

        DB::transaction(function () use ($order, $payment): void {
            $payment->update([
                'status' => PaymentStatus::Paid,
                'paid_at' => now(),
            ]);

            if ($order->status === OrderStatus::Pending) {
                $order->update(['status' => OrderStatus::Paid]);
            }
        });

        return back()->with('status', "Pembayaran {$payment->transaction_ref} berhasil dikonfirmasi.");
    }

    /**
     * Allow admins to advance order and shipment statuses.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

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
