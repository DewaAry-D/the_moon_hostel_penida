@props([
    'href' => null,
    'type' => 'button',
    'arrow' => true,
    'size' => 'default',
])

@php
    $paddingClasses = match ($size) {
        'sm' => 'px-4 py-2.5 text-ui',
        default => 'px-6 py-3.5 text-ui',
    };

    $baseClasses = "group inline-flex min-h-[44px] min-w-[44px] cursor-pointer items-center justify-center gap-2 rounded-[8px] bg-accent-earth font-sans font-semibold leading-[1.4] tracking-[0.01em] text-white transition-all duration-250 ease-out hover:-translate-y-[1px] hover:bg-accent-earth-dark hover:shadow-md active:translate-y-0 active:scale-[0.98] active:duration-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth focus-visible:ring-offset-2 focus-visible:ring-offset-bg-primary {$paddingClasses}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $baseClasses]) }}>
        <span>{{ $slot }}</span>
        @if ($arrow)
            <svg
                aria-hidden="true"
                viewBox="0 0 16 16"
                fill="none"
                stroke="currentColor"
                stroke-width="1.75"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="size-4 shrink-0 transition-transform duration-250 ease-out group-hover:translate-x-1"
            >
                <path d="M3 8h10" />
                <path d="M9 4l4 4-4 4" />
            </svg>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $baseClasses]) }}>
        <span>{{ $slot }}</span>
        @if ($arrow)
            <svg
                aria-hidden="true"
                viewBox="0 0 16 16"
                fill="none"
                stroke="currentColor"
                stroke-width="1.75"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="size-4 shrink-0 transition-transform duration-250 ease-out group-hover:translate-x-1"
            >
                <path d="M3 8h10" />
                <path d="M9 4l4 4-4 4" />
            </svg>
        @endif
    </button>
@endif
