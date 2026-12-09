@extends('layouts.app')

@section('title', __('Podium Sport — Perlengkapan Olahraga Original'))

@section('content')
    @php
        $nikeProducts = $products->filter(fn ($p) => strtolower($p->brand->name) === 'nike')->values();
        $bestSellers = ($nikeProducts->isNotEmpty() ? $nikeProducts : $products)->take(4)->values();
        $allCatalogProducts = $products->values();

        $categoryCards = $categories->map(function ($category) use ($products) {
            $match = $products->first(fn ($p) => ($p->category?->parent?->id ?? $p->category?->id) === $category->id);
            $sportImageMap = [
                'lari' => '/images/products/nike-star-runner-black.jpg',
                'sepak-bola' => '/images/products/specs-lightspeed-reborn-fg.jpg',
                'badminton' => '/images/products/yonex-astrox-smash-carbon.jpg',
                'gym' => '/images/products/nike-metcon-training-9.jpg',
                'sepatu-lari' => '/images/products/nike-downshifter-lilac.jpg',
            ];

            return [
                'slug' => $category->slug,
                'label' => $category->name,
                'count' => $products->filter(fn ($p) => ($p->category?->parent?->slug ?? $p->category?->slug) === $category->slug)->count(),
                'image' => $sportImageMap[$category->slug]
                    ?? $match?->primaryImageUrl()
                    ?? '/images/products/nike-metcon-training-9.jpg',
            ];
        });
    @endphp

    {{-- 1. Atmospheric Full-Bleed Stadium Hero Banner --}}
    <section class="mx-auto max-w-7xl px-4 pt-5 pb-3 sm:px-6 lg:px-8">
        <div class="relative flex min-h-[430px] sm:min-h-[470px] lg:min-h-[510px] items-center overflow-hidden rounded-2xl border border-black/10 bg-[#0C0D10] text-white shadow-xl">
            <img
                src="{{ asset('images/banners/hero-performa-bg.jpg') }}"
                data-fallback-src="{{ asset('images/banners/nike-hero-model.jpg') }}"
                onerror="this.onerror=null;this.src=this.dataset.fallbackSrc;"
                alt="Atlet berlari dengan perlengkapan Podium Sport"
                class="absolute inset-0 h-full w-full object-cover object-[74%_center] md:object-center"
            >
            <div class="pointer-events-none absolute inset-y-0 left-0 w-full bg-gradient-to-r from-[#0B0C0F]/85 via-[#0B0C0F]/45 to-transparent lg:w-3/5"></div>

            {{-- Left Editorial Headline & CTAs --}}
            <div data-hero-slide="0" class="relative z-10 max-w-xl p-7 sm:p-11 lg:p-14 podium-fade-up">
                <p class="font-mono text-xs font-extrabold uppercase tracking-[0.22em] text-[#EA3829]">
                    {{ __('Koleksi Terbaru') }} <span class="tracking-normal">///</span>
                </p>

                <h1 class="mt-3 text-4xl font-black italic uppercase tracking-tight leading-[0.94] sm:text-5xl lg:text-[3.85rem]">
                    <span class="block text-white drop-shadow-sm">{{ __('Performa') }}</span>
                    <span class="block text-[#EA3829] drop-shadow-sm">{{ __('Tanpa Batas') }}</span>
                </h1>

                <p class="mt-5 max-w-md text-sm leading-relaxed text-white/85 sm:text-[15px]">
                    {{ __('Perlengkapan performa tinggi yang dirancang untuk melampaui batasmu dan membantumu berprestasi setiap hari.') }}
                    <span class="font-black text-[#EA3829]">///</span>
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3.5">
                    <a
                        href="#katalog"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#D92027] px-6 py-3.5 text-xs font-black uppercase tracking-wider text-white shadow-lg shadow-black/30 hover:bg-[#B8181F] transition-colors"
                    >
                        <span>{{ __('Belanja Produk Baru') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a
                        href="#promo"
                        class="inline-flex items-center rounded-lg border border-white/45 bg-black/40 px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-white backdrop-blur-xs hover:bg-white/15 transition-colors"
                    >
                        {{ __('Lihat Diskon') }}
                    </a>
                </div>
            </div>

            {{-- Floating Circular Discount Badge --}}
            <a
                href="#promo"
                aria-label="{{ __('Lihat Diskon') }} 40%"
                class="absolute right-4 top-4 z-10 flex h-24 w-24 flex-col items-center justify-center rounded-full bg-[#D92027] text-center text-white shadow-2xl transition-transform duration-300 hover:scale-105 sm:right-7 sm:top-[44%] sm:h-32 sm:w-32 sm:-translate-y-1/2 lg:right-9 lg:h-36 lg:w-36"
            >
                <span class="text-[10px] font-black uppercase tracking-wider leading-tight sm:text-xs">{{ __('Diskon') }}</span>
                <span class="mt-0.5 text-[9px] font-bold uppercase tracking-widest leading-tight text-white/95 sm:text-[11px]">{{ __('Hingga') }}</span>
                <span class="mt-0.5 text-2xl font-black leading-none tracking-tight tabular-nums sm:text-3xl lg:text-[2.5rem]">40%</span>
            </a>
        </div>

        {{-- Centered Store Metrics Pill --}}
        <div class="mt-4 flex justify-center">
            <div class="inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1 rounded-full border border-sand bg-white px-5 py-1.5 text-xs text-slate-ink shadow-2xs">
                <span><strong class="font-extrabold text-stadium">{{ $brands->count() }}</strong> {{ __('Brand Resmi') }}</span>
                <span aria-hidden="true" class="h-1 w-1 rounded-full bg-track"></span>
                <span><strong class="font-extrabold text-stadium">{{ $products->count() }}</strong> {{ __('Produk') }}</span>
                <span aria-hidden="true" class="h-1 w-1 rounded-full bg-track"></span>
                <span class="font-bold text-stadium">{{ __('100% Original') }}</span>
            </div>
        </div>

        {{-- 2. Structured 4-Column Store Highlights Strip --}}
        <div class="mt-5 grid grid-cols-1 overflow-hidden rounded-2xl border border-sand bg-white shadow-2xs divide-y divide-sand sm:grid-cols-2 sm:divide-y-0 sm:divide-x lg:grid-cols-4">
            <div class="flex items-center gap-3.5 px-5 py-4 transition-colors hover:bg-canvas/50">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-sand bg-canvas text-stadium">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-extrabold tracking-tight text-stadium">{{ __('Pengiriman Cepat') }}</p>
                    <p class="mt-0.5 truncate text-[11px] font-medium text-slate-ink">JNE &middot; J&amp;T &middot; SiCepat</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 px-5 py-4 transition-colors hover:bg-canvas/50">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-track/10 text-track">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-extrabold tracking-tight text-stadium">{{ __('Brand Resmi Original') }}</p>
                    <p class="mt-0.5 truncate text-[11px] font-medium text-slate-ink">{{ __('100% Terjamin Asli') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 px-5 py-4 transition-colors hover:bg-canvas/50">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-sand bg-canvas text-stadium">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-extrabold tracking-tight text-stadium">{{ __('Tukar Ukuran 7 Hari') }}</p>
                    <p class="mt-0.5 truncate text-[11px] font-medium text-slate-ink">{{ __('Mudah & tanpa ribet') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 px-5 py-4 transition-colors hover:bg-canvas/50">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-sand bg-canvas text-stadium">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-extrabold tracking-tight text-stadium">{{ __('Pembayaran Aman') }}</p>
                    <p class="mt-0.5 truncate text-[11px] font-medium text-slate-ink">{{ __('VA Bank & E-Wallet') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Belanja Berdasarkan Kategori --}}
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">{{ __('Kategori Olahraga') }}</p>
                <h2 class="mt-0.5 text-xl font-black tracking-tight text-stadium sm:text-2xl">
                    {{ __('Belanja Berdasarkan Kategori') }}
                </h2>
            </div>
            <a href="#katalog" class="font-mono text-xs font-bold text-slate-ink hover:text-stadium transition-colors">
                {{ __('Lihat Semua') }} &rarr;
            </a>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ($categoryCards as $circle)
                <button
                    type="button"
                    data-category-trigger="{{ $circle['slug'] }}"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-sand bg-white p-3 text-left transition-colors hover:border-stadium cursor-pointer"
                >
                    <div class="flex aspect-[4/3] w-full items-center justify-center overflow-hidden rounded-xl bg-studio p-2">
                        <img
                            src="{{ $circle['image'] }}"
                            alt="{{ $circle['label'] }}"
                            loading="lazy"
                            class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-105"
                        >
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-2 px-1">
                        <span class="text-xs font-extrabold text-stadium group-hover:text-track transition-colors">
                            {{ $circle['label'] }}
                        </span>
                        <span class="font-mono text-[10px] text-slate-ink">{{ $circle['count'] }} {{ __('item') }}</span>
                    </div>
                </button>
            @endforeach
        </div>
    </section>

    {{-- 4. Produk Terlaris (4-Column Grid Matching Catalog) --}}
    <section id="terlaris" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <div>
                    <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">{{ __('Pilihan Favorit') }}</p>
                    <h2 class="mt-0.5 text-xl font-black tracking-tight text-stadium sm:text-2xl">
                        {{ __('Produk Terlaris') }}
                    </h2>
                </div>
                <span class="mb-0.5 rounded bg-stadium px-2 py-0.5 font-mono text-[10px] font-bold uppercase text-white">Nike</span>
            </div>

            <a href="#katalog" class="font-mono text-xs font-bold text-slate-ink hover:text-track transition-colors">
                {{ __('Lihat Semua') }} &rarr;
            </a>
        </div>

        <div id="bestseller-track" class="mt-5 grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-5">
            @foreach ($bestSellers as $item)
                @php
                    $bsVariant = $item->variants->firstWhere('stock_quantity', '>', 0) ?? $item->variants->first();
                    $bsPrice = $bsVariant ? $bsVariant->effectivePrice() : (float) $item->base_price;
                    $bsReviewCount = $item->reviews->count();
                    $bsRating = $bsReviewCount > 0 ? $item->reviews->avg('rating') : null;
                    $bsColors = $item->variants->unique(fn ($v): string => strtolower((string) $v->color))->values();
                @endphp
                <a href="{{ route('products.show', $item) }}" class="group flex flex-col rounded-2xl border border-sand bg-white p-3 transition-colors hover:border-stadium">
                    <div class="relative flex aspect-square items-center justify-center overflow-hidden rounded-xl bg-studio p-2">
                        <img
                            src="{{ $bsVariant ? $bsVariant->imageUrl() : $item->primaryImageUrl() }}"
                            alt="{{ $item->name }}"
                            loading="lazy"
                            class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-105"
                        >
                        <span class="absolute left-2.5 top-2.5 font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">
                            {{ $item->brand->name }}
                        </span>
                    </div>

                    <div class="mt-3 flex flex-1 flex-col px-0.5">
                        <p class="line-clamp-1 text-sm font-bold text-stadium group-hover:text-track transition-colors">
                            {{ $item->name }}
                        </p>
                        @if ($bsColors->isNotEmpty())
                            <div class="mt-1.5 flex items-center gap-1">
                                @foreach ($bsColors as $bsColor)
                                    <span
                                        class="h-3 w-3 rounded-full border border-black/15"
                                        style="background-color: {{ $bsColor->colorHex() }}"
                                        title="{{ $bsColor->color }}"
                                    ></span>
                                @endforeach
                                <span class="ml-1 font-mono text-[10px] text-slate-ink">{{ $bsColors->count() }} {{ __('warna') }}</span>
                            </div>
                        @endif
                        <div class="mt-1.5 flex items-center justify-between gap-2">
                            <span class="font-mono text-sm font-black text-stadium tabular-nums">
                                Rp {{ number_format($bsPrice, 0, ',', '.') }}
                            </span>
                            <span class="inline-flex items-center gap-1 font-mono text-[11px] font-bold text-stadium">
                                <span class="{{ $bsRating ? 'text-amber-500' : 'text-sand' }}">&#9733;</span>
                                @if ($bsRating)
                                    {{ number_format((float) $bsRating, 1) }}
                                    <span class="font-normal text-slate-ink">({{ $bsReviewCount }})</span>
                                @else
                                    0.0
                                @endif
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 5. Dual Split Promo Banners --}}
    <section id="promo" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-5 lg:grid-cols-2">
            {{-- Left Dark Promo Card --}}
            <div class="flex items-center justify-between gap-4 overflow-hidden rounded-2xl bg-stadium px-7 py-7 text-white">
                <div class="max-w-xs space-y-2.5">
                    <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-[#F03E45]">
                        {{ __('Penawaran Terbatas') }}
                    </p>
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">
                        {{ __('Diskon Langsung') }} <span class="text-[#F03E45]">10%</span>
                    </h2>
                    <p class="text-xs leading-relaxed text-white/75">
                        @if ($activeVoucher)
                            {{ __('Pakai kode') }} <strong class="font-mono text-white">{{ $activeVoucher->code }}</strong> {{ __('atau') }} <strong class="font-mono text-white">SPORT10</strong> {{ __('saat checkout.') }}
                        @else
                            {{ __('Pakai kode') }} <strong class="font-mono text-white">SPORT10</strong> {{ __('saat checkout.') }}
                        @endif
                    </p>
                    <div class="pt-1">
                        <button
                            type="button"
                            data-copy-voucher="SPORT10"
                            class="rounded-xl bg-track px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white hover:bg-track-hover transition-colors cursor-pointer"
                        >
                            {{ __('Salin: SPORT10') }}
                        </button>
                    </div>
                </div>

                <div class="hidden sm:flex h-36 w-44 shrink-0 items-center justify-center">
                    <img
                        src="{{ asset('images/banners/hero-metcon.png') }}"
                        alt="Nike Metcon Training 9"
                        class="h-full w-full object-contain"
                    >
                </div>
            </div>

            {{-- Right Light Nike Running Card --}}
            <div class="flex items-center justify-between gap-4 overflow-hidden rounded-2xl border border-sand bg-white px-7 py-7 text-stadium">
                <div class="max-w-xs space-y-2.5">
                    <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">
                        {{ __('Nike Running Edition') }}
                    </p>
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">
                        {{ __('Ringan di Kaki. Tajam di Trek.') }}
                    </h2>
                    <p class="text-xs leading-relaxed text-slate-ink">
                        {{ __('Koleksi resmi dari :brands siap kirim ke seluruh Indonesia.', ['brands' => $brands->pluck('name')->implode(', ')]) }}
                    </p>
                    <div class="pt-1">
                        <a href="#katalog" data-brand-trigger="nike" class="inline-block rounded-xl bg-stadium px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white hover:bg-track transition-colors">
                            {{ __('Lihat Koleksi Nike') }}
                        </a>
                    </div>
                </div>

                <div class="hidden sm:flex h-36 w-44 shrink-0 items-center justify-center">
                    <img
                        src="{{ asset('images/banners/hero-star-runner.png') }}"
                        alt="Nike Star Runner 4"
                        class="h-full w-full object-contain"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Katalog Lengkap Interaktif --}}
    <section id="katalog" class="mx-auto max-w-7xl px-4 py-10 pb-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">{{ __('Koleksi Lengkap') }}</p>
                <h2 class="mt-0.5 text-xl font-black tracking-tight text-stadium sm:text-2xl">
                    {{ __('Katalog Perlengkapan Olahraga') }}
                </h2>
            </div>
            <p id="catalog-result-info" class="font-mono text-xs font-semibold text-slate-ink">
                {{ __('Menampilkan :shown dari :total produk', ['shown' => $allCatalogProducts->count(), 'total' => $allCatalogProducts->count()]) }}
            </p>
        </div>

        {{-- Clean Filter & Sort Bar --}}
        <div class="mt-5 flex flex-col gap-3 rounded-2xl border border-sand bg-white p-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-1.5" role="tablist" aria-label="Filter kategori produk">
                    <button
                        type="button"
                        data-category-filter="all"
                        aria-pressed="true"
                        class="rounded-full border border-stadium bg-stadium px-3.5 py-1.5 text-xs font-bold text-white transition-colors cursor-pointer"
                    >
                        {{ __('Semua') }}
                    </button>
                    @foreach ($categories as $category)
                        <button
                            type="button"
                            data-category-filter="{{ $category->slug }}"
                            aria-pressed="false"
                            class="rounded-full border border-sand bg-canvas px-3.5 py-1.5 text-xs font-bold text-slate-ink hover:border-stadium hover:text-stadium transition-colors cursor-pointer"
                        >
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-sand bg-canvas px-3 py-1.5 text-xs font-bold text-stadium hover:border-stadium transition-colors">
                        <input id="in-stock-filter" type="checkbox" class="rounded border-sand accent-track">
                        <span>{{ __('Stok Tersedia') }}</span>
                    </label>

                    <label for="gender-filter" class="sr-only">Filter Target Gender</label>
                    <select id="gender-filter" class="rounded-full border border-sand bg-canvas px-3 py-1.5 text-xs font-bold text-stadium focus:border-stadium focus:outline-none cursor-pointer">
                        <option value="all">{{ __('Semua Gender') }}</option>
                        @foreach (\App\Enums\GenderTarget::cases() as $gender)
                            <option value="{{ $gender->value }}">{{ $gender->label() }}</option>
                        @endforeach
                    </select>

                    <label for="sort-filter" class="sr-only">Urutkan Produk</label>
                    <select id="sort-filter" class="rounded-full border border-sand bg-canvas px-3 py-1.5 text-xs font-bold text-stadium focus:border-stadium focus:outline-none cursor-pointer">
                        <option value="featured">{{ __('Urutan: Unggulan') }}</option>
                        <option value="price-asc">{{ __('Harga: Terendah') }}</option>
                        <option value="price-desc">{{ __('Harga: Tertinggi') }}</option>
                        <option value="rating-desc">{{ __('Rating: Tertinggi') }}</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-1.5 border-t border-sand/60 pt-3">
                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink mr-1">{{ __('Brand') }}:</span>
                @foreach ($brands as $brand)
                    <button
                        type="button"
                        data-brand-filter="{{ strtolower($brand->name) }}"
                        class="rounded-full border border-sand bg-canvas px-3 py-1 font-mono text-[11px] font-bold text-stadium hover:border-stadium transition-colors cursor-pointer"
                    >
                        {{ $brand->name }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Active Filter Chips --}}
        <div id="active-filter-chips" class="hidden mt-3 flex flex-wrap items-center gap-2"></div>

        {{-- Uniform 4-Column Product Grid --}}
        <div id="product-grid" class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($allCatalogProducts as $index => $product)
                <x-product-card :product="$product" :order="$index" />
            @endforeach
        </div>

        <div id="catalog-empty-state" class="hidden mt-8 rounded-2xl border border-dashed border-sand bg-white p-12 text-center">
            <p class="text-base font-extrabold text-stadium">{{ __('Produk tidak ditemukan') }}</p>
            <p class="mt-1 text-sm text-slate-ink">{{ __('Coba reset filter kategori, brand, atau kata kunci.') }}</p>
            <button type="button" id="reset-catalog-filter" class="mt-4 rounded-xl bg-stadium px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-track transition-colors cursor-pointer">
                {{ __('Reset Filter') }}
            </button>
        </div>
    </section>

    {{-- Vue 3 Quick View Modal Root --}}
    <div
        id="quick-view-modal"
        data-cart-url="{{ route('cart.store') }}"
        data-login-url="{{ route('login') }}"
        data-authenticated="{{ auth()->check() ? '1' : '0' }}"
        data-csrf="{{ csrf_token() }}"
        data-locale="{{ app()->getLocale() }}"
    ></div>
@endsection
