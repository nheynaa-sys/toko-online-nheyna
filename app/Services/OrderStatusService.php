<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderStatusService
{
    /**
     * Transition an order status, sync shipment tracking, and restore stock upon cancellation.
     */
    public function transition(Order $order, OrderStatus $newStatus, ?string $trackingNumber = null): Order
    {
        return DB::transaction(function () use ($order, $newStatus, $trackingNumber): Order {
            $wasCancelled = $order->status === OrderStatus::Cancelled;
            $order->update(['status' => $newStatus]);

            $shipment = $order->shipment;
            if ($shipment) {
                if ($newStatus === OrderStatus::Shipped) {
                    $resolvedTracking = trim((string) $trackingNumber);
                    $shipment->update([
                        'status' => ShipmentStatus::InTransit,
                        'tracking_number' => $resolvedTracking !== ''
                            ? $resolvedTracking
                            : ($shipment->tracking_number ?? 'RESI-' . strtoupper(Str::random(8))),
                        'shipped_at' => $shipment->shipped_at ?? now(),
                    ]);
                } elseif ($newStatus === OrderStatus::Completed) {
                    $shipment->update([
                        'status' => ShipmentStatus::Delivered,
                        'shipped_at' => $shipment->shipped_at ?? now(),
                        'delivered_at' => $shipment->delivered_at ?? now(),
                    ]);
                }
            }

            if (! $wasCancelled && $newStatus === OrderStatus::Cancelled) {
                $order->loadMissing('items');
                foreach ($order->items as $item) {
                    $variant = ProductVariant::query()->lockForUpdate()->find($item->product_variant_id);
                    if ($variant) {
                        $variant->increment('stock_quantity', $item->quantity);
                    }
                }
            }

            return $order->fresh(['shipment', 'payment', 'items']);
        });
    }
}
