@php
    $cartCount = $cartItems->sum('quantity');
    $brandsList = $navBrands ?? ($brands ?? collect());
    $currentLocale = app()->getLocale();
@endphp

<header class="sticky top-0 z-40 w-full bg-white shadow-xs">
    {{-- Tier 1: Top Dark Utility & Trust Strip --}}
    <div class="bg-stadium text-white/85">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-1.5 text-[11px] font-medium sm:px-6 lg:px-8">
            {{-- Left Value Propositions --}}
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                <span class="inline-flex items-center gap-1.5 text-white">
                    <svg class="h-3.5 w-3.5 text-white/80" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                    </svg>
                    <span>{{ __('Diskon 10% Kode SPORT10') }}</span>
                </span>

                <span class="hidden text-white/25 sm:inline" aria-hidden="true">|</span>

                <span class="hidden items-center gap-1.5 sm:inline-flex text-white/80">
                    <svg class="h-3.5 w-3.5 text-white/75" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>{{ __('Garansi Tukar Ukuran 7 Hari') }}</span>
                </span>

                <span class="hidden text-white/25 md:inline" aria-hidden="true">|</span>

                <span class="hidden items-center gap-1.5 md:inline-flex text-white/80">
                    <svg class="h-3.5 w-3.5 text-white/75" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                    <span>{{ __('100% Produk Resmi & Original') }}</span>
                </span>
            </div>

            {{-- Right Utility Links & Language Translate Switcher --}}
            <div class="flex items-center gap-x-3 whitespace-nowrap">
                <a
                    href="{{ auth()->check() ? route('orders.index') : route('login') }}"
                    class="hidden sm:inline-flex items-center gap-1.5 text-white/80 hover:text-white transition-colors"
                >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <span>{{ __('Lacak Pesanan') }}</span>
                </a>

                <span class="hidden text-white/25 sm:inline" aria-hidden="true">|</span>

                <a
                    href="{{ route('home') }}#footer-kontak"
                    class="hidden md:inline-flex items-center gap-1.5 text-white/80 hover:text-white transition-colors"
                >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                    </svg>
                    <span>{{ __('Bantuan') }}</span>
                </a>

                <span class="hidden text-white/25 md:inline" aria-hidden="true">|</span>

                <div class="inline-flex items-center gap-1.5" role="group" aria-label="{{ __('Bahasa') }}">
                    <svg class="h-3.5 w-3.5 text-white/75" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m10.5 21 5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 0 1 6-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 0 1-3.827-5.802" />
                    </svg>
                    <a
                        href="{{ route('locale.switch', 'id') }}"
                        data-locale-toggle="id"
                        class="rounded px-1.5 py-0.5 font-mono text-[10px] font-bold transition-colors {{ $currentLocale === 'id' ? 'bg-track text-white' : 'text-white/70 hover:text-white' }}"
                    >
                        ID
                    </a>
                    <span class="text-white/25">/</span>
                    <a
                        href="{{ route('locale.switch', 'en') }}"
                        data-locale-toggle="en"
                        class="rounded px-1.5 py-0.5 font-mono text-[10px] font-bold transition-colors {{ $currentLocale === 'en' ? 'bg-track text-white' : 'text-white/70 hover:text-white' }}"
                    >
                        EN
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tier 2: Main Brand, Prominent Search Bar & Icon Actions --}}
    <nav aria-label="{{ __('Navigasi utama') }}" class="border-b border-sand bg-white text-stadium">
        <div class="mx-auto flex h-18 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            {{-- Left: Mobile Menu Button + Brand Lockup --}}
            <div class="flex items-center gap-3 shrink-0">
                <button
                    type="button"
                    id="mobile-menu-toggle"
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                    aria-label="{{ __('Buka menu navigasi') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-sand bg-canvas p-2 text-stadium hover:bg-studio lg:hidden cursor-pointer"
                >
                    <svg id="menu-icon-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg id="menu-icon-close" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>

                <a href="{{ route('home') }}" aria-label="Beranda Podium Sport" class="shrink-0">
                    <x-brand-logo theme="light" variant="horizontal" />
                </a>
            </div>

            {{-- Center: Wide Pill Search Bar with Dark Button Cap --}}
            <form
                action="{{ route('home') }}#katalog"
                method="GET"
                id="navbar-search-form"
                class="hidden md:flex flex-1 max-w-2xl items-center rounded-full border border-sand bg-canvas/90 overflow-hidden focus-within:border-stadium focus-within:bg-white transition-all"
            >
                <label for="navbar-search" class="sr-only">{{ __('Cari perlengkapan olahraga') }}</label>
                <input
                    id="navbar-search"
                    name="q"
                    type="search"
                    value="{{ request('q') }}"
                    placeholder="{{ __('Cari sepatu lari, raket, jersey, atau brand...') }}"
                    class="w-full bg-transparent py-2.5 pl-5 pr-3 text-xs sm:text-sm font-medium text-stadium placeholder:text-slate-ink/60 focus:outline-none"
                >
                <button
                    type="button"
                    id="navbar-search-clear"
                    aria-label="{{ __('Hapus pencarian') }}"
                    class="hidden px-2.5 text-base leading-none text-slate-ink hover:text-track cursor-pointer"
                >
                    &times;
                </button>
                <button
                    type="submit"
                    aria-label="{{ __('Cari perlengkapan olahraga') }}"
                    class="flex h-10 w-13 shrink-0 items-center justify-center rounded-r-full bg-stadium text-white hover:bg-track transition-colors cursor-pointer"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </button>
            </form>

            {{-- Right: Clean Icon-Labeled Actions (Account, Promo, Cart) --}}
            <div class="flex items-center gap-4 sm:gap-6 shrink-0">
                {{-- Account Action --}}
                @auth
                    <div class="relative group hidden sm:block">
                        <a
                            href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('profile.edit') }}"
                            aria-label="Akun {{ auth()->user()->full_name }}"
                            class="inline-flex items-center gap-2 py-1 text-xs font-bold text-stadium hover:text-track transition-colors"
                        >
                            <svg class="h-5 w-5 text-stadium" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <span class="max-w-24 truncate">{{ auth()->user()->full_name }}</span>
                        </a>

                        <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute right-0 top-full mt-1 w-48 rounded-xl border border-sand bg-white p-1.5 text-stadium shadow-xl z-50">
                            <div class="border-b border-sand px-3 py-2">
                                <p class="truncate text-xs font-extrabold text-stadium">{{ auth()->user()->full_name }}</p>
                                <p class="truncate font-mono text-[10px] text-slate-ink">{{ auth()->user()->email }}</p>
                            </div>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="mt-1 block rounded-lg px-3 py-2 text-xs font-bold text-track hover:bg-canvas">{{ __('Dashboard Admin') }}</a>
                                <a href="{{ route('admin.profile.edit') }}" class="block rounded-lg px-3 py-2 text-xs font-bold text-stadium hover:bg-canvas">{{ __('Profil Admin') }}</a>
                            @else
                                <a href="{{ route('profile.edit') }}" class="mt-1 block rounded-lg px-3 py-2 text-xs font-bold text-stadium hover:bg-canvas">{{ __('Profil & Alamat') }}</a>
                                <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 text-xs font-bold text-stadium hover:bg-canvas">{{ __('Pesanan Saya') }}</a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST" class="mt-1 border-t border-sand pt-1">
                                @csrf
                                <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-xs font-bold text-track hover:bg-rose-50 cursor-pointer">
                                    {{ __('Keluar') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ route('login') }}"
                        aria-label="{{ __('Masuk Akun') }}"
                        class="hidden sm:inline-flex items-center gap-2 py-1 text-xs font-bold text-stadium hover:text-track transition-colors"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <span>{{ __('Akun') }}</span>
                    </a>
                @endauth

                {{-- Promo Action --}}
                <a
                    href="{{ route('home') }}#promo"
                    class="hidden sm:inline-flex items-center gap-2 py-1 text-xs font-bold text-stadium hover:text-track transition-colors"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                    </svg>
                    <span>{{ __('Promo') }}</span>
                </a>

                {{-- Cart Action with Top-Right Red Pill Badge --}}
                <button
                    type="button"
                    id="cart-drawer-toggle"
                    aria-label="{{ __('Buka keranjang belanja') }}"
                    class="inline-flex items-center gap-2 py-1 text-xs font-bold text-stadium hover:text-track transition-colors cursor-pointer"
                >
                    <span class="relative inline-flex">
                        <svg class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <span
                            id="cart-count-badge"
                            class="absolute -right-2 -top-2 inline-flex h-4.5 min-w-4.5 items-center justify-center rounded-full bg-track px-1 font-mono text-[10px] font-black text-white tabular-nums"
                        >
                            {{ $cartCount }}
                        </span>
                    </span>
                    <span class="hidden sm:inline">{{ __('Keranjang') }}</span>
                </button>
            </div>
        </div>

        {{-- Tier 3: Clean Horizontal Category & Store Strip --}}
        <div class="hidden lg:block border-t border-sand/60 bg-white">
            <div class="mx-auto flex max-w-7xl items-center gap-7 px-4 py-2.5 text-xs font-semibold text-stadium/85 sm:px-6 lg:px-8">
                <a
                    href="{{ route('home') }}"
                    class="whitespace-nowrap transition-colors {{ request()->routeIs('home') ? 'font-bold text-track' : 'hover:text-track' }}"
                >
                    {{ __('Beranda') }}
                </a>

                <a
                    href="{{ route('home') }}#katalog"
                    data-category-trigger="all"
                    class="whitespace-nowrap hover:text-track transition-colors"
                >
                    {{ __('Semua Produk') }}
                </a>

                @foreach ($navCategories as $category)
                    @if ($category->children->isNotEmpty())
                        <div class="relative group">
                            <a
                                href="{{ route('home', ['category' => $category->slug]) }}#katalog"
                                data-category-trigger="{{ $category->slug }}"
                                class="inline-flex items-center gap-1 whitespace-nowrap hover:text-track transition-colors"
                            >
                                <span>{{ $category->name }}</span>
                                <svg class="h-3 w-3 opacity-60 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </a>

                            <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-0 top-full mt-2 w-48 rounded-xl border border-sand bg-white p-1.5 text-stadium shadow-xl z-50">
                                @foreach ($category->children as $child)
                                    <a
                                        href="{{ route('home', ['category' => $category->slug]) }}#katalog"
                                        data-category-trigger="{{ $category->slug }}"
                                        class="block rounded-lg px-3 py-2 text-xs font-bold text-stadium hover:bg-canvas hover:text-track transition-colors"
                                    >
                                        {{ $child->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a
                            href="{{ route('home', ['category' => $category->slug]) }}#katalog"
                            data-category-trigger="{{ $category->slug }}"
                            class="whitespace-nowrap hover:text-track transition-colors"
                        >
                            {{ $category->name }}
                        </a>
                    @endif
                @endforeach

                <a href="{{ route('home') }}#terlaris" class="whitespace-nowrap hover:text-track transition-colors">
                    {{ __('Terlaris') }}
                </a>

                {{-- Brands Dropdown --}}
                <div class="relative group">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 whitespace-nowrap hover:text-track transition-colors cursor-pointer"
                        aria-haspopup="true"
                    >
                        <span>{{ __('Brand') }}</span>
                        <svg class="h-3 w-3 opacity-60 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-0 top-full mt-2 w-44 rounded-xl border border-sand bg-white p-1.5 text-stadium shadow-xl z-50">
                        @foreach ($brandsList as $brand)
                            <a
                                href="{{ route('home', ['brand' => strtolower($brand->name)]) }}#katalog"
                                data-brand-trigger="{{ strtolower($brand->name) }}"
                                class="block rounded-lg px-3 py-2 text-xs font-extrabold uppercase tracking-wider text-stadium hover:bg-canvas hover:text-track transition-colors"
                            >
                                {{ $brand->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('home') }}#promo" class="whitespace-nowrap font-bold text-track hover:text-stadium transition-colors">
                    {{ __('Promo') }}
                </a>

                @auth
                    <div class="ml-auto flex items-center gap-4">
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="rounded-md bg-track/10 px-2.5 py-1 text-[11px] font-black uppercase tracking-wider text-track hover:bg-track hover:text-white transition-colors">
                                {{ __('Admin') }}
                            </a>
                        @else
                            <a
                                href="{{ route('orders.index') }}"
                                class="whitespace-nowrap transition-colors {{ request()->routeIs('orders.*') ? 'font-bold text-track' : 'hover:text-track' }}"
                            >
                                {{ __('Pesanan') }}
                            </a>
                        @endif
                    </div>
                @endauth
            </div>
        </div>

        {{-- Mobile Menu Drawer --}}
        <div id="mobile-menu" class="hidden border-t border-sand bg-white lg:hidden">
            <div class="space-y-4 px-4 py-4 sm:px-6">
                <form action="{{ route('home') }}#katalog" method="GET" class="relative" id="mobile-search-form">
                    <label for="mobile-search" class="sr-only">{{ __('Cari perlengkapan olahraga') }}</label>
                    <input
                        id="mobile-search"
                        name="q"
                        type="search"
                        value="{{ request('q') }}"
                        placeholder="{{ __('Cari Nike, Yonex, sepatu...') }}"
                        class="w-full rounded-full border border-sand bg-canvas py-2.5 pl-4 pr-11 text-sm text-stadium placeholder:text-slate-ink/60 focus:border-stadium focus:bg-white focus:outline-none"
                    >
                    <button
                        type="submit"
                        aria-label="{{ __('Cari perlengkapan olahraga') }}"
                        class="absolute right-1.5 top-1/2 -translate-y-1/2 flex h-8 w-8 items-center justify-center rounded-full bg-stadium text-white"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </button>
                </form>

                {{-- Mobile Language Switcher --}}
                <div class="flex items-center justify-between rounded-xl border border-sand bg-canvas px-3 py-2">
                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-slate-ink">{{ __('Bahasa') }}</span>
                    <div class="inline-flex items-center gap-1 rounded-lg bg-white p-0.5 border border-sand font-mono text-xs font-bold">
                        <a href="{{ route('locale.switch', 'id') }}" class="rounded-md px-2.5 py-1 {{ $currentLocale === 'id' ? 'bg-stadium text-white' : 'text-slate-ink' }}">Indonesia</a>
                        <a href="{{ route('locale.switch', 'en') }}" class="rounded-md px-2.5 py-1 {{ $currentLocale === 'en' ? 'bg-stadium text-white' : 'text-slate-ink' }}">English</a>
                    </div>
                </div>

                <div class="grid gap-1 text-sm font-bold text-stadium">
                    <a href="{{ route('home') }}" class="rounded-xl px-3 py-2 hover:bg-canvas">{{ __('Beranda') }}</a>
                    <a href="{{ route('home') }}#katalog" data-category-trigger="all" class="rounded-xl px-3 py-2 text-slate-ink hover:bg-canvas">{{ __('Semua Produk') }}</a>
                    @foreach ($navCategories as $category)
                        <a href="{{ route('home', ['category' => $category->slug]) }}#katalog" data-category-trigger="{{ $category->slug }}" class="rounded-xl px-3 py-2 text-slate-ink hover:bg-canvas">
                            {{ $category->name }}
                        </a>
                    @endforeach
                    <a href="{{ route('home') }}#terlaris" class="rounded-xl px-3 py-2 text-slate-ink hover:bg-canvas">{{ __('Produk Terlaris') }}</a>
                    <a href="{{ route('home') }}#promo" class="rounded-xl px-3 py-2 text-track hover:bg-canvas">{{ __('Voucher Promo') }}</a>
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="rounded-xl bg-track/10 px-3 py-2 text-track">{{ __('Dashboard Admin') }}</a>
                        @else
                            <a href="{{ route('profile.edit') }}" class="rounded-xl px-3 py-2 text-slate-ink hover:bg-canvas">{{ __('Profil Saya') }}</a>
                        @endif
                        <a href="{{ route('orders.index') }}" class="rounded-xl px-3 py-2 text-slate-ink hover:bg-canvas">{{ __('Pesanan Saya') }}</a>
                        <form action="{{ route('logout') }}" method="POST" class="pt-1">
                            @csrf
                            <button type="submit" class="w-full rounded-xl bg-stadium px-3 py-2 text-left text-sm font-bold text-white cursor-pointer">{{ __('Keluar') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl bg-stadium px-3 py-2 text-sm font-bold text-white">{{ __('Masuk / Daftar') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
