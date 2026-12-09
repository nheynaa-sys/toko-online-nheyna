@php
    $totalQty = $cartItems->sum('quantity');
    $subtotal = $cartItems->sum(fn ($item) => $item->variant->effectivePrice() * $item->quantity);
    $promoTarget = 300000;
    $promoProgress = min(100, (int) round(($subtotal / $promoTarget) * 100));
@endphp

<div
    id="cart-drawer-overlay"
    class="fixed inset-0 z-50 hidden bg-stadium/55 backdrop-blur-xs transition-opacity"
    aria-hidden="true"
></div>

<aside
    id="cart-drawer"
    aria-label="{{ __('Keranjang Belanja') }}"
    class="fixed inset-y-0 right-0 z-50 flex w-full max-w-md translate-x-full flex-col bg-canvas shadow-2xl transition-transform duration-300 ease-out"
>
    <div class="flex items-center justify-between border-b border-sand bg-white px-6 py-4">
        <div class="flex items-center gap-2.5">
            <h2 class="text-sm font-black uppercase tracking-wider text-stadium">{{ __('Keranjang Belanja') }}</h2>
            <span id="drawer-cart-count" class="rounded-full bg-stadium px-2.5 py-0.5 font-mono text-[11px] font-bold text-white">{{ $totalQty }} {{ __('item') }}</span>
        </div>
        <button
            type="button"
            id="cart-drawer-close"
            aria-label="{{ __('Tutup keranjang') }}"
            class="rounded-xl border border-sand p-1.5 text-slate-ink hover:bg-studio hover:text-stadium transition-colors cursor-pointer"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Voucher Threshold Progress --}}
    @auth
        @if ($totalQty > 0)
            <div class="border-b border-sand bg-studio/70 px-6 py-3 space-y-1.5">
                <div class="flex items-center justify-between font-mono text-[11px]">
                    @if ($subtotal >= $promoTarget)
                        <span class="font-bold text-emerald-700">{{ __('Voucher SPORT10 (-10%) siap dipakai!') }}</span>
                    @else
                        <span class="text-slate-ink">{{ __('Tambah') }} <strong class="text-stadium">Rp {{ number_format($promoTarget - $subtotal, 0, ',', '.') }}</strong> {{ __('untuk voucher SPORT10') }}</span>
                    @endif
                    <span class="font-bold text-stadium">{{ $promoProgress }}%</span>
                </div>
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-sand">
                    <div class="h-full rounded-full transition-all duration-300 {{ $subtotal >= $promoTarget ? 'bg-emerald-600' : 'bg-track' }}" style="width: {{ $promoProgress }}%"></div>
                </div>
            </div>
        @endif
    @endauth

    <div id="cart-items-container" class="flex-1 overflow-y-auto px-6 py-5 space-y-3">
        @auth
            @forelse ($cartItems as $item)
                <div class="flex gap-3.5 rounded-2xl border border-sand bg-white p-3.5 hover:border-stadium/25 transition-colors">
                    <a href="{{ route('products.show', $item->variant->product) }}" class="shrink-0">
                        <img
                            src="{{ $item->variant->imageUrl() }}"
                            alt="{{ $item->variant->product->name }}"
                            class="h-20 w-20 rounded-xl bg-studio p-1 object-contain"
                        >
                    </a>
                    <div class="min-w-0 flex-1 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-track">{{ $item->variant->product->brand->name }}</p>
                                <a href="{{ route('products.show', $item->variant->product) }}" class="block truncate text-sm font-bold text-stadium hover:text-track">
                                    {{ $item->variant->product->name }}
                                </a>
                                <p class="text-[11px] text-slate-ink">{{ $item->variant->summaryLabel() }}</p>
                            </div>
                            <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-bold text-track hover:underline cursor-pointer">{{ __('Hapus') }}</button>
                            </form>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                <form action="{{ route('cart.update', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                    <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-lg border border-sand text-xs font-bold text-stadium hover:bg-studio cursor-pointer">-</button>
                                </form>
                                <span class="w-6 text-center font-mono text-xs font-bold tabular-nums">{{ $item->quantity }}</span>
                                <form action="{{ route('cart.update', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                    <button
                                        type="submit"
                                        @disabled($item->quantity >= $item->variant->stock_quantity)
                                        class="flex h-7 w-7 items-center justify-center rounded-lg border border-sand text-xs font-bold text-stadium hover:bg-studio disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                                    >+</button>
                                </form>
                            </div>
                            <p class="font-mono text-xs font-bold text-stadium tabular-nums">
                                Rp {{ number_format($item->variant->effectivePrice() * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="flex h-full flex-col items-center justify-center text-center py-12 space-y-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-studio text-slate-ink">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-stadium">{{ __('Keranjang kamu masih kosong') }}</p>
                    <p class="max-w-xs text-xs text-slate-ink">{{ __('Pilih perlengkapan olahraga dan varian ukuran favoritmu untuk mulai checkout.') }}</p>
                </div>
            @endforelse
        @else
            <div class="flex h-full flex-col items-center justify-center text-center py-12 space-y-3">
                <p class="text-sm font-bold text-stadium">{{ __('Masuk untuk menyimpan keranjang') }}</p>
                <p class="max-w-xs text-xs text-slate-ink">{{ __('Keranjang belanja tersimpan otomatis di akun Podium Sport kamu.') }}</p>
                <a href="{{ route('login') }}" class="rounded-full bg-stadium px-5 py-2 text-xs font-bold text-white hover:bg-stadium-light transition-colors">
                    {{ __('Masuk Sekarang') }}
                </a>
            </div>
        @endauth
    </div>

    <div class="border-t border-sand bg-white px-6 py-5 space-y-4">
        <div class="flex items-center justify-between text-sm">
            <span class="font-medium text-slate-ink">{{ __('Subtotal Produk') }}</span>
            <span id="cart-subtotal" class="font-mono text-lg font-bold text-stadium tabular-nums">Rp {{ number_format((float) $subtotal, 0, ',', '.') }}</span>
        </div>

        @auth
            @if ($totalQty > 0)
                <a href="{{ route('checkout.index') }}" class="block w-full rounded-xl bg-track px-5 py-3.5 text-center text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track-hover transition-colors">
                    {{ __('Lanjut ke Checkout') }}
                </a>
            @else
                <button type="button" disabled class="w-full rounded-xl bg-sand px-5 py-3.5 text-xs font-extrabold uppercase tracking-wider text-slate-ink cursor-not-allowed">
                    {{ __('Lanjut ke Checkout') }}
                </button>
            @endif
        @else
            <a href="{{ route('login') }}" class="block w-full rounded-xl bg-stadium px-5 py-3.5 text-center text-xs font-extrabold uppercase tracking-wider text-white hover:bg-stadium-light transition-colors">
                {{ __('Masuk untuk Checkout') }}
            </a>
        @endauth
    </div>
</aside>
