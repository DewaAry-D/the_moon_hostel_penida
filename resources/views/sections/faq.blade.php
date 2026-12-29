@php
    $contactUrl = request()->routeIs('root')
        ? route('contact.root', [], false)
        : route('contact', ['locale' => $locale ?? app()->getLocale()], false);
@endphp

<section id="faq" class="bg-bg-primary py-12 md:py-16 lg:pt-[88px] lg:pb-24">
    <div class="container-hostel grid grid-cols-1 items-start gap-8 md:grid-cols-12 md:gap-10 lg:gap-12">
        <div class="md:col-span-5">
            <x-reveal :delay="0">
                <x-section-header
                    :eyebrow="__('faq.eyebrow')"
                    :title="__('faq.title')"
                    :subtitle="__('faq.subtitle')"
                />
            </x-reveal>
        </div>

        <div class="md:col-span-7">
            <x-reveal :delay="150">
                <x-accordion :items="$faqs" :open-first="true" :contact-url="$contactUrl" />
            </x-reveal>
        </div>
    </div>
</section>
