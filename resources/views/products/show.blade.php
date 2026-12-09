@extends('layouts.app')

@section('title', $product->name . ' — Podium Sport')

@section('content')
    @php
        $defaultVariant = $product->variants->firstWhere('stock_quantity', '>', 0) ?? $product->variants->first();
        $reviewCount = $product->reviews->count();
        $avgRating = $reviewCount > 0 ? (float) $product->reviews->avg('rating') : 0.0;
        $colorVariants = $product->variants
            ->filter(fn ($v): bool => filled($v->color))
            ->unique(fn ($v): string => strtolower(trim((string) $v->color)))
            ->values();
    @endphp

    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 space-y-12">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-mono text-xs text-slate-ink">
            <a href="{{ route('home') }}" class="hover:text-stadium transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('home', ['category' => $product->category?->parent?->slug ?? $product->category?->slug]) }}#katalog" class="hover:text-stadium transition-colors">
                {{ $product->category?->name }}
            </a>
            <span>/</span>
            <span class="font-bold text-stadium">{{ $product->name }}</span>
        </nav>

        <div class="grid gap-10 lg:grid-cols-12">
            {{-- Left: Studio Gallery --}}
            <div class="lg:col-span-6 space-y-4">
                @php
                    $initialImage = $defaultVariant ? $defaultVariant->imageUrl() : $product->primaryImageUrl();
                    $galleryUrls = collect([$product->primaryImageUrl()])
                        ->merge($product->images->pluck('image_url'))
                        ->merge($product->variants->pluck('image_url'))
                        ->filter()
                        ->unique()
                        ->values();
                @endphp
                <div class="group relative flex aspect-square items-center justify-center overflow-hidden rounded-3xl border border-sand bg-studio p-6">
                    <img
                        id="detail-main-image"
                        src="{{ $initialImage }}"
                        alt="{{ $product->name }}"
                        class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-105"
                    >
                    <span class="absolute left-4 top-4 rounded-full bg-stadium px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-white">
                        {{ $product->brand->name }}
                    </span>
                    @if ($avgRating)
                        <span class="absolute right-4 top-4 rounded-full bg-white px-3 py-1 font-mono text-xs font-bold text-stadium shadow-xs">
                            <span class="text-track">★</span> {{ number_format((float) $avgRating, 1) }}
                        </span>
                    @endif
                </div>

                @if ($galleryUrls->count() > 1)
                    <div class="flex flex-wrap gap-3">
                        @foreach ($galleryUrls as $thumbUrl)
                            <button
                                type="button"
                                data-gallery-thumb="{{ $thumbUrl }}"
                                class="h-16 w-16 overflow-hidden rounded-xl border bg-studio p-1 transition-colors cursor-pointer {{ $thumbUrl === $initialImage ? 'border-stadium' : 'border-sand hover:border-stadium/50' }}"
                            >
                                <img src="{{ $thumbUrl }}" alt="{{ $product->name }}" class="h-full w-full object-contain">
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Store Guarantees --}}
                <div class="grid grid-cols-3 gap-3">
                    <div class="rounded-2xl border border-sand bg-white p-3 text-center">
                        <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-track">100% Original</p>
                        <p class="mt-0.5 text-[11px] text-slate-ink">Garansi Brand Resmi</p>
                    </div>
                    <div class="rounded-2xl border border-sand bg-white p-3 text-center">
                        <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-stadium">3 Ekspedisi</p>
                        <p class="mt-0.5 text-[11px] text-slate-ink">JNE · J&amp;T · SiCepat</p>
                    </div>
                    <div class="rounded-2xl border border-sand bg-white p-3 text-center">
                        <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-stadium">Tukar Ukuran</p>
                        <p class="mt-0.5 text-[11px] text-slate-ink">Maks. 7 Hari Kerja</p>
                    </div>
                </div>
            </div>

            {{-- Right: Info & Interactive Variant Selector --}}
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2 font-mono text-[11px] font-bold uppercase tracking-wider">
                        <span class="rounded-full bg-stadium px-3 py-1 text-white">{{ $product->brand->name }}</span>
                        <span class="rounded-full border border-sand bg-white px-3 py-1 text-track">{{ $product->category->name }}</span>
                        <span class="rounded-full border border-sand bg-white px-3 py-1 text-slate-ink">{{ $product->gender_target->label() }}</span>
                    </div>

                    <h1 class="mt-4 text-3xl font-black tracking-tight text-stadium sm:text-4xl">{{ $product->name }}</h1>
                    <div class="mt-2.5 flex flex-wrap items-center gap-3">
                        <a href="#ulasan" class="inline-flex items-center gap-1.5 rounded-full border border-sand bg-white px-3 py-1 text-xs font-bold text-stadium hover:border-stadium transition-colors">
                            <span class="flex items-center text-amber-500" aria-hidden="true">
                                @for ($star = 1; $star <= 5; $star++)
                                    <span class="{{ $star <= round($avgRating) ? 'text-amber-500' : 'text-sand' }}">&#9733;</span>
                                @endfor
                            </span>
                            <span class="font-mono font-black">{{ number_format($avgRating, 1) }}</span>
                            <span class="text-slate-ink font-medium">({{ $reviewCount }} {{ __('Ulasan') }})</span>
                        </a>
                    </div>
                    <p id="selected-variant-price" class="mt-3 font-mono text-2xl font-extrabold text-track tabular-nums">
                        Rp {{ number_format($defaultVariant ? $defaultVariant->effectivePrice() : (float) $product->base_price, 0, ',', '.') }}
                    </p>
                    @if ($defaultVariant)
                        <p id="selected-variant-summary" class="mt-1.5 font-mono text-xs font-semibold text-slate-ink">
                            Ukuran: {{ $defaultVariant->size }} · Warna: {{ $defaultVariant->color }} · Stok: {{ $defaultVariant->stock_quantity }}
                        </p>
                    @endif
                    <p class="mt-3 text-sm leading-relaxed text-slate-ink">{{ $product->description }}</p>
                </div>

                <form action="{{ route('cart.store') }}" method="POST" class="space-y-5 rounded-3xl border border-sand bg-white p-6 shadow-xs">
                    @csrf
                    @if ($colorVariants->isNotEmpty())
                        <div>
                            <h2 class="font-mono text-[11px] font-bold uppercase tracking-widest text-slate-ink mb-2.5">{{ __('Pilih Warna') }}</h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($colorVariants as $cv)
                                    @php
                                        $isColorSelected = $defaultVariant && strtolower((string) $defaultVariant->color) === strtolower((string) $cv->color);
                                    @endphp
                                    <button
                                        type="button"
                                        data-detail-color-swatch="{{ $cv->id }}"
                                        data-color-name="{{ $cv->color }}"
                                        aria-pressed="{{ $isColorSelected ? 'true' : 'false' }}"
                                        class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-xs font-bold transition-colors cursor-pointer {{ $isColorSelected ? 'border-stadium bg-stadium text-white' : 'border-sand bg-canvas text-stadium hover:border-stadium' }}"
                                    >
                                        <span class="h-3.5 w-3.5 rounded-full border border-black/20 shrink-0" style="background-color: {{ $cv->colorHex() }}"></span>
                                        <span>{{ $cv->color }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div>
                        <h2 class="font-mono text-[11px] font-bold uppercase tracking-widest text-slate-ink mb-3">Pilih Varian (Ukuran, Warna &amp; Material)</h2>
                        <div class="space-y-2.5">
                            @foreach ($product->variants as $variant)
                                @php
                                    $isDefault = $defaultVariant && $defaultVariant->id === $variant->id;
                                    $variantPrice = $variant->effectivePrice();
                                @endphp
                                <label class="flex cursor-pointer items-center justify-between gap-3 rounded-2xl border border-sand p-3.5 transition-all hover:border-stadium/40 has-[:checked]:border-stadium has-[:checked]:bg-canvas has-[:checked]:shadow-xs {{ $variant->stock_quantity <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <div class="flex items-center gap-3">
                                        <input
                                            type="radio"
                                            name="product_variant_id"
                                            value="{{ $variant->id }}"
                                            data-variant-option
                                            data-variant-price="{{ $variantPrice }}"
                                            data-variant-size="{{ $variant->size }}"
                                            data-variant-color="{{ $variant->color }}"
                                            data-variant-image="{{ $variant->imageUrl() }}"
                                            data-variant-material="{{ $variant->material_or_spec ?? '' }}"
                                            data-variant-sku="{{ $variant->sku }}"
                                            data-variant-stock="{{ $variant->stock_quantity }}"
                                            data-variant-weight="{{ $variant->weight_gram }}"
                                            @checked($isDefault)
                                            @disabled($variant->stock_quantity <= 0)
                                            class="accent-stadium"
                                        >
                                        <img
                                            src="{{ $variant->imageUrl() }}"
                                            alt="{{ $variant->color }}"
                                            class="h-10 w-10 shrink-0 rounded-lg border border-sand bg-studio object-contain p-0.5"
                                        >
                                        <div>
                                            <p class="text-sm font-extrabold text-stadium">
                                                {{ $variant->size }} · {{ $variant->color }}
                                                @if ($variant->material_or_spec)
                                                    <span class="font-normal text-slate-ink">({{ $variant->material_or_spec }})</span>
                                                @endif
                                            </p>
                                            <p class="font-mono text-[11px] text-slate-ink">
                                                SKU: {{ $variant->sku }} · {{ $variant->weight_gram }}g · Stok: {{ $variant->stock_quantity }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="font-mono text-sm font-bold text-stadium tabular-nums">
                                        Rp {{ number_format($variantPrice, 0, ',', '.') }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-wrap items-end gap-3">
                        <div>
                            <label for="quantity" class="block font-mono text-[11px] font-bold uppercase tracking-wider text-slate-ink">Jumlah</label>
                            <div class="mt-1 inline-flex items-center rounded-xl border border-sand bg-canvas p-1">
                                <button type="button" id="qty-decrease" aria-label="Kurangi jumlah" class="flex h-8 w-8 items-center justify-center rounded-lg text-sm font-black text-stadium hover:bg-white cursor-pointer">-</button>
                                <input
                                    id="quantity"
                                    type="number"
                                    name="quantity"
                                    min="1"
                                    max="{{ max(1, (int) ($defaultVariant?->stock_quantity ?? 1)) }}"
                                    value="1"
                                    class="w-12 bg-transparent text-center font-mono text-sm font-bold text-stadium focus:outline-none tabular-nums"
                                >
                                <button type="button" id="qty-increase" aria-label="Tambah jumlah" class="flex h-8 w-8 items-center justify-center rounded-lg text-sm font-black text-stadium hover:bg-white cursor-pointer">+</button>
                            </div>
                        </div>
                        <div class="flex-1 min-w-48">
                            @auth
                                <button
                                    type="submit"
                                    id="detail-add-to-cart-btn"
                                    @disabled(! $defaultVariant || $defaultVariant->stock_quantity <= 0)
                                    class="w-full rounded-xl bg-track px-5 py-3 text-xs font-black uppercase tracking-wider text-white hover:bg-track-hover disabled:bg-sand disabled:text-slate-ink transition-all active:scale-[0.99] cursor-pointer"
                                >
                                    Tambah ke Keranjang
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="block w-full rounded-xl bg-stadium px-5 py-3 text-center text-xs font-black uppercase tracking-wider text-white hover:bg-stadium-light transition-colors">
                                    Masuk untuk Memesan
                                </a>
                            @endauth
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Verified Reviews & Rating Section --}}
        <div id="ulasan" class="rounded-3xl border border-sand bg-white p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-black tracking-tight text-stadium">Rating &amp; Ulasan Pembeli</h2>
                    <p class="text-xs text-slate-ink">Penilaian pelanggan Podium Sport berdasarkan pengalaman penggunaan nyata.</p>
                </div>
                <span class="rounded-full bg-canvas border border-sand px-3.5 py-1 font-mono text-xs font-bold text-stadium">
                    {{ $reviewCount }} {{ __('Ulasan') }}
                </span>
            </div>

            {{-- Overall Score & Distribution Breakdown --}}
            <div class="grid gap-6 rounded-2xl border border-sand bg-canvas/70 p-5 sm:grid-cols-12 items-center">
                <div class="sm:col-span-4 text-center sm:border-r sm:border-sand sm:pr-4">
                    <p class="font-mono text-4xl font-black text-stadium tabular-nums">{{ number_format($avgRating, 1) }}<span class="text-base font-bold text-slate-ink"> / 5.0</span></p>
                    <div class="mt-1.5 flex items-center justify-center gap-1 text-lg" aria-hidden="true">
                        @for ($star = 1; $star <= 5; $star++)
                            <span class="{{ $star <= round($avgRating) ? 'text-amber-500' : 'text-sand' }}">&#9733;</span>
                        @endfor
                    </div>
                    <p class="mt-1 text-xs font-medium text-slate-ink">{{ $reviewCount }} {{ __('Ulasan') }}</p>
                </div>

                <div class="sm:col-span-8 space-y-1.5">
                    @for ($score = 5; $score >= 1; $score--)
                        @php
                            $countForStar = $product->reviews->where('rating', $score)->count();
                            $pct = $reviewCount > 0 ? (int) round(($countForStar / $reviewCount) * 100) : 0;
                        @endphp
                        <div class="flex items-center gap-2.5 text-xs">
                            <span class="w-8 font-mono font-bold text-stadium">{{ $score }} &#9733;</span>
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-sand/70">
                                <div class="h-full rounded-full bg-amber-500 transition-all" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="w-8 text-right font-mono text-[11px] text-slate-ink tabular-nums">{{ $countForStar }}</span>
                        </div>
                    @endfor
                </div>
            </div>

            @auth
                @php
                    $initialRating = (int) ($userDirectReview?->rating ?? 5);
                    $initialComment = (string) ($userDirectReview?->comment ?? '');
                @endphp
                <form action="{{ route('reviews.store', $product) }}" method="POST" class="rounded-2xl border border-sand bg-canvas p-4 space-y-3">
                    @csrf
                    @if ($eligibleOrder)
                        <input type="hidden" name="order_id" value="{{ $eligibleOrder->id }}">
                    @endif
                    <input type="hidden" id="review-rating-input" name="rating" value="{{ $eligibleOrder ? 5 : $initialRating }}">
                    <p class="font-mono text-xs font-bold text-stadium">
                        @if ($eligibleOrder)
                            Tulis ulasan terverifikasi untuk pesanan {{ $eligibleOrder->order_number }}
                        @elseif ($userDirectReview)
                            Perbarui rating &amp; ulasan Anda untuk {{ $product->name }}
                        @else
                            Berikan rating &amp; ulasan Anda untuk {{ $product->name }}
                        @endif
                    </p>
                    <div class="grid gap-3 sm:grid-cols-4 items-center">
                        <div>
                            <span class="block text-xs font-semibold text-slate-ink mb-1">Rating</span>
                            <div class="flex items-center gap-1" role="group" aria-label="Pilih rating bintang">
                                @for ($r = 1; $r <= 5; $r++)
                                    <button type="button" data-star-rating="{{ $r }}" aria-label="{{ $r }} Bintang" class="text-2xl leading-none text-track transition-transform hover:scale-110 cursor-pointer">★</button>
                                @endfor
                            </div>
                        </div>
                        <div class="sm:col-span-3">
                            <label for="review-comment-input" class="block text-xs font-semibold text-slate-ink">Komentar</label>
                            <input
                                id="review-comment-input"
                                type="text"
                                name="comment"
                                value="{{ $eligibleOrder ? '' : $initialComment }}"
                                placeholder="Bagaimana kenyamanan, warna &amp; performa produk ini?"
                                class="mt-1 w-full rounded-xl border border-sand bg-white px-3 py-2 text-sm focus:border-stadium focus:outline-none"
                            >
                        </div>
                    </div>
                    <button type="submit" class="rounded-xl bg-stadium px-4 py-2 text-xs font-bold uppercase tracking-wider text-white hover:bg-track transition-colors cursor-pointer">
                        {{ __('Kirim Rating & Ulasan') }}
                    </button>
                </form>
            @else
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-dashed border-sand bg-canvas/60 px-4 py-3">
                    <p class="text-xs font-medium text-slate-ink">Ingin memberikan rating bintang untuk produk ini?</p>
                    <a href="{{ route('login') }}" class="rounded-xl bg-stadium px-4 py-2 text-xs font-bold uppercase tracking-wider text-white hover:bg-track transition-colors">
                        Masuk untuk Memberi Rating
                    </a>
                </div>
            @endauth

            <div class="divide-y divide-sand/70">
                @forelse ($product->reviews as $review)
                    <div class="py-4 space-y-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-stadium">{{ $review->user->full_name }}</span>
                                @if ($review->order_id)
                                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 font-mono text-[10px] font-bold text-emerald-700">Pembeli Terverifikasi</span>
                                @endif
                            </div>
                            <span class="font-mono font-bold text-amber-500" aria-label="{{ $review->rating }} dari 5 bintang">{{ str_repeat('★', $review->rating) }}<span class="text-sand">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                        </div>
                        @if ($review->comment)
                            <p class="text-sm text-slate-ink">{{ $review->comment }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-ink">Belum ada ulasan untuk produk ini.</p>
                @endforelse
            </div>
        </div>

        {{-- Related Products --}}
        @if ($relatedProducts->isNotEmpty())
            <div class="space-y-5">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Lengkapi Perlengkapan</span>
                        <h2 class="text-2xl font-black tracking-tight text-stadium">Produk Terkait</h2>
                    </div>
                    <a href="{{ route('home') }}#katalog" class="font-mono text-xs font-bold text-stadium hover:text-track">Lihat Semua &rarr;</a>
                </div>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedProducts as $idx => $related)
                        <x-product-card :product="$related" :order="$idx" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
