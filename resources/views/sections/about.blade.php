@php
    $aboutImage = $hostel['images']['about'] ?? ['src' => 'images/about/common-area.webp', 'width' => 1498, 'height' => 999];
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
                </div>
            </x-reveal>
        </div>
    </div>
</section>
