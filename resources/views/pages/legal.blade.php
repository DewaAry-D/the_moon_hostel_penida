@extends('layouts.app')

@php
    $telephone = (string) ($hostel['telephone'] ?? '+62 813-3869-1329');
    $telHref = 'tel:'.preg_replace('/[^+\d]/', '', $telephone);
    $email = (string) ($hostel['email'] ?? 'themoonhostelpenida@gmail.com');
    $otherPage = $pageKey === 'terms' ? 'privacy' : 'terms';
    $otherLabel = $pageKey === 'terms'
        ? ($legal['related_privacy'] ?? __('footer.privacy'))
        : ($legal['related_terms'] ?? __('footer.terms'));
@endphp

@section('content')
    <x-navbar :locale="$locale" :on-home="false" :switch-route="$routeName" />

    <main>
        <section class="bg-bg-primary py-12 md:py-16 lg:py-20">
            <div class="container-hostel space-y-6">
                <a
                    href="{{ route('home', ['locale' => $locale]) }}"
                    class="inline-flex min-h-[44px] items-center gap-2 font-sans text-ui font-medium text-brand-teal transition-colors duration-200 hover:text-accent-earth focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth rounded-[6px]"
                >
                    <span aria-hidden="true">&larr;</span>
                    <span>{{ $legal['back_home'] ?? __('footer.home') }}</span>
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

                    <p class="font-sans text-ui font-medium tracking-[0.01em] text-text-secondary">
                        {{ $legal['last_updated'] ?? '' }}
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-bg-warm-sand py-14 md:py-16 lg:py-24">
            <div class="container-hostel grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start lg:gap-8">
                <div class="space-y-6 lg:col-span-8">
                    @foreach ($pageContent['sections'] ?? [] as $section)
                        <article class="rounded-[12px] border border-border-neutral/50 bg-bg-card p-6 md:p-8">
                            <h2 class="font-display text-[24px] font-semibold leading-[1.25] tracking-[-0.01em] text-text-primary md:text-h3">
                                {{ $section['title'] ?? '' }}
                            </h2>

                            <ul class="mt-4 space-y-3 font-sans text-body leading-[1.5] text-text-secondary">
                                @foreach ($section['items'] ?? [] as $item)
                                    <li class="flex items-start gap-3">
                                        <span aria-hidden="true" class="mt-2 size-1.5 shrink-0 rounded-full bg-brand-teal"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>

                <aside class="space-y-6 lg:col-span-4">
                    <div class="rounded-[12px] border border-border-neutral/50 bg-bg-card p-6 md:p-8 space-y-5">
                        <h2 class="font-display text-[24px] font-semibold leading-[1.25] tracking-[-0.01em] text-text-primary">
                            {{ $legal['sidebar_title'] ?? '' }}
                        </h2>

                        <p class="font-sans text-body leading-[1.5] text-text-secondary">
                            {{ $legal['sidebar_body'] ?? '' }}
                        </p>

                        <div class="space-y-1 border-t border-border-neutral/40 pt-4 font-sans text-ui font-medium text-text-primary">
                            <div>
                                <a
                                    href="{{ $telHref }}"
                                    class="inline-flex min-h-[44px] items-center underline-offset-4 transition-colors duration-200 hover:text-brand-teal hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth rounded-[4px]"
                                >
                                    {{ $telephone }}
                                </a>
                            </div>
                            <div>
                                <a
                                    href="mailto:{{ $email }}"
                                    class="inline-flex min-h-[44px] items-center underline-offset-4 transition-colors duration-200 hover:text-brand-teal hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth rounded-[4px]"
                                >
                                    {{ $email }}
                                </a>
                            </div>
                        </div>

                        <div class="pt-1">
                            <x-button
                                :href="route('home', ['locale' => $locale]).'#reservasi'"
                                class="w-full"
                            >
                                {{ $legal['sidebar_cta'] ?? __('nav.book_now') }}
                            </x-button>
                        </div>

                        <div class="border-t border-border-neutral/40 pt-3">
                            <a
                                href="{{ route($otherPage, ['locale' => $locale]) }}"
                                class="inline-flex min-h-[44px] items-center gap-2 font-sans text-ui font-medium text-brand-teal transition-colors duration-200 hover:text-accent-earth focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth rounded-[6px]"
                            >
                                <span>{{ $otherLabel }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>

    @include('sections.footer', [
        'onHome' => false,
        'switchRoute' => $routeName,
    ])
@endsection
