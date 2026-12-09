@extends('layouts.admin')

@section('title', 'Produk & Varian — Admin Podium Sport')
@section('page_title', 'Manajemen Produk & Varian')

@section('content')
    {{-- Add Product Form --}}
    <details class="rounded-3xl border border-sand bg-white p-6 shadow-xs">
        <summary class="flex cursor-pointer items-center justify-between text-sm font-black uppercase tracking-wider text-stadium">
            <span>+ Tambah Produk &amp; Varian Awal</span>
            <span class="rounded-full border border-sand bg-canvas px-3 py-1 font-mono text-[10px] font-bold text-slate-ink">Produk Baru</span>
        </summary>
        <form action="{{ route('admin.products.store') }}" method="POST" class="mt-5 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-ink">Nama Produk</label>
                <input type="text" name="name" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm focus:border-stadium focus:bg-white focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-ink">Brand</label>
                <select name="brand_id" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-ink">Kategori</label>
                <select name="category_id" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-ink">Target Gender</label>
                <select name="gender_target" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
                    @foreach (\App\Enums\GenderTarget::cases() as $gender)
                        <option value="{{ $gender->value }}">{{ $gender->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-ink">Harga Dasar (Rp)</label>
                <input type="number" name="base_price" min="1000" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-ink">SKU Varian Awal</label>
                <input type="text" name="sku" required placeholder="PS-RUN-42" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm font-mono uppercase">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-ink">Ukuran</label>
                <input type="text" name="size" required placeholder="42 / XL / 4U-G5" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-ink">Warna</label>
                <input type="text" name="color" required placeholder="Hitam / Merah" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-ink">Material / Spesifikasi</label>
                <input type="text" name="material_or_spec" placeholder="Dry-Fit / Carbon" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-ink">Stok Awal</label>
                <input type="number" name="stock_quantity" min="0" value="10" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-ink">Berat (Gram)</label>
                <input type="number" name="weight_gram" min="50" value="500" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm">
            </div>
            <div>
                <label for="admin-product-image-select" class="block text-xs font-bold text-slate-ink">Foto Studio Produk</label>
                <div class="mt-1 flex items-center gap-2">
                    <img id="admin-product-image-preview" src="{{ $availableImages->first() ?? '/images/products/nike-pegasus-velocity-41.jpg' }}" alt="Preview" class="h-10 w-10 shrink-0 rounded-lg border border-sand bg-studio object-contain p-0.5">
                    <select id="admin-product-image-select" name="image_url" class="w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-xs font-mono">
                        @forelse ($availableImages as $imgPath)
                            <option value="{{ $imgPath }}">{{ basename($imgPath) }}</option>
                        @empty
                            <option value="/images/products/nike-pegasus-velocity-41.jpg">nike-pegasus-velocity-41.jpg</option>
                        @endforelse
                    </select>
                </div>
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <label class="block text-xs font-bold text-slate-ink">Deskripsi</label>
                <textarea name="description" rows="2" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3 py-2 text-sm"></textarea>
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <button type="submit" class="rounded-xl bg-track px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track-hover cursor-pointer">
                    Simpan Produk
                </button>
            </div>
        </form>
    </details>

    {{-- Live Filter Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-sand bg-white p-4 shadow-xs">
        <div class="flex flex-wrap items-center gap-2.5 flex-1">
            <input
                id="admin-product-search"
                type="search"
                placeholder="Cari nama produk, brand, kategori, atau SKU..."
                class="w-full sm:w-72 rounded-xl border border-sand bg-canvas px-3.5 py-2 text-xs font-medium text-stadium focus:border-stadium focus:bg-white focus:outline-none"
            >
            <select id="admin-product-status-filter" class="rounded-xl border border-sand bg-canvas px-3 py-2 text-xs font-bold text-stadium">
                <option value="all">Semua Status</option>
                <option value="active">Hanya Aktif</option>
                <option value="inactive">Non-Aktif</option>
            </select>
        </div>
        <span id="admin-product-count" class="font-mono text-xs font-bold text-slate-ink">{{ $products->count() }} produk ditampilkan</span>
    </div>

    {{-- Products List --}}
    <div class="space-y-4">
        @foreach ($products as $product)
            @php
                $searchHaystack = strtolower($product->name . ' ' . $product->brand->name . ' ' . $product->category->name . ' ' . $product->variants->pluck('sku')->implode(' '));
            @endphp
            <div
                data-admin-product-card
                data-search="{{ $searchHaystack }}"
                data-active="{{ $product->is_active ? '1' : '0' }}"
                class="rounded-3xl border border-sand bg-white p-5 space-y-4 shadow-xs"
            >
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="h-14 w-14 rounded-xl bg-studio p-1 object-contain">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-base font-extrabold text-stadium">{{ $product->name }}</h2>
                                <span class="rounded bg-stadium px-2 py-0.5 font-mono text-[10px] font-bold text-white">{{ $product->brand->name }}</span>
                                <span class="rounded bg-canvas border border-sand px-2 py-0.5 font-mono text-[10px] font-bold text-slate-ink">{{ $product->category->name }}</span>
                            </div>
                            <p class="font-mono text-xs text-slate-ink">Base Price: Rp {{ number_format((float) $product->base_price, 0, ',', '.') }} · {{ $product->variants->count() }} Varian</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.products.toggle', $product) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-full px-4 py-1.5 font-mono text-xs font-bold cursor-pointer {{ $product->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $product->is_active ? 'Aktif' : 'Non-Aktif' }}
                        </button>
                    </form>
                </div>

                {{-- Variants Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-sand font-mono uppercase text-slate-ink">
                                <th class="py-2 pr-3">SKU</th>
                                <th class="py-2 pr-3">Varian</th>
                                <th class="py-2 pr-3">Berat</th>
                                <th class="py-2 pr-3">Stok &amp; Harga Khusus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sand/60">
                            @foreach ($product->variants as $variant)
                                <tr>
                                    <td class="py-2.5 pr-3 font-mono font-bold text-stadium">{{ $variant->sku }}</td>
                                    <td class="py-2.5 pr-3">
                                        <div class="flex items-center gap-2">
                                            <img src="{{ $variant->imageUrl() }}" alt="{{ $variant->color }}" class="h-8 w-8 rounded-md bg-studio object-contain p-0.5 border border-sand">
                                            <span class="text-slate-ink">{{ $variant->summaryLabel() }}</span>
                                        </div>
                                    </td>
                                    <td class="py-2.5 pr-3 font-mono text-slate-ink">{{ $variant->weight_gram }}g</td>
                                    <td class="py-2.5 pr-3">
                                        <form action="{{ route('admin.variants.update', $variant) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="stock_quantity" min="0" value="{{ $variant->stock_quantity }}" class="w-16 rounded-lg border border-sand bg-canvas px-2 py-1 font-mono text-xs font-bold">
                                            <input type="number" name="price_override" min="1000" value="{{ $variant->price_override }}" placeholder="Harga khusus" class="w-28 rounded-lg border border-sand bg-canvas px-2 py-1 font-mono text-xs">
                                            <select name="image_url" class="max-w-36 rounded-lg border border-sand bg-canvas px-2 py-1 font-mono text-[11px]">
                                                <option value="">Ikuti gambar utama</option>
                                                @foreach ($availableImages as $imgPath)
                                                    <option value="{{ $imgPath }}" @selected($variant->image_url === $imgPath)>{{ basename($imgPath) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="rounded-lg bg-stadium px-3 py-1 font-bold text-white hover:bg-track cursor-pointer">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Add Variant Inline Drawer --}}
                <details class="rounded-2xl border border-sand bg-canvas p-3">
                    <summary class="cursor-pointer font-mono text-[11px] font-bold uppercase tracking-wider text-stadium">+ Tambah Varian Baru ke Produk Ini</summary>
                    <form action="{{ route('admin.products.variants.store', $product) }}" method="POST" class="mt-3 grid gap-2.5 sm:grid-cols-4 lg:grid-cols-8">
                        @csrf
                        <input type="text" name="sku" required placeholder="SKU" class="rounded-lg border border-sand bg-white px-2.5 py-1.5 font-mono text-xs uppercase">
                        <input type="text" name="size" required placeholder="Ukuran" class="rounded-lg border border-sand bg-white px-2.5 py-1.5 text-xs">
                        <input type="text" name="color" required placeholder="Warna" class="rounded-lg border border-sand bg-white px-2.5 py-1.5 text-xs">
                        <select name="image_url" class="rounded-lg border border-sand bg-white px-2 py-1.5 font-mono text-[11px]">
                            <option value="">Gambar Utama</option>
                            @foreach ($availableImages as $imgPath)
                                <option value="{{ $imgPath }}">{{ basename($imgPath) }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="material_or_spec" placeholder="Material" class="rounded-lg border border-sand bg-white px-2.5 py-1.5 text-xs">
                        <input type="number" name="price_override" min="1000" placeholder="Harga (opsional)" class="rounded-lg border border-sand bg-white px-2.5 py-1.5 font-mono text-xs">
                        <input type="number" name="stock_quantity" min="0" value="10" required placeholder="Stok" class="rounded-lg border border-sand bg-white px-2.5 py-1.5 font-mono text-xs">
                        <div class="flex gap-1.5">
                            <input type="number" name="weight_gram" min="50" value="500" required placeholder="Gram" class="w-16 rounded-lg border border-sand bg-white px-2 py-1.5 font-mono text-xs">
                            <button type="submit" class="flex-1 rounded-lg bg-track px-3 py-1.5 text-xs font-bold text-white hover:bg-track-hover cursor-pointer">
                                +
                            </button>
                        </div>
                    </form>
                </details>
            </div>
        @endforeach
    </div>
@endsection
