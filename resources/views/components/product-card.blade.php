@props(['product', 'order' => 0])

@php
    $rootCategorySlug = $product->category?->parent?->slug ?? $product->category?->slug ?? '';
    $defaultVariant = $product->variants->firstWhere('stock_quantity', '>', 0) ?? $product->variants->first();
    $displayPrice = $defaultVariant ? $defaultVariant->effectivePrice() : (float) $product->base_price;
    $displayStock = $defaultVariant ? $defaultVariant->stock_quantity : 0;
    $displayImage = $defaultVariant ? $defaultVariant->imageUrl() : $product->primaryImageUrl();
    $totalStock = (int) $product->variants->sum('stock_quantity');
    $reviewCount = $product->reviews->count();
    $avgRating = $reviewCount > 0 ? (float) $product->reviews->avg('rating') : 0.0;
    $colorVariants = $product->variants
        ->filter(fn ($v): bool => filled($v->color))
        ->unique(fn ($v): string => strtolower(trim((string) $v->color)))
        ->values();
    $hasMultipleColors = $colorVariants->count() > 1;

    $quickViewPayload = [
        'name' => $product->name,
        'brand' => $product->brand->name,
        'category' => $product->category->name,
        'gender' => $product->gender_target->label(),
        'description' => $product->description,
        'image' => $displayImage,
        'url' => route('products.show', $product),
        'rating' => round($avgRating, 1),
        'reviews_count' => $reviewCount,
        'variants' => $product->variants->map(fn ($v): array => [
            'id' => $v->id,
            'size' => $v->size,
            'color' => $v->color,
            'color_hex' => $v->colorHex(),
            'image' => $v->imageUrl(),
            'price' => $v->effectivePrice(),
            'stock' => $v->stock_quantity,
        ])->values()->all(),
    ];
@endphp

<article
    data-product-card
    data-category="{{ $rootCategorySlug }}"
    data-brand="{{ strtolower($product->brand->name) }}"
    data-gender="{{ $product->gender_target->value }}"
    data-name="{{ strtolower($product->name . ' ' . $product->brand->name . ' ' . ($product->category->name ?? '')) }}"
    data-price="{{ $displayPrice }}"
    data-rating="{{ $avgRating }}"
    data-total-stock="{{ $totalStock }}"
    data-order="{{ $order }}"
    class="group flex flex-col overflow-hidden rounded-2xl border border-sand bg-white p-3 transition-colors duration-200 hover:border-stadium"
