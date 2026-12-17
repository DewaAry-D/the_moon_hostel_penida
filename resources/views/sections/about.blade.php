@php
    $aboutImage = $hostel['images']['about'] ?? ['src' => 'images/about/common-area.webp', 'width' => 1498, 'height' => 999];
    $aboutPageUrl = request()->routeIs('root')
        ? route('about.root', [], false)
        : route('about', ['locale' => $locale ?? app()->getLocale()], false);
@endphp

<section id="about" class="bg-bg-warm-sand py-12 md:py-14 lg:py-[88px]">
    <div class="container-hostel grid grid-cols-1 items-center gap-8 md:grid-cols-12 md:gap-10 lg:gap-16">
        <div class="order-2 md:order-1 md:col-span-6">
            <x-reveal class="overflow-hidden rounded-[16px] border border-border-neutral/50">
                <img
                    src="{{ asset($aboutImage['src']) }}"
                    alt="{{ __('about.image_alt') }}"
                    width="{{ $aboutImage['width'] }}"
                    height="{{ $aboutImage['height'] }}"
                    loading="lazy"
                    decoding="async"
                    class="aspect-[560/384] w-full object-cover"
                >
            </x-reveal>
        </div>

        <div class="order-1 md:order-2 md:col-span-6">
            <x-reveal :delay="150" class="space-y-4">
                <x-section-header
                    :eyebrow="__('about.eyebrow')"
                    :title="__('about.title')"
                />

                <div class="max-w-[540px] space-y-4 pt-2">
                    <p class="font-sans text-body leading-[1.5] text-text-secondary md:text-lead">
                        {{ __('about.paragraph_1') }}
                    </p>
                    <p class="font-sans text-body leading-[1.5] text-text-secondary">
                        {{ __('about.paragraph_2') }}
                    </p>

                    <div class="pt-1">
                        <a
                            href="{{ $aboutPageUrl }}"
                            class="group inline-flex min-h-[44px] items-center gap-2 rounded-[6px] font-sans text-ui font-semibold text-brand-teal underline-offset-4 transition-colors duration-200 hover:text-accent-earth hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth focus-visible:ring-offset-2 focus-visible:ring-offset-bg-warm-sand"
                        >
                            <span>{{ __('about.more_link') }}</span>
                            <span aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                        </a>
                    </div>
                </div>
            </x-reveal>
        </div>
    </div>
</section>
