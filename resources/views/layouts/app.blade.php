<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', __('Podium Sport — Toko perlengkapan olahraga original Nike, Adidas, Yonex, dan Specs untuk lari, sepak bola, badminton, dan gym.'))">

    <title>@yield('title', __('Podium Sport — Perlengkapan Olahraga Original'))</title>

    <link rel="icon" type="image/png" href="{{ asset('images/brand/podium-sport-mark.png') }}">

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-canvas text-stadium antialiased selection:bg-track selection:text-white">
    @include('partials.navbar', ['navCategories' => $navCategories, 'cartItems' => $cartItems])

    <main class="flex-1">
        @if (session('status') || $errors->any())
            <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6 lg:px-8 space-y-3">
                <x-flash-alerts />
            </div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer', ['footerCategories' => $navCategories])

    @include('partials.cart-drawer', ['cartItems' => $cartItems])

    {{-- Floating Toast Notifications --}}
    <div id="podium-toast-root" aria-live="polite" class="pointer-events-none fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-xs w-full"></div>

    @stack('scripts')
</body>
</html>
