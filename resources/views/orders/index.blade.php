@extends('layouts.app')

@section('title', 'Pesanan Saya — Podium Sport')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Podium Sport · Pesanan</span>
                <h1 class="mt-1 text-2xl font-black tracking-tight text-stadium sm:text-3xl">
                    {{ $isAdmin ? 'Daftar Semua Pesanan (Admin)' : 'Riwayat Pesanan Saya' }}
                </h1>
                <p class="mt-1 text-sm text-slate-ink">Pantau status pesanan, konfirmasi pembayaran, dan nomor resi kurir.</p>
            </div>
            <a href="{{ route('home') }}#katalog" class="rounded-full bg-stadium px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track transition-colors">
                Belanja Lagi
            </a>
        </div>

        <div class="space-y-4">
            @forelse ($orders as $order)
                <div class="rounded-3xl border border-sand bg-white p-5 sm:p-6 hover:border-stadium/25 transition-colors shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('orders.show', $order) }}" class="font-mono text-sm font-extrabold text-stadium hover:text-track">
                                    {{ $order->order_number }}
                                </a>
                                <span class="rounded-full border px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase {{ $order->status->badgeClasses() }}">
                                    {{ $order->status->label() }}
                                </span>
                                @if ($order->payment)
                                    <span class="rounded-full border px-2.5 py-0.5 font-mono text-[10px] font-bold {{ $order->payment->status->badgeClasses() }}">
                                        {{ $order->payment->payment_method }} · {{ $order->payment->status->label() }}
                                    </span>
                                @endif
                                @if ($order->shipment)
                                    <span class="rounded-full bg-canvas border border-sand px-2.5 py-0.5 font-mono text-[10px] font-bold text-slate-ink">
                                        {{ $order->shipment->courier }} {{ $order->shipment->service_type }} · {{ $order->shipment->status->label() }}
                                    </span>
                                @endif
                            </div>
                            <p class="mt-1.5 text-xs text-slate-ink">
                                {{ $order->items->count() }} item · Tujuan: {{ $order->address?->city }} · {{ $order->created_at?->format('d M Y H:i') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-4">
                            <p class="font-mono text-base font-extrabold text-stadium tabular-nums">
                                Rp {{ number_format((float) $order->final_amount, 0, ',', '.') }}
                            </p>
                            <a href="{{ route('orders.show', $order) }}" class="rounded-full border border-sand bg-canvas px-4 py-2 text-xs font-bold text-stadium hover:border-stadium hover:bg-stadium hover:text-white transition-colors">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl border border-dashed border-sand bg-white p-12 text-center space-y-3">
                    <p class="text-base font-bold text-stadium">Belum ada pesanan</p>
                    <p class="text-sm text-slate-ink">Jelajahi katalog perlengkapan olahraga kami untuk mulai memesan.</p>
                    <a href="{{ route('home') }}#katalog" class="inline-block rounded-full bg-track px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-track-hover">
                        Lihat Katalog
                    </a>
                </div>
            @endforelse
        </div>
    </section>
@endsection
