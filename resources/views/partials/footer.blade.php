@php
    $footerBrands = ($navBrands ?? collect())->take(6);
@endphp

<footer id="footer-kontak" class="border-t border-sand bg-white text-stadium">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-8">
            {{-- Col 1 (4/12): Brand Info, Contact & Social Icons --}}
            <div class="lg:col-span-4 space-y-4">
                <a href="{{ route('home') }}" aria-label="Beranda Podium Sport" class="inline-block">
                    <x-brand-logo theme="light" size="sm" />
                </a>

                <p class="max-w-xs text-xs leading-relaxed text-slate-ink">
                    {{ __('Destinasi perlengkapan olahraga resmi untuk pelari, pemain sepak bola, atlet badminton, dan latihan gym dari brand terpercaya.') }}
                </p>

                <div class="space-y-1 font-mono text-[11px] text-slate-ink">
                    <p>Jl. Atletik Raya No. 24, Jakarta Selatan</p>
                    <p>halo@podiumsport.id &middot; +62 812-3456-7890</p>
                </div>

                {{-- Social Media Icons (Instagram, TikTok, WhatsApp, Twitter/X) --}}
                <div class="flex items-center gap-2.5 pt-1" aria-label="Media sosial Podium Sport">
                    <a
                        href="https://instagram.com"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram Podium Sport"
                        title="Instagram"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-sand bg-canvas text-stadium hover:border-track hover:bg-track hover:text-white transition-colors"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                        </svg>
                    </a>

                    <a
                        href="https://tiktok.com"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="TikTok Podium Sport"
                        title="TikTok"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-sand bg-canvas text-stadium hover:border-track hover:bg-track hover:text-white transition-colors"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.7a8.18 8.18 0 0 0 4.78 1.52V6.78a4.85 4.85 0 0 1-1.01-.09Z" />
                        </svg>
                    </a>

                    <a
                        href="https://wa.me/6281234567890"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp Podium Sport"
                        title="WhatsApp"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-sand bg-canvas text-stadium hover:border-track hover:bg-track hover:text-white transition-colors"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21" />
                            <path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" />
                        </svg>
                    </a>

                    <a
                        href="https://x.com"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Twitter Podium Sport"
                        title="Twitter / X"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-sand bg-canvas text-stadium hover:border-track hover:bg-track hover:text-white transition-colors"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Col 2 (4/12): Symmetrical 3-Column Navigation Links --}}
            <div class="lg:col-span-4 grid grid-cols-3 gap-6">
                {{-- Toko / Kategori --}}
                <div class="space-y-3">
                    <h3 class="border-b border-sand/70 pb-2 font-mono text-[11px] font-black uppercase tracking-widest text-stadium">
                        {{ __('Toko') }}
                    </h3>
                    <ul class="space-y-2.5 text-xs font-medium text-slate-ink">
                        @foreach ($footerCategories as $category)
                            <li>
                                <a href="{{ route('home', ['category' => $category->slug]) }}#katalog" data-category-trigger="{{ $category->slug }}" class="hover:text-track transition-colors">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Layanan --}}
                <div class="space-y-3">
                    <h3 class="border-b border-sand/70 pb-2 font-mono text-[11px] font-black uppercase tracking-widest text-stadium">
                        {{ __('Layanan') }}
                    </h3>
                    <ul class="space-y-2.5 text-xs font-medium text-slate-ink">
                        <li><a href="{{ route('home') }}#katalog" class="hover:text-track transition-colors">{{ __('Katalog Produk') }}</a></li>
                        <li><a href="{{ route('home') }}#promo" class="hover:text-track transition-colors">{{ __('Voucher Promo') }}</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}" class="hover:text-track transition-colors">{{ __('Lacak Pesanan') }}</a></li>
                            <li><a href="{{ route('profile.edit') }}" class="hover:text-track transition-colors">{{ __('Profil & Alamat') }}</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-track transition-colors">{{ __('Masuk Akun') }}</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-track transition-colors">{{ __('Daftar Anggota') }}</a></li>
                        @endauth
                    </ul>
                </div>

                {{-- Brand Resmi --}}
                <div class="space-y-3">
                    <h3 class="border-b border-sand/70 pb-2 font-mono text-[11px] font-black uppercase tracking-widest text-stadium">
                        {{ __('Brand') }}
                    </h3>
                    <ul class="space-y-2.5 text-xs font-medium text-slate-ink">
                        @if ($footerBrands->isNotEmpty())
                            @foreach ($footerBrands as $brand)
                                <li>
                                    <a href="{{ route('home', ['brand' => strtolower($brand->name)]) }}#katalog" data-brand-trigger="{{ strtolower($brand->name) }}" class="hover:text-track transition-colors">
                                        {{ $brand->name }}
                                    </a>
                                </li>
                            @endforeach
                        @else
                            <li><a href="{{ route('home', ['brand' => 'nike']) }}#katalog" data-brand-trigger="nike" class="hover:text-track transition-colors">Nike</a></li>
                            <li><a href="{{ route('home', ['brand' => 'adidas']) }}#katalog" data-brand-trigger="adidas" class="hover:text-track transition-colors">Adidas</a></li>
                            <li><a href="{{ route('home', ['brand' => 'yonex']) }}#katalog" data-brand-trigger="yonex" class="hover:text-track transition-colors">Yonex</a></li>
                            <li><a href="{{ route('home', ['brand' => 'specs']) }}#katalog" data-brand-trigger="specs" class="hover:text-track transition-colors">Specs</a></li>
                        @endif
                    </ul>
                </div>
            </div>

            {{-- Col 3 (4/12): Contained Newsletter & Guarantees Card --}}
            <div class="lg:col-span-4 rounded-2xl border border-sand bg-canvas/70 p-5 space-y-4">
                <h3 class="font-mono text-[11px] font-black uppercase tracking-widest text-stadium">
                    {{ __('Buletin & Jaminan') }}
                </h3>

                <form id="newsletter-form" class="flex gap-2">
                    <label for="newsletter-email" class="sr-only">Alamat email</label>
                    <input
                        id="newsletter-email"
                        type="email"
                        required
                        placeholder="{{ __('Email untuk promo terbaru...') }}"
                        class="w-full rounded-xl border border-sand bg-white px-3.5 py-2.5 text-xs text-stadium placeholder:text-slate-ink/60 focus:border-stadium focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="shrink-0 rounded-xl bg-stadium px-4 py-2.5 text-[11px] font-extrabold uppercase tracking-wider text-white hover:bg-track transition-colors cursor-pointer"
                    >
                        {{ __('Ikuti') }}
                    </button>
                </form>
                <p id="newsletter-feedback" class="hidden text-xs font-medium text-emerald-700"></p>

                <div class="grid grid-cols-1 gap-3 border-t border-sand pt-4 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-sand bg-white text-stadium">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-[11px] font-black uppercase tracking-wider text-stadium">{{ __('Pengiriman Cepat') }}</p>
                            <p class="text-[11px] text-slate-ink">JNE &middot; J&amp;T &middot; SiCepat</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-sand bg-white text-stadium">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-[11px] font-black uppercase tracking-wider text-stadium">{{ __('Pembayaran Aman') }}</p>
                            <p class="text-[11px] text-slate-ink">{{ __('100% Terverifikasi') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Centered Bottom Strip --}}
    <div class="bg-stadium text-white/75">
        <div class="mx-auto max-w-7xl px-4 py-5 text-center sm:px-6 lg:px-8">
            <p class="text-xs text-white/65">
                &copy; {{ date('Y') }} Podium Sport. {{ __('Seluruh hak cipta dilindungi.') }}
            </p>
        </div>
    </div>
</footer>
