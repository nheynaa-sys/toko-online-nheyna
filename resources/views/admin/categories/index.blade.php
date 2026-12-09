@extends('layouts.admin')

@section('title', 'Kategori & Brand — Admin Podium Sport')
@section('page_title', 'Kategori & Brand Olahraga')

@section('content')
    <div class="grid items-start gap-6 lg:grid-cols-12">
        {{-- Categories Card --}}
        <div class="lg:col-span-7 rounded-3xl border border-sand bg-white p-6 space-y-6 shadow-xs">
            <div class="flex items-center justify-between border-b border-sand pb-4">
                <div>
                    <h2 class="text-base font-black uppercase tracking-wider text-stadium">Kategori Produk</h2>
                    <p class="text-xs text-slate-ink">Kelola kategori utama dan sub-kategori perlengkapan olahraga.</p>
                </div>
                <span class="rounded-full bg-canvas border border-sand px-3 py-1 font-mono text-xs font-bold text-stadium">
                    {{ $categories->count() }} Total
                </span>
            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="rounded-2xl border border-sand bg-canvas p-4 space-y-3">
                @csrf
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="cat-name" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Nama Kategori</label>
                        <input id="cat-name" type="text" name="name" required placeholder="Contoh: Sepatu Futsal" class="mt-1 w-full rounded-xl border border-sand bg-white px-3.5 py-2.5 text-sm focus:border-stadium focus:outline-none">
                    </div>
                    <div>
                        <label for="cat-parent" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Induk Kategori</label>
                        <select id="cat-parent" name="parent_id" class="mt-1 w-full rounded-xl border border-sand bg-white px-3.5 py-2.5 text-sm font-medium text-stadium focus:border-stadium focus:outline-none">
                            <option value="">Kategori Utama (Root)</option>
                            @foreach ($categories->whereNull('parent_id') as $parent)
                                <option value="{{ $parent->id }}">Sub dari: {{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="rounded-xl bg-track px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track-hover transition-colors cursor-pointer">
                        + Tambah Kategori
                    </button>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-sand font-mono text-[10px] uppercase tracking-wider text-slate-ink">
                            <th class="py-2.5 pr-3">Nama Kategori</th>
                            <th class="py-2.5 pr-3">Slug</th>
                            <th class="py-2.5 text-right">Produk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand/60">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-canvas/60">
                                <td class="py-3 pr-3 font-bold text-stadium">
                                    {{ $category->name }}
                                    @if ($category->parent)
                                        <span class="ml-1.5 rounded bg-canvas border border-sand px-2 py-0.5 font-mono text-[10px] font-semibold text-slate-ink">
                                            Sub: {{ $category->parent->name }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 pr-3 font-mono text-xs text-slate-ink">/{{ $category->slug }}</td>
                                <td class="py-3 text-right font-mono text-xs font-bold text-stadium">{{ $category->products_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Brands Card (Full CRUD) --}}
        <div class="lg:col-span-5 rounded-3xl border border-sand bg-white p-6 space-y-5 shadow-xs">
            <div class="flex items-center justify-between border-b border-sand pb-4">
                <div>
                    <h2 class="text-base font-black uppercase tracking-wider text-stadium">Brand Resmi</h2>
                    <p class="text-xs text-slate-ink">Tambah, cari, ubah, atau hapus merek di katalog.</p>
                </div>
                <span class="rounded-full bg-canvas border border-sand px-3 py-1 font-mono text-xs font-bold text-stadium">
                    {{ $brands->count() }} Brand
                </span>
            </div>

            {{-- Create Brand --}}
            <form action="{{ route('admin.brands.store') }}" method="POST" class="rounded-2xl border border-sand bg-canvas p-4 space-y-3">
                @csrf
                <div>
                    <label for="brand-name" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Nama Brand Baru</label>
                    <input id="brand-name" type="text" name="name" required placeholder="Contoh: Asics, Puma, Mizuno" class="mt-1 w-full rounded-xl border border-sand bg-white px-3.5 py-2.5 text-sm focus:border-stadium focus:outline-none">
                </div>
                <div>
                    <label for="brand-logo-url" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">URL / Path Logo (Opsional)</label>
                    <input id="brand-logo-url" type="text" name="logo_url" placeholder="/images/brands/asics.png" class="mt-1 w-full rounded-xl border border-sand bg-white px-3.5 py-2 text-xs font-mono focus:border-stadium focus:outline-none">
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="rounded-xl bg-stadium px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track transition-colors cursor-pointer">
                        + Tambah Brand
                    </button>
                </div>
            </form>

            {{-- Live Search Filter --}}
            <div>
                <label for="admin-brand-search" class="sr-only">Cari Brand</label>
                <input
                    id="admin-brand-search"
                    type="search"
                    placeholder="Cari nama brand..."
                    class="w-full rounded-xl border border-sand bg-canvas px-3.5 py-2 text-xs font-medium text-stadium focus:border-stadium focus:bg-white focus:outline-none"
                >
            </div>

            {{-- Brand List --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-sand font-mono text-[10px] uppercase tracking-wider text-slate-ink">
                            <th class="py-2.5 pr-3">Nama Brand</th>
                            <th class="py-2.5 pr-3">Produk</th>
                            <th class="py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand/60">
                        @forelse ($brands as $brand)
                            <tr data-admin-brand-row data-brand-name="{{ strtolower($brand->name) }}" class="hover:bg-canvas/60">
                                <td class="py-3 pr-3">
                                    <p class="font-bold text-stadium">{{ $brand->name }}</p>
                                    @if ($brand->logo_url)
                                        <p class="truncate max-w-36 font-mono text-[10px] text-slate-ink">{{ $brand->logo_url }}</p>
                                    @endif
                                </td>
                                <td class="py-3 pr-3 font-mono text-xs font-bold text-slate-ink whitespace-nowrap">
                                    {{ $brand->products_count }} produk
                                </td>
                                <td class="py-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            data-edit-brand
                                            data-action="{{ route('admin.brands.update', $brand) }}"
                                            data-name="{{ $brand->name }}"
                                            data-logo-url="{{ $brand->logo_url ?? '' }}"
                                            class="rounded-lg border border-sand bg-white px-2.5 py-1 text-xs font-bold text-stadium hover:border-stadium cursor-pointer"
                                        >
                                            Edit
                                        </button>

                                        @if ($brand->products_count === 0)
                                            <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" onsubmit="return confirm('Hapus brand {{ $brand->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span
                                                title="Brand masih memiliki {{ $brand->products_count }} produk di katalog"
                                                class="rounded-lg bg-canvas border border-sand px-2 py-1 font-mono text-[10px] font-semibold text-slate-ink"
                                            >
                                                Terpakai
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-xs text-slate-ink">Belum ada brand terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Edit Brand Modal --}}
    <div id="edit-brand-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-stadium/60 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-3xl border border-sand bg-white p-6 shadow-2xl space-y-5">
            <div class="flex items-center justify-between border-b border-sand pb-3">
                <div>
                    <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Edit Brand</p>
                    <h3 class="text-lg font-black text-stadium">Perbarui Data Brand</h3>
                </div>
                <button type="button" id="edit-brand-modal-close" class="rounded-lg border border-sand p-1.5 text-slate-ink hover:text-stadium cursor-pointer" aria-label="Tutup modal edit brand">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-brand-form" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="edit-brand-name" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">Nama Brand</label>
                    <input id="edit-brand-name" type="text" name="name" required class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3.5 py-2.5 text-sm focus:border-stadium focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label for="edit-brand-logo-url" class="block font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">URL / Path Logo (Opsional)</label>
                    <input id="edit-brand-logo-url" type="text" name="logo_url" placeholder="/images/brands/brand.png" class="mt-1 w-full rounded-xl border border-sand bg-canvas px-3.5 py-2.5 text-xs font-mono focus:border-stadium focus:bg-white focus:outline-none">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" id="edit-brand-cancel" class="rounded-xl border border-sand px-4 py-2.5 text-xs font-bold text-slate-ink hover:text-stadium cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-track px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white hover:bg-track-hover cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
