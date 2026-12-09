@props(['theme' => 'light', 'size' => 'md', 'variant' => 'stacked'])

@php
    $isDark = $theme === 'dark';
    $src = $isDark
        ? asset('images/brand/podium-sport-logo-dark.png')
        : asset('images/brand/podium-sport-logo.png');
    $markSrc = $isDark
        ? asset('images/brand/podium-sport-mark-dark.png')
        : asset('images/brand/podium-sport-mark.png');
    $heightClass = match ($size) {
        'lg' => 'h-16 w-auto',
        'sm' => 'h-9 w-auto',
        default => 'h-11 w-auto',
    };
@endphp

@if ($variant === 'horizontal')
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
        <img
            src="{{ $markSrc }}"
            alt="Podium Sport"
            class="h-8 w-8 shrink-0 object-contain transition-transform duration-200 hover:scale-[1.05]"
        >
        <span class="flex flex-col leading-none">
            <span class="text-sm font-black uppercase tracking-wider {{ $isDark ? 'text-white' : 'text-stadium' }}">
                PODIUM<span class="{{ $isDark ? 'text-[#F03E45]' : 'text-track' }}">SPORT</span>
            </span>
            <span class="mt-0.5 font-mono text-[8px] font-bold uppercase tracking-[0.22em] {{ $isDark ? 'text-white/60' : 'text-slate-ink' }}">
                Official Store
            </span>
        </span>
    </span>
@else
    <img
        src="{{ $src }}"
        alt="Podium Sport"
        {{ $attributes->merge(['class' => "{$heightClass} object-contain select-none transition-transform duration-200 hover:scale-[1.03]"]) }}
    >
@endif
