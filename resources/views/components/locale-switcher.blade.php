@props([
    'switchRoute' => 'home',
    'variant' => 'light',
])

@php
    $activeLocale = app()->getLocale();
    $isDark = $variant === 'dark';

    $focusClass = $isDark
        ? 'focus-visible:ring-white'
        : 'focus-visible:ring-accent-earth';

    $activeClass = $isDark
        ? 'font-semibold text-white underline underline-offset-4'
        : 'font-semibold text-text-primary underline underline-offset-4';

    $inactiveClass = $isDark
        ? 'font-normal text-bg-primary/80 hover:text-white'
        : 'font-normal text-text-secondary hover:text-text-primary';

    $dividerClass = $isDark
        ? 'text-bg-primary/70'
        : 'text-border-neutral';
@endphp

<nav
    aria-label="{{ __('footer.language_label') }}"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 text-ui tracking-[0.01em]']) }}
>
    @foreach (['id' => 'ID', 'en' => 'EN'] as $code => $label)
        @if (! $loop->first)
            <span aria-hidden="true" class="{{ $dividerClass }}">|</span>
        @endif

        <a
            href="{{ route($switchRoute, ['locale' => $code]) }}"
            hreflang="{{ $code }}"
            data-locale-switch="{{ $code }}"
            @if ($activeLocale === $code) aria-current="true" @endif
            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-[6px] px-2 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 {{ $focusClass }} {{ $activeLocale === $code ? $activeClass : $inactiveClass }}"
        >
            {{ $label }}
        </a>
    @endforeach
</nav>
