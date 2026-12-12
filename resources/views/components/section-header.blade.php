@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'theme' => 'light',
])

@php
    $isDark = $theme === 'dark';
    $eyebrowColor = $isDark ? 'text-bg-primary/90' : 'text-brand-teal';
    $titleColor = $isDark ? 'text-white' : 'text-text-primary';
    $subtitleColor = $isDark ? 'text-bg-primary/85' : 'text-text-secondary';
@endphp

<div {{ $attributes->merge(['class' => 'max-w-[720px]']) }}>
    @if ($eyebrow)
        <p class="font-sans text-eyebrow font-semibold uppercase tracking-[0.08em] {{ $eyebrowColor }}">
            {{ $eyebrow }}
        </p>
    @endif

    <h2 class="mt-3 font-display text-[28px] font-semibold leading-[1.15] tracking-[-0.015em] lg:text-h2 {{ $titleColor }}">
        {{ $title }}
    </h2>

    @if ($subtitle)
        <p class="mt-4 text-body leading-[1.5] md:text-lead {{ $subtitleColor }}">
            {{ $subtitle }}
        </p>
    @endif
</div>
