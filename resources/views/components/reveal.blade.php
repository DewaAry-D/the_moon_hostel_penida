@props([
    'delay' => 0,
    'scale' => false,
    'tag' => 'div',
])

@php
    $allowedTags = ['div', 'article', 'section', 'figure', 'li', 'aside'];
    $element = in_array($tag, $allowedTags, true) ? $tag : 'div';
@endphp

<{{ $element }}
    x-data="reveal({{ (int) $delay }})"
    :class="{ 'is-visible': shown, 'will-change-auto': settled }"
    {{ $attributes->merge(['class' => 'apple-reveal motion-reduce:transition-none motion-reduce:opacity-100 motion-reduce:translate-y-0']) }}
>
    @if ($scale)
        <div
            class="overflow-hidden rounded-[inherit] transition-transform duration-[700ms] ease-[cubic-bezier(0.45,0,0.55,1)] motion-reduce:transition-none motion-reduce:scale-100"
            :class="shown ? 'scale-100' : 'scale-[1.03]'"
        >
            {{ $slot }}
        </div>
    @else
        {{ $slot }}
    @endif
</{{ $element }}>
