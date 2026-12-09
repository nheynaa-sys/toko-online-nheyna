@extends('layouts.admin')

@section('title', 'Pesanan ' . $order->order_number . ' — Admin Podium Sport')
@section('page_title', 'Detail Pesanan ' . $order->order_number)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.orders.index') }}" class="font-mono text-xs font-bold text-slate-ink hover:text-stadium">&larr; Kembali ke Daftar Pesanan</a>
        <span class="rounded-full border px-3.5 py-1 font-mono text-xs font-bold {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-3xl border border-sand bg-white p-6 space-y-2.5 text-sm shadow-xs">
            <h2 class="font-mono text-[11px] font-bold uppercase tracking-widest text-slate-ink">Pelanggan &amp; Pengiriman</h2>
            <p class="font-bold text-stadium">{{ $order->user?->full_name }} ({{ $order->user?->email }})</p>
            @if ($order->address)
                <p class="text-xs text-slate-ink">{{ $order->address->label }} — {{ $order->address->recipient_name }} ({{ $order->address->phone_number }})</p>
                <p class="text-xs text-slate-ink">{{ $order->address->full_address }}, {{ $order->address->city }} {{ $order->address->postal_code }}</p>
            @endif
            @if ($order->shipment)
                <div class="pt-2 border-t border-sand/60 font-mono text-xs text-slate-ink space-y-1">
                    <p>Kurir: {{ $order->shipment->courier }} {{ $order->shipment->service_type }} · {{ $order->shipment->status->label() }}</p>
                    <div class="flex items-center gap-2">
                        <span>Resi: {{ $order->shipment->tracking_number ?? '-' }}</span>
                        @if ($order->shipment->tracking_number)
                            <button type="button" data-copy-text="{{ $order->shipment->tracking_number }}" class="rounded border border-sand bg-canvas px-2 py-0.5 text-[10px] font-bold text-stadium hover:border-stadium cursor-pointer">
                                Salin
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="rounded-3xl border border-sand bg-white p-6 space-y-3 text-sm shadow-xs">
            <h2 class="font-mono text-[11px] font-bold uppercase tracking-widest text-slate-ink">Update Status &amp; Resi</h2>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-3">
                @csrf
                @method('PATCH')
                <select name="status" class="w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm font-bold">
                    @foreach (\App\Enums\OrderStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected($order->status === $status)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <input type="text" name="tracking_number" value="{{ $order->shipment?->tracking_number }}" placeholder="No. Resi Kurir" class="w-full rounded-xl border border-sand bg-canvas px-3 py-2 font-mono text-sm">
                <button type="submit" class="w-full rounded-xl bg-stadium px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track cursor-pointer">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <div class="rounded-3xl border border-sand bg-white p-6 shadow-xs">
        <h2 class="text-sm font-black uppercase tracking-wider text-stadium mb-4">Item Pesanan</h2>
        <div class="divide-y divide-sand/60">
            @foreach ($order->items as $item)
                <div class="py-3 flex items-center justify-between text-sm">
                    <div class="flex items-center gap-3">
                        <img src="{{ $item->variant->imageUrl() }}" alt="{{ $item->variant->product->name }}" class="h-12 w-12 rounded-xl bg-studio p-1 object-contain">
                        <div>
                            <p class="font-bold text-stadium">{{ $item->quantity }}x {{ $item->variant->product->name }}</p>
                            <p class="font-mono text-[11px] text-slate-ink">{{ $item->variant->summaryLabel() }} · SKU: {{ $item->variant->sku }}</p>
                        </div>
                    </div>
                    <p class="font-mono font-bold text-stadium tabular-nums">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
