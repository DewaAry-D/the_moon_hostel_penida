@php
    $rooftopImage = $hostel['images']['rooftop'] ?? ['src' => 'images/rooftop/rooftop-sunset.webp', 'width' => 1486, 'height' => 991];
@endphp

<section id="rooftop" class="bg-bg-primary py-12 md:py-16 lg:py-24">
    <div class="container-hostel grid grid-cols-1 items-center gap-8 md:grid-cols-12 md:gap-8 lg:gap-16">
        <div class="md:col-span-5">
            <x-reveal :delay="0" class="space-y-4">
                <x-section-header
                    :eyebrow="__('rooftop.eyebrow')"
                    :title="__('rooftop.title')"
                />

                <p class="pt-2 font-sans text-body leading-[1.5] text-text-secondary md:text-lead">
                    {{ __('rooftop.body') }}
                </p>
            </x-reveal>
        </div>

        <div class="md:col-span-7">
            <x-reveal :delay="150" :scale="true" class="rounded-[16px] border border-border-neutral/50">
                <img
                    src="{{ asset($rooftopImage['src']) }}"
                    alt="{{ __('rooftop.image_alt') }}"
                    width="{{ $rooftopImage['width'] }}"
                    height="{{ $rooftopImage['height'] }}"
                    loading="lazy"
                    decoding="async"
                    class="aspect-[656/440] w-full rounded-[16px] object-cover"
                >
            </x-reveal>
        </div>
    </div>
</section>
