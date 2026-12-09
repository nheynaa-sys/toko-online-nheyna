@php
    $pendingBadge = $pendingOrdersBadgeCount ?? 0;
    $navItems = [
        [
            'label' => 'Dashboard',
            'route' => 'admin.dashboard',
            'active' => request()->routeIs('admin.dashboard'),
            'badge' => null,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />',
        ],
        [
            'label' => 'Produk & Varian',
            'route' => 'admin.products.index',
            'active' => request()->routeIs('admin.products.*'),
            'badge' => null,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />',
        ],
        [
            'label' => 'Kategori & Brand',
            'route' => 'admin.categories.index',
            'active' => request()->routeIs('admin.categories.*'),
            'badge' => null,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />',
        ],
        [
            'label' => 'Pesanan & Resi',
            'route' => 'admin.orders.index',
            'active' => request()->routeIs('admin.orders.*'),
            'badge' => $pendingBadge > 0 ? $pendingBadge : null,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />',
        ],
        [
            'label' => 'Voucher Promo',
            'route' => 'admin.vouchers.index',
            'active' => request()->routeIs('admin.vouchers.*'),
            'badge' => null,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />',
        ],
        [
            'label' => 'Pengguna & Ulasan',
            'route' => 'admin.users.index',
            'active' => request()->routeIs('admin.users.*'),
            'badge' => null,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />',
        ],
        [
            'label' => 'Profil Saya',
            'route' => 'admin.profile.edit',
            'active' => request()->routeIs('admin.profile.*'),
            'badge' => null,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />',
        ],
    ];
@endphp

{{-- Mobile Backdrop --}}
<div id="admin-sidebar-overlay" class="fixed inset-0 z-40 hidden bg-stadium/60 backdrop-blur-xs lg:hidden" aria-hidden="true"></div>

{{-- Sidebar --}}
<aside
    id="admin-sidebar"
    data-collapsed="false"
    aria-label="Sidebar Admin"
    class="fixed inset-y-0 left-0 z-50 flex w-68 -translate-x-full flex-col border-r border-white/10 bg-stadium text-white transition-all duration-300 lg:sticky lg:top-0 lg:h-screen lg:shrink-0 lg:translate-x-0"
>
    {{-- Brand Header + Built-in Sidebar Toggle --}}
    <div class="sidebar-header flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-4">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center overflow-hidden">
            <span class="sidebar-logo-full">
                <x-brand-logo theme="dark" size="sm" />
            </span>
            <img
                src="{{ asset('images/brand/podium-sport-mark-dark.png') }}"
                alt="Podium Sport"
                class="sidebar-logo-compact hidden h-7 w-7 object-contain"
            >
        </a>

        <div class="flex items-center gap-1">
            {{-- Desktop Sidebar Collapse/Expand Toggle --}}
            <button
                type="button"
                id="admin-sidebar-inner-toggle"
                data-sidebar-toggle
                aria-label="Kecilkan atau lebarkan sidebar"
                aria-expanded="true"
                title="Toggle Sidebar"
                class="hidden lg:inline-flex items-center justify-center rounded-lg border border-white/15 bg-white/5 p-1.5 text-white/80 hover:bg-track hover:border-track hover:text-white transition-colors cursor-pointer"
            >
                <svg class="sidebar-chevron-icon h-4 w-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </button>

            {{-- Mobile Sidebar Close --}}
            <button
                type="button"
                id="admin-sidebar-close"
                aria-label="Tutup sidebar"
                class="rounded-lg p-1.5 text-white/60 hover:bg-white/10 hover:text-white lg:hidden cursor-pointer"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 space-y-1.5 overflow-y-auto no-scrollbar px-3 py-5">
        <p class="sidebar-label px-3 pb-2 font-mono text-[10px] font-bold uppercase tracking-widest text-white/40">
            Menu Manajemen
        </p>

        @foreach ($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                title="{{ $item['label'] }}"
                class="sidebar-nav-link flex items-center justify-between gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold transition-colors {{ $item['active'] ? 'bg-track text-white shadow-xs' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
            >
                <span class="flex min-w-0 items-center gap-3">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        {!! $item['icon'] !!}
                    </svg>
                    <span class="sidebar-label truncate">{{ $item['label'] }}</span>
                </span>
                @if ($item['badge'])
                    <span class="sidebar-badge rounded-full px-2 py-0.5 font-mono text-[10px] font-black {{ $item['active'] ? 'bg-white text-track' : 'bg-track text-white' }}">
                        {{ $item['badge'] }}
                    </span>
                @endif
            </a>
        @endforeach
    </nav>

    {{-- Admin Profile & Logout Footer --}}
    <div class="shrink-0 border-t border-white/10 p-3 space-y-2.5">
        <a
            href="{{ route('admin.profile.edit') }}"
            title="Profil Saya"
            class="sidebar-profile-link flex items-center gap-3 rounded-2xl bg-white/5 p-2.5 hover:bg-white/10 transition-colors"
        >
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-track font-mono text-xs font-black text-white">
                {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
            </span>
            <div class="sidebar-label min-w-0">
                <p class="truncate text-xs font-extrabold text-white">{{ auth()->user()->full_name }}</p>
                <p class="truncate font-mono text-[10px] text-white/55">{{ auth()->user()->email }}</p>
            </div>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                title="Keluar"
                class="sidebar-logout-btn flex w-full items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white hover:bg-track hover:border-track transition-colors cursor-pointer"
            >
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                </svg>
                <span class="sidebar-label">Keluar</span>
            </button>
        </form>
    </div>
</aside>
