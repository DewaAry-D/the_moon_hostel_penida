@props([
    'theme' => 'light',
    'compact' => false,
    'href' => '#home',
])

@php
    $isDark = $theme === 'dark';
    $textColor = $isDark ? 'text-bg-primary' : 'text-text-primary';
    $sizeClasses = $compact
        ? 'text-[15px] md:text-[20px]'
        : 'text-[18px] md:text-[20px]';
    $brandName = $compact
        ? config('hostel.name', 'The Moon Hostel')
        : config('hostel.name', 'The Moon Hostel').' Penida';
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => "inline-flex min-h-[44px] items-center gap-2.5 md:gap-3 rounded-[8px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth focus-visible:ring-offset-2 {$textColor}"]) }}
>
    <img
        src="{{ asset('images/logo-mark.webp') }}"
        alt="{{ config('hostel.name', 'The Moon Hostel') }} logo"
        width="40"
        height="40"
        class="{{ $compact ? 'size-8 md:size-10' : 'size-10' }} shrink-0 rounded-[8px] object-contain"
    >
    <span class="font-display font-semibold leading-[1.35] whitespace-nowrap {{ $sizeClasses }}">
        {{ $brandName }}
    </span>
</a>
