@extends('layouts.app')

@php
    $isRootPage = request()->routeIs('contact.root');
    $homeUrl = $isRootPage ? route('root', [], false) : route('home', ['locale' => $locale], false);
    $telephone = (string) ($hostel['telephone'] ?? '+62 813-3869-1329');
    $telHref = 'tel:'.preg_replace('/[^+\d]/', '', $telephone);
    $email = (string) ($hostel['email'] ?? 'themoonhostelpenida@gmail.com');
    $whatsappBase = strtok((string) ($hostel['links']['whatsapp'] ?? 'https://wa.me/6281338691329'), '?');
    $whatsappUrl = $whatsappBase.'?text='.rawurlencode(__('reservation.whatsapp.prefill'));

    $channels = [
        [
            'title' => __('reservation.whatsapp.title'),
            'description' => __('reservation.whatsapp.description'),
            'cta' => __('reservation.whatsapp.cta'),
            'url' => $whatsappUrl,
        ],
        [
            'title' => __('reservation.booking.title'),
            'description' => __('reservation.booking.description'),
            'cta' => __('reservation.booking.cta'),
            'url' => $hostel['links']['booking_com'] ?? '#',
        ],
        [
            'title' => __('reservation.hostelworld.title'),
            'description' => __('reservation.hostelworld.description'),
            'cta' => __('reservation.hostelworld.cta'),
            'url' => $hostel['links']['hostelworld'] ?? '#',
        ],
    ];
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

                <div class="max-w-[760px] space-y-4">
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
            <div class="container-hostel space-y-12 lg:space-y-16">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-12 md:items-center lg:gap-12">
                    <div class="md:col-span-6">
                        <div class="rounded-[12px] border border-border-neutral/50 bg-bg-card p-6 md:p-8 space-y-5">
                            <h2 class="font-display text-[24px] font-semibold leading-[1.25] tracking-[-0.01em] text-text-primary lg:text-h3">
                                {{ $pageContent['details_title'] ?? '' }}
                            </h2>

                            <dl class="space-y-4 font-sans text-body leading-[1.5]">
                                <div>
                                    <dt class="text-ui font-semibold text-text-primary">{{ $pageContent['address_label'] ?? '' }}</dt>
                                    <dd class="mt-1 text-text-secondary">{{ $hostel['address'] }}</dd>
                                </div>

                                <div>
                                    <dt class="text-ui font-semibold text-text-primary">{{ $pageContent['hours_label'] ?? '' }}</dt>
                                    <dd class="mt-1 text-text-secondary">{{ $hostel['reception_hours'] }}</dd>
                                </div>

                                <div>
                                    <dt class="text-ui font-semibold text-text-primary">{{ $pageContent['phone_label'] ?? '' }}</dt>
                                    <dd class="mt-0.5">
                                        <a
                                            href="{{ $telHref }}"
                                            class="inline-flex min-h-[44px] items-center font-medium text-brand-teal underline-offset-4 transition-colors duration-200 hover:text-accent-earth hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth rounded-[4px]"
                                        >
                                            {{ $telephone }}
                                        </a>
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-ui font-semibold text-text-primary">{{ $pageContent['email_label'] ?? '' }}</dt>
                                    <dd class="mt-0.5">
                                        <a
                                            href="mailto:{{ $email }}"
                                            class="inline-flex min-h-[44px] items-center font-medium text-brand-teal underline-offset-4 transition-colors duration-200 hover:text-accent-earth hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth rounded-[4px]"
                                        >
                                            {{ $email }}
                                        </a>
                                    </dd>
                                </div>
                            </dl>

                            <div class="pt-1">
                                <a
                                    href="{{ $hostel['links']['google_maps'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] border-[1.5px] border-brand-teal bg-bg-card px-6 py-3 font-sans text-ui font-semibold tracking-[0.01em] text-brand-teal transition-colors duration-250 hover:bg-brand-teal hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2"
                                >
                                    <span>{{ $pageContent['maps_button'] ?? __('location.maps_cta') }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-6">
                        <div class="rounded-[16px] border border-border-neutral/50 bg-bg-card p-2.5">
                            <iframe
                                src="{{ $hostel['links']['google_maps_embed'] }}"
                                title="{{ __('location.map_title') }}"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="h-[260px] w-full rounded-[10px] border-0 md:h-[380px] lg:h-[420px]"
                            ></iframe>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <x-section-header
                        :eyebrow="$pageContent['channels_eyebrow'] ?? ''"
                        :title="$pageContent['channels_title'] ?? ''"
                        :subtitle="$pageContent['channels_subtitle'] ?? ''"
                    />

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
                        @foreach ($channels as $channel)
                            <article class="flex h-full flex-col justify-between gap-6 rounded-[12px] border border-border-neutral/50 bg-bg-card px-6 py-8">
                                <div class="space-y-3">
                                    <h3 class="font-display text-[24px] font-semibold leading-[1.25] tracking-[-0.01em] text-text-primary lg:text-h3">
                                        {{ $channel['title'] }}
                                    </h3>
                                    <p class="font-sans text-body leading-[1.5] text-text-secondary">
                                        {{ $channel['description'] }}
                                    </p>
                                </div>

                                <div>
                                    <x-button
                                        :href="$channel['url']"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="w-full sm:w-auto"
                                    >
                                        {{ $channel['cta'] }}
                                    </x-button>
                                </div>
                            </article>
                        @endforeach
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
