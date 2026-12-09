@extends('layouts.admin')

@section('title', 'Dashboard Admin — Podium Sport')
@section('page_title', 'Ringkasan Toko')

@section('content')
    {{-- Quick Actions --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-sand bg-white px-6 py-4 shadow-xs">
        <div>
            <p class="text-sm font-extrabold text-stadium">Selamat datang, {{ auth()->user()->full_name }}</p>
            <p class="text-xs text-slate-ink">Pantau performa penjualan, stok varian, dan manajemen akun Podium Sport.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.products.index') }}" class="rounded-full bg-stadium px-4 py-2 text-xs font-bold text-white hover:bg-track transition-colors">
                + Kelola Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="rounded-full border border-sand bg-canvas px-4 py-2 text-xs font-bold text-stadium hover:border-stadium transition-colors">
                Kelola Pesanan
            </a>
            <a href="{{ route('admin.users.index') }}" class="rounded-full border border-sand bg-canvas px-4 py-2 text-xs font-bold text-stadium hover:border-stadium transition-colors">
                Kelola Pengguna
            </a>
            <a href="{{ route('admin.profile.edit') }}" class="rounded-full border border-sand bg-canvas px-4 py-2 text-xs font-bold text-stadium hover:border-stadium transition-colors">
                Profil Admin
            </a>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-sand bg-white p-5 shadow-xs hover:border-stadium/25 transition-colors">
            <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-slate-ink">Total Pendapatan</p>
            <p class="mt-2 font-mono text-2xl font-black text-stadium tabular-nums">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-ink">Order lunas hingga selesai</p>
        </div>

        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="block rounded-3xl border border-sand bg-white p-5 shadow-xs hover:border-track transition-colors">
            <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Perlu Diproses</p>
            <p class="mt-2 font-mono text-2xl font-black text-track tabular-nums">{{ $pendingOrdersCount }}</p>
            <p class="mt-1 text-xs text-slate-ink">Status pending, paid &amp; packed &rarr;</p>
        </a>

        <a href="{{ route('admin.products.index') }}" class="block rounded-3xl border border-sand bg-white p-5 shadow-xs hover:border-stadium transition-colors">
            <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-slate-ink">Total Produk</p>
            <p class="mt-2 font-mono text-2xl font-black text-stadium tabular-nums">{{ $totalProductsCount }}</p>
            <p class="mt-1 text-xs text-slate-ink">Katalog aktif &amp; non-aktif &rarr;</p>
        </a>

        <a href="{{ route('admin.users.index', ['role' => 'customer']) }}" class="block rounded-3xl border border-sand bg-white p-5 shadow-xs hover:border-stadium transition-colors">
            <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-slate-ink">Total Member (User)</p>
            <p class="mt-2 font-mono text-2xl font-black text-stadium tabular-nums">{{ $totalCustomersCount }}</p>
            <p class="mt-1 text-xs text-slate-ink">Akun customer terdaftar &rarr;</p>
        </a>
    </div>

    {{-- Order Pipeline Breakdown --}}
    <div class="rounded-3xl border border-sand bg-white p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-sand pb-3">
            <div>
                <h2 class="text-sm font-black uppercase tracking-wider text-stadium">Pipeline Status Pesanan</h2>
                <p class="text-xs text-slate-ink">Distribusi {{ $totalOrdersCount }} total transaksi di Podium Sport.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="font-mono text-xs font-bold text-track hover:underline">Kelola Semua &rarr;</a>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            @foreach (\App\Enums\OrderStatus::cases() as $status)
                @php
                    $count = $statusCounts[$status->value] ?? 0;
                    $percent = $totalOrdersCount > 0 ? round(($count / $totalOrdersCount) * 100) : 0;
                @endphp
                <a href="{{ route('admin.orders.index', ['status' => $status->value]) }}" class="rounded-2xl border border-sand bg-canvas p-3.5 hover:border-stadium transition-colors">
                    <span class="inline-flex rounded-full border px-2 py-0.5 font-mono text-[10px] font-bold {{ $status->badgeClasses() }}">
                        {{ $status->label() }}
                    </span>
                    <p class="mt-2 font-mono text-xl font-black text-stadium tabular-nums">{{ $count }}</p>
                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-sand">
                        <div class="h-full rounded-full bg-stadium" style="width: {{ $percent }}%"></div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-12">
        {{-- Recent Orders --}}
        <div class="lg:col-span-7 rounded-3xl border border-sand bg-white p-6 space-y-4 shadow-xs">
            <div class="flex items-center justify-between border-b border-sand pb-3">
                <h2 class="text-sm font-black uppercase tracking-wider text-stadium">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="font-mono text-xs font-bold text-track hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="divide-y divide-sand/70">
                @forelse ($recentOrders as $order)
                    <div class="py-3 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-mono font-extrabold text-stadium hover:text-track">
                                    {{ $order->order_number }}
                                </a>
                                <span class="rounded-full border px-2 py-0.5 font-mono text-[10px] font-bold {{ $order->status->badgeClasses() }}">
                                    {{ $order->status->label() }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-ink">{{ $order->user?->full_name }} · {{ $order->shipment?->courier ?? 'Kurir' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-mono font-bold text-stadium tabular-nums">Rp {{ number_format((float) $order->final_amount, 0, ',', '.') }}</p>
                            <p class="font-mono text-[10px] text-slate-ink">{{ $order->payment?->status->label() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-ink">Belum ada pesanan masuk.</p>
                @endforelse
            </div>
        </div>

        {{-- Low Stock Variants --}}
        <div class="lg:col-span-5 rounded-3xl border border-sand bg-white p-6 space-y-4 shadow-xs">
            <div class="flex items-center justify-between border-b border-sand pb-3">
                <h2 class="text-sm font-black uppercase tracking-wider text-stadium">Stok Varian Menipis</h2>
                <a href="{{ route('admin.products.index') }}" class="font-mono text-xs font-bold text-track hover:underline">Kelola Stok &rarr;</a>
            </div>

            <div class="divide-y divide-sand/70">
                @forelse ($lowStockVariants as $variant)
                    <div class="py-3 flex items-center justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-stadium">{{ $variant->product->name }}</p>
                            <p class="font-mono text-[11px] text-slate-ink">{{ $variant->sku }} · {{ $variant->size }} / {{ $variant->color }}</p>
                        </div>
                        <span class="shrink-0 rounded-full {{ $variant->stock_quantity <= 5 ? 'bg-track text-white' : 'bg-canvas border border-sand text-stadium' }} px-2.5 py-0.5 font-mono text-xs font-bold">
                            Sisa {{ $variant->stock_quantity }}
                        </span>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-ink">Semua stok varian aman.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
