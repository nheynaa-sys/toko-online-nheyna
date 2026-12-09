<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShipmentStatus;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\Shipment;
use App\Models\UserAddress;
use App\Models\Voucher;
use App\Services\ShippingCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly ShippingCalculator $shippingCalculator,
    ) {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $cart = $user->cart;
        $cartItems = $cart
            ? $cart->items()->with('variant.product.brand')->get()
            : collect();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->withErrors(['cart' => 'Keranjang Anda masih kosong.']);
        }

        $addresses = $user->addresses()->orderByDesc('is_default')->orderByDesc('id')->get();
        $defaultAddress = $addresses->firstWhere('is_default', true) ?? $addresses->first();

        $subtotalAmount = (float) $cartItems->sum(
            fn (CartItem $item): float => $item->variant->effectivePrice() * $item->quantity
        );
        $totalWeightGram = (int) $cartItems->sum(
            fn (CartItem $item): int => $item->variant->weight_gram * $item->quantity
        );

        $vouchers = Voucher::query()
            ->where(function ($q): void {
                $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
            })
            ->get();

        return view('checkout.index', [
            'cartItems' => $cartItems,
            'addresses' => $addresses,
            'defaultAddress' => $defaultAddress,
            'subtotalAmount' => $subtotalAmount,
            'totalWeightGram' => $totalWeightGram,
            'billableKg' => $this->shippingCalculator->billableKilograms($totalWeightGram),
            'courierRates' => $this->shippingCalculator->rates(),
            'vouchers' => $vouchers,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'address_id' => ['required', 'integer', 'exists:user_addresses,id'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', Rule::in(['VA', 'E-Wallet', 'Kartu Kredit'])],
            'courier' => ['required', Rule::in($this->shippingCalculator->couriers())],
            'service_type' => ['required', Rule::in($this->shippingCalculator->serviceTypes())],
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($user, $validated): Order {
            $address = UserAddress::query()
                ->where('user_id', $user->id)
                ->find($validated['address_id']);

            if (! $address) {
                throw ValidationException::withMessages([
                    'address_id' => 'Alamat pengiriman tidak valid.',
                ]);
            }

            $cart = $user->cart;
            $cartItems = $cart
                ? $cart->items()->with('variant.product')->get()
                : collect();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja Anda kosong.',
                ]);
            }

            $lockedVariants = ProductVariant::query()
                ->with('product')
                ->whereIn('id', $cartItems->pluck('product_variant_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotalAmount = 0.0;
            $totalWeightGram = 0;

            foreach ($cartItems as $item) {
                $variant = $lockedVariants->get($item->product_variant_id);
                if (! $variant || ! $variant->product->is_active || $variant->stock_quantity < $item->quantity) {
                    $name = $variant ? $variant->product->name : 'Produk';
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$name} tidak mencukupi.",
                    ]);
                }

                $subtotalAmount += $variant->effectivePrice() * $item->quantity;
                $totalWeightGram += $variant->weight_gram * $item->quantity;
            }

            $shippingCost = $this->shippingCalculator->calculate(
                $validated['courier'],
                $validated['service_type'],
                $totalWeightGram
            );

            $voucher = null;
            $discountAmount = 0.0;
            if (! empty($validated['voucher_code'])) {
                $voucher = Voucher::query()
                    ->whereRaw('UPPER(code) = ?', [strtoupper(trim($validated['voucher_code']))])
                    ->first();

                if (! $voucher || ! $voucher->isValidFor($subtotalAmount)) {
                    throw ValidationException::withMessages([
                        'voucher_code' => 'Kode voucher tidak valid atau belum memenuhi syarat minimal pembelian.',
                    ]);
                }

                $discountAmount = $voucher->calculateDiscount($subtotalAmount);
            }

            $finalAmount = max(0.0, $subtotalAmount + $shippingCost - $discountAmount);

            $order = Order::query()->create([
                'user_id' => $user->id,
                'address_id' => $address->id,
                'voucher_id' => $voucher?->id,
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'subtotal_amount' => $subtotalAmount,
                'shipping_cost' => $shippingCost,
                'discount_amount' => $discountAmount,
                'final_amount' => $finalAmount,
                'status' => OrderStatus::Pending,
            ]);

            foreach ($cartItems as $item) {
                $variant = $lockedVariants->get($item->product_variant_id);
                $unitPrice = $variant->effectivePrice();

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_variant_id' => $variant->id,
                    'quantity' => $item->quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $unitPrice * $item->quantity,
                ]);

                $variant->decrement('stock_quantity', $item->quantity);
            }

            Payment::query()->create([
                'order_id' => $order->id,
                'payment_method' => $validated['payment_method'],
                'transaction_ref' => 'TRX-' . strtoupper(Str::random(10)),
                'status' => PaymentStatus::Unpaid,
                'paid_at' => null,
            ]);

            Shipment::query()->create([
                'order_id' => $order->id,
                'courier' => $validated['courier'],
                'service_type' => $validated['service_type'],
                'tracking_number' => null,
                'status' => ShipmentStatus::Preparing,
            ]);

            $cart->items()->delete();
            $cart->touch();

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('status', "Pesanan {$order->order_number} berhasil dibuat! Silakan selesaikan pembayaran.");
    }
}
