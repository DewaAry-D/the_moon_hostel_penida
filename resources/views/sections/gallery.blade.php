@php
    $rawGallery = $hostel['images']['gallery'] ?? [];
    $spanClasses = [
        0 => 'col-span-2 md:col-span-5 h-[224px] md:h-[260px] lg:h-[280px]',
        1 => 'col-span-1 md:col-span-4 h-[136px] md:h-[260px] lg:h-[280px]',
        2 => 'col-span-1 md:col-span-3 h-[136px] md:h-[260px] lg:h-[280px]',
        3 => 'col-span-1 md:col-span-3 h-[136px] md:h-[260px] lg:h-[280px]',
        4 => 'col-span-1 md:col-span-5 h-[136px] md:h-[260px] lg:h-[280px]',
        5 => 'col-span-2 md:col-span-4 h-[224px] md:h-[260px] lg:h-[280px]',
    ];

    $galleryItems = collect($rawGallery)->map(function (array $image, int $index) use ($galleryCaptions): array {
        return [
            'src' => asset($image['src']),
            'width' => $image['width'],
            'height' => $image['height'],
            'alt' => $galleryCaptions[$index] ?? __('gallery.title'),
        ];
    })->values()->all();
@endphp

<section
    id="gallery"
    x-data="{ galleryItems: @js($galleryItems) }"
    class="bg-bg-warm-sand py-12 md:py-16 lg:py-[88px]"
>
    <div class="container-hostel space-y-8 md:space-y-12">
        <x-reveal :delay="0">
            <x-section-header
                :eyebrow="__('gallery.eyebrow')"
                :title="__('gallery.title')"
            />
        </x-reveal>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-12 md:gap-6">
            @foreach ($galleryItems as $index => $item)
                <x-reveal
                    :delay="($index % 3) * 150"
                    class="{{ $spanClasses[$index] ?? 'col-span-1 md:col-span-4 h-[224px] md:h-[280px]' }}"
                >
                    <button
                        type="button"
                        @click="$dispatch('open-lightbox', { items: galleryItems, index: {{ $index }} })"
                        aria-label="{{ __('gallery.open_image') }}: {{ $item['alt'] }}"
                        class="group relative block size-full cursor-pointer overflow-hidden rounded-[12px] border border-border-neutral/50 text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth focus-visible:ring-offset-2 focus-visible:ring-offset-bg-warm-sand md:rounded-[16px]"
                    >
                        <img
                            src="{{ $item['src'] }}"
                            alt="{{ $item['alt'] }}"
                            width="{{ $item['width'] }}"
                            height="{{ $item['height'] }}"
                            loading="lazy"
                            decoding="async"
                            class="apple-hover-media size-full object-cover"
                        >

                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-black/0 transition-colors duration-300 group-hover:bg-black/15"
                        ></span>

                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute right-3 top-3 inline-flex size-9 items-center justify-center rounded-full bg-[#242220]/70 text-white opacity-0 backdrop-blur-xs transition-opacity duration-300 group-hover:opacity-100 group-focus-visible:opacity-100"
                        >
                            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                <path d="M12.5 3.5h4v4" />
                                <path d="M16.5 3.5l-5 5" />
                                <path d="M7.5 16.5h-4v-4" />
                                <path d="M3.5 16.5l5-5" />
                            </svg>
                        </span>
                    </button>
                </x-reveal>
            @endforeach
        </div>
    </div>
</section>
