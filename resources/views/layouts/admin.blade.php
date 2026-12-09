<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — Podium Sport')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/brand/podium-sport-mark.png') }}">

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-canvas text-stadium antialiased selection:bg-track selection:text-white">
    <div class="flex min-h-screen">
        {{-- Collapsible Sidebar --}}
        @include('partials.admin-sidebar')

        {{-- Main Admin Area --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Top Admin Bar --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-sand bg-white/95 px-4 backdrop-blur-md sm:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="admin-sidebar-toggle"
                        aria-label="Toggle sidebar admin"
                        aria-expanded="true"
                        class="inline-flex items-center justify-center rounded-xl border border-sand bg-canvas p-2 text-stadium hover:border-stadium hover:bg-studio transition-colors cursor-pointer"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div>
                        <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-track">Podium Sport · Panel Admin</p>
                        <h1 class="text-base font-black tracking-tight text-stadium">@yield('page_title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="{{ route('home') }}" class="rounded-full border border-sand bg-canvas px-3.5 py-1.5 text-xs font-bold text-stadium hover:border-stadium transition-colors">
                        Lihat Toko &rarr;
                    </a>
                    <a href="{{ route('admin.profile.edit') }}" class="hidden sm:inline-flex items-center gap-2 rounded-full bg-stadium px-3.5 py-1.5 font-mono text-[11px] font-bold text-white hover:bg-stadium-light transition-colors">
                        <span class="h-1.5 w-1.5 rounded-full bg-track"></span>
                        <span>ADMIN</span>
                    </a>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 p-4 sm:p-8 space-y-6">
                <x-flash-alerts />

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Floating Toast Notifications --}}
    <div id="podium-toast-root" aria-live="polite" class="pointer-events-none fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-xs w-full"></div>
</body>
</html>
