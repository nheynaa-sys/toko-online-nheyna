@extends('layouts.admin')

@section('title', 'Pesanan & Resi — Admin Podium Sport')
@section('page_title', 'Manajemen Pesanan & Pengiriman')

@section('content')
    {{-- Status Filter + Search --}}
    <div class="flex flex-col gap-3 rounded-3xl border border-sand bg-white p-4 shadow-xs lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.orders.index', ['q' => $search]) }}" class="rounded-full border px-4 py-1.5 font-mono text-xs font-bold {{ $statusFilter === '' ? 'border-stadium bg-stadium text-white' : 'border-sand bg-canvas text-slate-ink hover:border-stadium' }}">
                Semua
            </a>
            @foreach (\App\Enums\OrderStatus::cases() as $status)
                <a href="{{ route('admin.orders.index', ['status' => $status->value, 'q' => $search]) }}" class="rounded-full border px-4 py-1.5 font-mono text-xs font-bold {{ $statusFilter === $status->value ? 'border-track bg-track text-white' : 'border-sand bg-canvas text-slate-ink hover:border-stadium' }}">
                    {{ $status->label() }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2">
            @if ($statusFilter !== '')
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search ?? '' }}"
                placeholder="Cari no. order atau pemesan..."
                class="rounded-xl border border-sand bg-canvas px-3.5 py-2 text-xs font-medium text-stadium focus:border-stadium focus:bg-white focus:outline-none"
            >
            <button type="submit" class="rounded-xl bg-stadium px-4 py-2 text-xs font-bold text-white hover:bg-track transition-colors cursor-pointer">
                Cari
            </button>
        </form>
    </div>

    {{-- Orders List --}}
    <div class="space-y-4">
        @forelse ($orders as $order)
            <div class="rounded-3xl border border-sand bg-white p-5 space-y-4 shadow-xs hover:border-stadium/25 transition-colors">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-sm font-black text-stadium hover:text-track">
                                {{ $order->order_number }}
                            </a>
                            <span class="rounded-full border px-2.5 py-0.5 font-mono text-[10px] font-bold {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
                            @if ($order->payment)
                                <span class="rounded-full border px-2.5 py-0.5 font-mono text-[10px] font-bold {{ $order->payment->status->badgeClasses() }}">
                                    {{ $order->payment->payment_method }} · {{ $order->payment->status->label() }}
                                </span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-slate-ink">
                            Pemesan: <strong>{{ $order->user?->full_name }}</strong> · {{ $order->address?->city }} · {{ $order->shipment?->courier }} {{ $order->shipment?->service_type }}
                            @if ($order->shipment?->tracking_number)
                                · Resi: <span class="font-mono font-bold text-stadium">{{ $order->shipment->tracking_number }}</span>
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="font-mono text-base font-extrabold text-stadium tabular-nums">
                            Rp {{ number_format((float) $order->final_amount, 0, ',', '.') }}
                        </span>
                        <a href="{{ route('admin.orders.show', $order) }}" class="rounded-full border border-sand bg-canvas px-4 py-1.5 text-xs font-bold text-stadium hover:border-stadium hover:bg-stadium hover:text-white transition-colors">
                            Detail
                        </a>
                    </div>
                </div>

                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex flex-wrap items-center gap-2 border-t border-sand/60 pt-3">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="rounded-xl border border-sand bg-canvas px-3 py-1.5 text-xs font-bold text-stadium">
                        @foreach (\App\Enums\OrderStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected($order->status === $status)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                    <input type="text" name="tracking_number" value="{{ $order->shipment?->tracking_number }}" placeholder="No. Resi Kurir" class="flex-1 min-w-44 rounded-xl border border-sand bg-canvas px-3 py-1.5 font-mono text-xs">
                    <button type="submit" class="rounded-xl bg-track px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-track-hover cursor-pointer">
                        Simpan Status
                    </button>
                </form>
            </div>
        @empty
            <div class="rounded-3xl border border-dashed border-sand bg-white p-12 text-center text-sm text-slate-ink">
                Tidak ada pesanan ditemukan untuk filter ini.
            </div>
        @endforelse
    </div>
@endsection
