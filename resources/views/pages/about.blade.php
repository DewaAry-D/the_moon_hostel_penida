@extends('layouts.app')

@php
    $isRootPage = request()->routeIs('about.root');
    $homeUrl = $isRootPage ? route('root', [], false) : route('home', ['locale' => $locale], false);
    $reservasiUrl = $homeUrl.'#reservasi';
    $contactUrl = $isRootPage ? route('contact.root', [], false) : route('contact', ['locale' => $locale], false);
    $aboutImage = $hostel['images']['about'] ?? ['src' => 'images/about/common-area.webp', 'width' => 1498, 'height' => 999];
@endphp

@section('content')
    <x-navbar :locale="$locale" :on-home="false" :switch-route="$routeName" />

    <main>
        <section class="bg-bg-primary py-12 md:py-16 lg:py-20">
            <div class="container-hostel space-y-6">
                <a
                    href="{{ $homeUrl }}"
                    class="inline-flex min-h-[44px] items-center gap-2 rounded-[6px] font-sans text-ui font-medium text-brand-teal transition-colors duration-200 hover:text-accent-earth focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth"
                >
                    <span aria-hidden="true">&larr;</span>
                    <span>{{ $pages['back_home'] ?? __('footer.home') }}</span>
                </a>

                <div class="max-w-[780px] space-y-4">
                    <p class="font-sans text-eyebrow font-semibold uppercase tracking-[0.08em] text-brand-teal">
                        {{ $pageContent['eyebrow'] ?? '' }}
                    </p>

                    <h1 class="font-display text-[36px] font-semibold leading-[1.1] tracking-[-0.02em] text-text-primary md:text-[48px] lg:text-h1">
                        {{ $pageContent['title'] ?? '' }}
                    </h1>

                    <p class="font-sans text-lead leading-[1.5] text-text-secondary">
                        {{ $pageContent['subtitle'] ?? '' }}
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-bg-warm-sand py-14 md:py-16 lg:py-24">
            <div class="container-hostel grid grid-cols-1 items-center gap-8 md:grid-cols-12 md:gap-10 lg:gap-16">
                <div class="md:col-span-6">
                    <div class="overflow-hidden rounded-[16px] border border-border-neutral/50 bg-bg-card">
                        <img
                            src="{{ asset($aboutImage['src']) }}"
                            alt="{{ __('about.image_alt') }}"
                            width="{{ $aboutImage['width'] }}"
                            height="{{ $aboutImage['height'] }}"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[560/384] w-full object-cover"
                        >
                    </div>
                </div>

                <div class="space-y-5 md:col-span-6">
                    <h2 class="font-display text-[28px] font-semibold leading-[1.15] tracking-[-0.015em] text-text-primary lg:text-h2">
                        {{ $pageContent['story_title'] ?? '' }}
                    </h2>

                    <div class="space-y-4 font-sans text-body leading-[1.5] text-text-secondary">
                        @foreach ($pageContent['story_paragraphs'] ?? [] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-brand-teal py-14 text-bg-primary md:py-16 lg:py-24">
            <div class="container-hostel space-y-8 md:space-y-12">
                <x-section-header
                    :eyebrow="$pageContent['highlights_eyebrow'] ?? ''"
                    :title="$pageContent['highlights_title'] ?? ''"
                    theme="dark"
                />

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 lg:grid-cols-3">
                    @foreach ($facilities as $facility)
                        <article class="rounded-[12px] border border-[#F2F0EF]/[0.18] bg-white/[0.08] p-6">
                            <h3 class="font-display text-[22px] font-semibold leading-[1.25] text-white lg:text-[24px]">
                                {{ $facility['title'] ?? '' }}
                            </h3>
                            <p class="mt-2 font-sans text-body leading-[1.5] text-bg-primary/85">
                                {{ $facility['description'] ?? '' }}
                            </p>
                        </article>
                    @endforeach
                </div>

                <div class="rounded-[12px] border border-[#F2F0EF]/[0.18] bg-white/[0.08] p-6">
                    <h3 class="font-display text-[22px] font-semibold leading-[1.25] text-white lg:text-[24px]">
                        {{ $pageContent['rooftop_highlight_title'] ?? '' }}
                    </h3>
                    <p class="mt-2 max-w-[780px] font-sans text-body leading-[1.5] text-bg-primary/85">
                        {{ $pageContent['rooftop_highlight_desc'] ?? '' }}
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-bg-primary py-14 md:py-16 lg:py-24">
            <div class="container-hostel grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-center lg:gap-12">
                <div class="space-y-4 lg:col-span-7">
                    <p class="font-sans text-eyebrow font-semibold uppercase tracking-[0.08em] text-brand-teal">
                        {{ $pageContent['location_eyebrow'] ?? '' }}
                    </p>

                    <h2 class="font-display text-[28px] font-semibold leading-[1.15] tracking-[-0.015em] text-text-primary lg:text-h2">
                        {{ $pageContent['location_title'] ?? '' }}
                    </h2>

                    <p class="font-sans text-body leading-[1.5] text-text-secondary">
                        {{ $pageContent['location_summary'] ?? '' }}
                    </p>

                    <ul class="grid grid-cols-1 gap-3 pt-2 sm:grid-cols-2">
                        @foreach ($nearbyPlaces as $place)
                            <li class="flex items-center justify-between rounded-[10px] border border-border-neutral/50 bg-bg-card px-4 py-3">
                                <span class="font-sans text-body text-text-primary">{{ $place['name'] ?? '' }}</span>
                                <span class="font-sans text-ui font-semibold text-brand-teal">{{ $place['distance'] ?? '' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="lg:col-span-5">
                    <div class="space-y-5 rounded-[12px] border border-border-neutral/50 bg-bg-card p-6 md:p-8">
                        <h3 class="font-display text-[24px] font-semibold leading-[1.25] tracking-[-0.01em] text-text-primary lg:text-h3">
                            {{ $pageContent['cta_title'] ?? '' }}
                        </h3>

                        <p class="font-sans text-body leading-[1.5] text-text-secondary">
                            {{ $pageContent['cta_subtitle'] ?? '' }}
                        </p>

                        <div class="flex flex-wrap items-center gap-4 pt-1">
                            <x-button :href="$reservasiUrl">
                                {{ $pageContent['cta_button'] ?? __('nav.book_now') }}
                            </x-button>

                            <a
                                href="{{ $contactUrl }}"
                                class="inline-flex min-h-[44px] items-center gap-1.5 rounded-[6px] font-sans text-ui font-medium text-brand-teal underline-offset-4 transition-colors duration-200 hover:text-accent-earth hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth"
                            >
                                <span>{{ $pageContent['contact_link'] ?? __('footer.contact') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('sections.footer', [
        'onHome' => false,
        'switchRoute' => $routeName,
    ])
@endsection
