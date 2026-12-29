@php
    $heroMain = $hostel['images']['hero_main'] ?? ['src' => 'images/hero/hostel-hero.webp', 'width' => 1066, 'height' => 1600];
    $heroInset = $hostel['images']['hero_inset'] ?? ['src' => 'images/hero/room-inset.webp', 'width' => 1500, 'height' => 1000];
    $editorialUrl = $hostel['links']['broke_backpacker'] ?? 'https://www.thebrokebackpacker.com/best-hostels-in-nusa-lembongan-nusa-penida-indonesia/';
@endphp

<section id="home" class="bg-bg-primary pt-8 pb-12 md:py-14 lg:pt-16 lg:pb-20">
    <div class="container-hostel grid grid-cols-1 items-center gap-8 md:grid-cols-12 md:gap-8 lg:gap-12">
        <x-reveal :delay="0" class="space-y-6 md:col-span-6">
            <p class="font-sans text-eyebrow font-semibold uppercase tracking-[0.08em] text-brand-teal">
                {{ __('hero.eyebrow') }}
            </p>

            <h1 class="font-display text-[36px] font-semibold leading-[1.1] tracking-[-0.02em] text-text-primary md:text-[44px] lg:text-h1">
                {{ __('hero.title') }}
            </h1>

            <p class="max-w-[520px] font-sans text-body leading-[1.5] text-text-secondary md:text-lead">
                {{ __('hero.subtitle') }}
            </p>

            <div class="pt-2">
                <x-button href="#reservasi">
                    {{ __('hero.cta') }}
                </x-button>
            </div>
        </x-reveal>

        <div class="md:col-span-6">
            {{-- Desktop & Tablet Collage --}}
            <div class="hidden md:block">
                <div class="relative mx-auto max-w-[572px] pb-6 pr-6 lg:pb-9 lg:pr-12">
                    <x-reveal :delay="150" :scale="true" class="rounded-[16px] border border-border-neutral/50">
                        <img
                            src="{{ asset($heroMain['src']) }}"
                            alt="{{ __('hero.image_alt') }}"
                            width="{{ $heroMain['width'] }}"
                            height="{{ $heroMain['height'] }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="aspect-[520/596] w-full rounded-[16px] object-cover"
                        >
                    </x-reveal>

                    <x-reveal :delay="300" class="absolute bottom-0 right-0 w-[172px] rounded-[16px] bg-bg-card p-[6px] shadow-[0_4px_24px_8px_rgba(36,34,32,0.14)] lg:w-[224px]">
                        <img
                            src="{{ asset($heroInset['src']) }}"
                            alt="{{ __('hero.inset_alt') }}"
                            width="{{ $heroInset['width'] }}"
                            height="{{ $heroInset['height'] }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="aspect-[212/148] w-full rounded-[11px] object-cover"
                        >
                    </x-reveal>
                </div>
            </div>

            {{-- Mobile Collage --}}
            <div class="md:hidden">
                <div class="relative pb-12 pr-4">
                    <x-reveal :delay="150" :scale="true" class="rounded-[16px] border border-border-neutral/50">
                        <img
                            src="{{ asset($heroInset['src']) }}"
                            alt="{{ __('hero.inset_alt') }}"
                            width="{{ $heroInset['width'] }}"
                            height="{{ $heroInset['height'] }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="aspect-[334/360] w-full rounded-[16px] object-cover"
                        >
                    </x-reveal>

                    <x-reveal :delay="300" class="absolute bottom-0 right-0 w-[148px] rounded-[16px] bg-bg-card p-[6px] shadow-[0_4px_24px_8px_rgba(36,34,32,0.14)]">
                        <img
                            src="{{ asset($heroMain['src']) }}"
                            alt="{{ __('hero.image_alt') }}"
                            width="{{ $heroMain['width'] }}"
                            height="{{ $heroMain['height'] }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="aspect-[136/152] w-full rounded-[11px] object-cover"
                        >
                    </x-reveal>
                </div>
            </div>

            <x-reveal :delay="450">
                <p class="mt-4 flex items-center gap-2 font-sans text-ui font-medium tracking-[0.01em] text-text-secondary">
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" class="size-4 shrink-0 text-accent-earth">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 0 0 .95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.447a1 1 0 0 0-.364 1.118l1.286 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.447a1 1 0 0 0-1.176 0l-3.367 2.447c-.784.57-1.838-.197-1.539-1.118l1.285-3.957a1 1 0 0 0-.363-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 0 0 .95-.69l1.286-3.957Z" />
                    </svg>
                    <span>{{ __('hero.rating_summary') }}</span>
                </p>
            </x-reveal>
        </div>
    </div>

    <div class="container-hostel mt-8 lg:mt-10">
        <x-reveal :delay="300" class="border-t border-border-neutral/40 pt-4">
            <a
                href="{{ $editorialUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="group inline-flex min-h-[44px] items-center gap-2 rounded-[6px] font-sans text-ui font-medium tracking-[0.01em] text-text-secondary transition-colors duration-200 hover:text-brand-teal focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth focus-visible:ring-offset-2 focus-visible:ring-offset-bg-primary"
            >
                <span class="underline decoration-border-neutral/80 underline-offset-4 transition-colors duration-200 group-hover:decoration-brand-teal">
                    {{ __('hero.editorial_mention') }}
                </span>
                <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">
                    <path d="M5 11 11 5" />
                    <path d="M6 5h5v5" />
                </svg>
            </a>
        </x-reveal>
    </div>
</section>