>
    {{-- Studio Product Image --}}
    <div class="relative flex aspect-square items-center justify-center overflow-hidden rounded-xl bg-studio p-2">
        <a href="{{ route('products.show', $product) }}" class="flex h-full w-full items-center justify-center">
            <img
                src="{{ $displayImage }}"
                alt="{{ $product->name }}"
                data-card-image
                loading="lazy"
                class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-105"
            >
        </a>

        <span class="pointer-events-none absolute left-3 top-2.5 font-mono text-[10px] font-bold uppercase tracking-widest text-slate-ink">
            {{ $product->brand->name }}
        </span>

        <button
            type="button"
            data-quick-view-btn
            data-product='@json($quickViewPayload)'
            title="{{ __('Lihat Cepat') }}"
            aria-label="{{ __('Lihat Cepat') }} {{ $product->name }}"
            class="absolute right-2.5 top-2.5 flex h-8 w-8 items-center justify-center rounded-lg border border-sand bg-white/90 text-stadium opacity-90 transition-all hover:border-stadium hover:bg-stadium hover:text-white lg:opacity-0 lg:group-hover:opacity-100 cursor-pointer"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
        </button>

        @if ($totalStock <= 0)
            <span class="absolute bottom-2.5 left-2.5 rounded-md bg-track px-2 py-0.5 font-mono text-[10px] font-bold uppercase text-white">
                {{ __('Habis') }}
            </span>
        @endif
    </div>

    {{-- Clean, Airy Card Body --}}
    <div class="flex flex-1 flex-col pt-3.5 px-1">
        <div class="flex items-center justify-between gap-2 text-[11px]">
            <span class="truncate text-slate-ink">
                {{ $product->category->name }}
                @if ($defaultVariant)
                    &middot; <strong data-card-color class="font-semibold text-stadium">{{ $defaultVariant->color }}</strong>
                @endif
            </span>
            <span data-card-stock class="shrink-0 font-mono text-[10px] font-semibold {{ $displayStock > 0 ? 'text-emerald-700' : 'text-track' }}">
                {{ $displayStock > 0 ? __('Stok') . " {$displayStock}" : __('Habis') }}
            </span>
        </div>

        <a href="{{ route('products.show', $product) }}" class="mt-1 line-clamp-1 text-sm font-extrabold tracking-tight text-stadium group-hover:text-track transition-colors">
            {{ $product->name }}
        </a>

        {{-- Interactive Color Swatches synced with Product Image --}}
        @if ($colorVariants->isNotEmpty())
            <div class="mt-2 flex items-center gap-1.5" role="group" aria-label="{{ __('Varian warna') }} {{ $product->name }}">
                @foreach ($colorVariants as $cv)
                    @php
                        $isActiveColor = $defaultVariant && strtolower((string) $defaultVariant->color) === strtolower((string) $cv->color);
                    @endphp
                    <button
                        type="button"
                        data-card-color-swatch
                        data-variant-id="{{ $cv->id }}"
                        data-variant-price="{{ $cv->effectivePrice() }}"
                        data-variant-stock="{{ $cv->stock_quantity }}"
                        data-variant-color="{{ $cv->color }}"
                        data-variant-image="{{ $cv->imageUrl() }}"
                        title="{{ $cv->color }}"
                        aria-label="{{ __('Warna') }} {{ $cv->color }}"
                        aria-pressed="{{ $isActiveColor ? 'true' : 'false' }}"
                        class="h-4.5 w-4.5 rounded-full border border-black/15 transition-all cursor-pointer {{ $isActiveColor ? 'ring-2 ring-stadium ring-offset-1 scale-105' : 'opacity-80 hover:opacity-100 hover:scale-105' }}"
                        style="background-color: {{ $cv->colorHex() }}"
                    ></button>
                @endforeach
                <span class="ml-1 font-mono text-[10px] text-slate-ink">{{ $colorVariants->count() }} {{ __('warna') }}</span>
            </div>
        @endif

        {{-- Price & Product Rating Row --}}
        <div class="mt-2 flex items-center justify-between gap-2">
            <p data-card-price class="font-mono text-sm font-black text-stadium tabular-nums">
                Rp {{ number_format($displayPrice, 0, ',', '.') }}
            </p>
            <a href="{{ route('products.show', $product) }}#ulasan" class="inline-flex items-center gap-1 font-mono text-[11px] font-bold text-stadium hover:text-track transition-colors" title="{{ __('Lihat ulasan produk') }}">
                <span class="{{ $reviewCount > 0 ? 'text-amber-500' : 'text-sand' }}" aria-hidden="true">&#9733;</span>
                @if ($reviewCount > 0)
                    <span>{{ number_format($avgRating, 1) }}</span>
                    <span class="font-normal text-slate-ink">({{ $reviewCount }})</span>
                @else
                    <span class="font-normal text-slate-ink">0.0</span>
                @endif
            </a>
        </div>

        <div class="mt-auto pt-3 flex items-center justify-between gap-2">
            @if ($product->variants->isNotEmpty())
                <div class="flex flex-nowrap items-center gap-1 overflow-hidden" role="group" aria-label="Pilih ukuran {{ $product->name }}">
                    @foreach ($product->variants->take(3) as $variant)
                        @php
                            $isSelected = $defaultVariant && $defaultVariant->id === $variant->id;
                        @endphp
                        <button
                            type="button"
                            data-card-variant-btn
                            data-variant-id="{{ $variant->id }}"
                            data-variant-price="{{ $variant->effectivePrice() }}"
                            data-variant-stock="{{ $variant->stock_quantity }}"
                            data-variant-color="{{ $variant->color }}"
                            data-variant-image="{{ $variant->imageUrl() }}"
                            aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                            title="{{ $variant->size }} · {{ $variant->color }}"
                            class="shrink-0 rounded-md border px-2 py-1 font-mono text-[10px] font-bold transition-colors cursor-pointer {{ $isSelected ? 'border-stadium bg-stadium text-white' : 'border-sand bg-canvas text-stadium hover:border-stadium' }}"
                        >
                            {{ $hasMultipleColors ? "{$variant->size} · " . \Illuminate\Support\Str::before($variant->color, ' ') : $variant->size }}
                        </button>
                    @endforeach
                </div>
            @endif

            @if ($defaultVariant && $defaultVariant->stock_quantity > 0)
                @auth
                    <form action="{{ route('cart.store') }}" method="POST" class="shrink-0">
                        @csrf
                        <input type="hidden" name="product_variant_id" data-card-variant-input value="{{ $defaultVariant->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button
                            type="submit"
                            data-card-add-btn
                            class="inline-flex items-center rounded-lg bg-stadium px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-white hover:bg-track transition-colors cursor-pointer"
                        >
                            {{ __('+ Keranjang') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('products.show', $product) }}" class="shrink-0 inline-flex items-center rounded-lg bg-stadium px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-white hover:bg-track transition-colors">
                        {{ __('Detail') }}
                    </a>
                @endauth
            @endif
        </div>
    </div>
</article>
