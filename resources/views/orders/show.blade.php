@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_number . ' — Podium Sport')

@section('content')
    @php
        $steps = [
            ['key' => 'pending', 'label' => 'Pesanan Dibuat'],
            ['key' => 'paid', 'label' => 'Dibayar'],
            ['key' => 'packed', 'label' => 'Dikemas'],
            ['key' => 'shipped', 'label' => 'Dikirim'],
            ['key' => 'completed', 'label' => 'Selesai'],
        ];
        $stepOrder = ['pending' => 0, 'paid' => 1, 'packed' => 2, 'shipped' => 3, 'completed' => 4];
        $currentIndex = $stepOrder[$order->status->value] ?? -1;
    @endphp

    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('orders.index') }}" class="font-mono text-xs font-bold text-slate-ink hover:text-stadium">&larr; Kembali ke Riwayat</a>
                <h1 class="mt-1 font-mono text-2xl font-black text-stadium">{{ $order->order_number }}</h1>
            </div>

            <span class="rounded-full border px-4 py-1.5 font-mono text-xs font-bold uppercase tracking-wider {{ $order->status->badgeClasses() }}">
                {{ $order->status->label() }}
            </span>
        </div>

        {{-- Visual Order Timeline --}}
        @if ($order->status !== \App\Enums\OrderStatus::Cancelled)
            <div class="rounded-3xl border border-sand bg-white p-5 sm:p-6 shadow-xs">
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                    @foreach ($steps as $idx => $step)
                        @php
                            $reached = $currentIndex >= $idx;
                        @endphp
                        <div class="flex items-center gap-2.5 sm:flex-col sm:text-center">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full font-mono text-xs font-black {{ $reached ? 'bg-track text-white' : 'border border-sand bg-canvas text-slate-ink' }}">
                                {{ $reached ? '✓' : $idx + 1 }}
                            </span>
                            <span class="font-mono text-[11px] font-bold {{ $reached ? 'text-stadium' : 'text-slate-ink/70' }}">
                                {{ $step['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-sand bg-white p-6 space-y-3 text-sm shadow-xs">
                <h2 class="font-mono text-[11px] font-bold uppercase tracking-widest text-slate-ink">Alamat &amp; Pengiriman</h2>
                @if ($order->address)
                    <p class="font-bold text-stadium">{{ $order->address->label }} — {{ $order->address->recipient_name }} ({{ $order->address->phone_number }})</p>
                    <p class="text-xs text-slate-ink">{{ $order->address->full_address }}, {{ $order->address->city }} {{ $order->address->postal_code }}</p>
                @endif

                @if ($order->shipment)
                    <div class="pt-3 border-t border-sand/70 space-y-1.5 font-mono text-xs">
                        <p><strong class="text-stadium">Kurir:</strong> {{ $order->shipment->courier }} ({{ $order->shipment->service_type }})</p>
                        <p><strong class="text-stadium">Status:</strong> {{ $order->shipment->status->label() }}</p>
                        <div class="flex flex-wrap items-center gap-2">
                            <span><strong class="text-stadium">Resi:</strong> {{ $order->shipment->tracking_number ?? 'Menunggu input kurir' }}</span>
                            @if ($order->shipment->tracking_number)
                                <button
                                    type="button"
                                    data-copy-text="{{ $order->shipment->tracking_number }}"
                                    class="rounded-md border border-sand bg-canvas px-2 py-0.5 text-[10px] font-bold text-stadium hover:border-stadium cursor-pointer"
                                >
                                    Salin Resi
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <div class="rounded-3xl border border-sand bg-white p-6 space-y-3 text-sm shadow-xs">
                <h2 class="font-mono text-[11px] font-bold uppercase tracking-widest text-slate-ink">Pembayaran &amp; Total</h2>
                <div class="flex justify-between text-slate-ink">
                    <span>Subtotal Produk</span>
                    <span class="font-mono tabular-nums">Rp {{ number_format((float) $order->subtotal_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-slate-ink">
                    <span>Ongkos Kirim</span>
                    <span class="font-mono tabular-nums">Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                @if ((float) $order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-700 font-semibold">
                        <span>Diskon Voucher ({{ $order->voucher?->code }})</span>
                        <span class="font-mono tabular-nums">-Rp {{ number_format((float) $order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between border-t border-sand pt-3 text-base font-extrabold text-stadium">
                    <span>Total Akhir</span>
                    <span class="font-mono tabular-nums text-track">Rp {{ number_format((float) $order->final_amount, 0, ',', '.') }}</span>
                </div>

                @if ($order->payment)
                    <div class="pt-2 border-t border-sand/70 font-mono text-xs text-slate-ink space-y-1">
                        <p><strong>Metode:</strong> {{ $order->payment->payment_method }} · <strong>Ref:</strong> {{ $order->payment->transaction_ref }}</p>
                        <p>
                            <strong>Status Bayar:</strong>
                            <span class="inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $order->payment->status->badgeClasses() }}">
                                {{ $order->payment->status->label() }}
                            </span>
                        </p>
                    </div>

                    @if ($order->payment->status === \App\Enums\PaymentStatus::Unpaid)
                        <form action="{{ route('orders.pay', $order) }}" method="POST" class="pt-2">
                            @csrf
                            <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-emerald-800 cursor-pointer">
                                Konfirmasi Pembayaran (Simulasi Gateway)
                            </button>
                        </form>
                    @endif
                @endif

                @if ($isAdmin)
                    <form action="{{ route('orders.status', $order) }}" method="POST" class="pt-3 border-t border-sand/70 space-y-2">
                        @csrf
                        @method('PATCH')
                        <div class="flex items-center gap-2">
                            <select name="status" class="flex-1 rounded-xl border border-sand bg-canvas px-3 py-2 text-xs font-bold text-stadium">
                                @foreach (\App\Enums\OrderStatus::cases() as $status)
                                    <option value="{{ $status->value }}" @selected($order->status === $status)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="rounded-xl bg-stadium px-4 py-2 text-xs font-bold uppercase tracking-wider text-white hover:bg-track cursor-pointer">
                                Update
                            </button>
                        </div>
                        <input type="text" name="tracking_number" value="{{ $order->shipment?->tracking_number }}" placeholder="No. Resi (opsional saat Shipped)" class="w-full rounded-xl border border-sand bg-canvas px-3 py-2 font-mono text-xs">
                    </form>
                @endif
            </div>
        </div>

        <div class="rounded-3xl border border-sand bg-white p-6 shadow-xs">
            <h2 class="text-base font-black uppercase tracking-wider text-stadium mb-4">Item Pesanan</h2>
            <div class="divide-y divide-sand/70">
                @foreach ($order->items as $item)
                    <div class="py-3 flex items-start justify-between gap-4 text-sm">
                        <div class="flex items-center gap-3">
                            <img src="{{ $item->variant->imageUrl() }}" alt="{{ $item->variant->product->name }}" class="h-14 w-14 rounded-xl bg-studio p-1 object-contain">
                            <div>
                                <a href="{{ route('products.show', $item->variant->product) }}" class="font-bold text-stadium hover:text-track">
                                    {{ $item->quantity }}x {{ $item->variant->product->name }}
                                </a>
                                <p class="font-mono text-[11px] text-slate-ink">
                                    {{ $item->variant->summaryLabel() }} · SKU: {{ $item->variant->sku }} · Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        <p class="font-mono font-bold text-stadium tabular-nums">
                            Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
