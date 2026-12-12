@php
    $quickLinksLeft = [
        ['href' => '#home', 'label' => __('footer.home')],
        ['href' => '#about', 'label' => __('footer.about')],
        ['href' => '#facilities', 'label' => __('footer.facilities')],
        ['href' => '#gallery', 'label' => __('footer.gallery')],
    ];

    $quickLinksRight = [
        ['href' => '#reviews', 'label' => __('footer.reviews')],
        ['href' => '#location', 'label' => __('footer.location')],
        ['href' => '#faq', 'label' => __('footer.faq')],
        ['href' => '#reservasi', 'label' => __('footer.reservation')],
    ];
@endphp

<footer id="footer" class="border-t border-[#F2F0EF]/[0.22] bg-brand-teal pt-12 pb-10 text-bg-primary lg:pt-16">
    <div class="container-hostel">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12 md:items-start md:justify-between">
            <div class="space-y-4 md:col-span-5">
                <x-logo theme="dark" href="#home" />

                <p class="max-w-[440px] font-sans text-body leading-[1.5] text-bg-primary">
                    {{ $hostel['address'] }}
                </p>

                <div class="flex flex-wrap items-center gap-x-2 gap-y-1 font-sans text-ui font-medium tracking-[0.01em] text-bg-primary/85">
                    <span>{{ __('footer.hours_label') }}: {{ $hostel['reception_hours'] }}</span>
                    <span aria-hidden="true">&middot;</span>
                    <a
                        href="{{ $hostel['links']['google_maps'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[44px] items-center underline-offset-4 transition-colors duration-200 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-[4px]"
                    >
                        Google Maps &rarr;
                    </a>
                    <span aria-hidden="true">&middot;</span>
                    <a
                        href="{{ $hostel['links']['instagram'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[44px] items-center underline-offset-4 transition-colors duration-200 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-[4px]"
                    >
                        @themoonhostelpenida
                    </a>
                </div>
            </div>

            <div class="flex flex-col gap-8 sm:flex-row sm:items-start sm:justify-between md:col-span-7 md:justify-end md:gap-12">
                <div class="space-y-3">
                    <p class="font-sans text-ui font-semibold tracking-[0.01em] text-white">
                        {{ __('footer.quick_links') }}
                    </p>

                    <div class="grid grid-cols-2 gap-x-8">
                        <ul class="space-y-1">
                            @foreach ($quickLinksLeft as $item)
                                <li>
                                    <a
                                        href="{{ $item['href'] }}"
                                        class="inline-flex min-h-[44px] items-center font-sans text-ui font-medium text-bg-primary/85 transition-colors duration-200 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-[4px]"
                                    >
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <ul class="space-y-1">
                            @foreach ($quickLinksRight as $item)
                                <li>
                                    <a
                                        href="{{ $item['href'] }}"
                                        class="inline-flex min-h-[44px] items-center font-sans text-ui font-medium text-bg-primary/85 transition-colors duration-200 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-[4px]"
                                    >
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4 sm:justify-start">
                    <span class="font-sans text-ui font-medium text-bg-primary/85 md:hidden">
                        {{ __('footer.language_label') }}
                    </span>

                    <nav aria-label="{{ __('footer.language_label') }}" class="inline-flex items-center gap-1 text-ui tracking-[0.01em]">
                        <a
                            href="{{ route('home', ['locale' => 'id']) }}"
                            data-locale-switch="id"
                            onclick="window.setHostelLocalePreference && window.setHostelLocalePreference('id')"
                            aria-current="{{ $locale === 'id' ? 'true' : 'false' }}"
                            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-[6px] px-2 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ $locale === 'id' ? 'font-semibold text-white underline underline-offset-4' : 'font-normal text-bg-primary/80 hover:text-white' }}"
                        >
                            ID
                        </a>
                        <span aria-hidden="true" class="text-bg-primary/70">|</span>
                        <a
                            href="{{ route('home', ['locale' => 'en']) }}"
                            data-locale-switch="en"
                            onclick="window.setHostelLocalePreference && window.setHostelLocalePreference('en')"
                            aria-current="{{ $locale === 'en' ? 'true' : 'false' }}"
                            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-[6px] px-2 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ $locale === 'en' ? 'font-semibold text-white underline underline-offset-4' : 'font-normal text-bg-primary/80 hover:text-white' }}"
                        >
                            EN
                        </a>
                    </nav>
                </div>
            </div>
        </div>

        <div class="mt-10 border-t border-[#F2F0EF]/20 pt-6">
            <p class="font-sans text-ui font-medium tracking-[0.01em] text-bg-primary/80">
                &copy; {{ date('Y') }} The Moon Hostel Penida. {{ __('footer.rights') }}
            </p>
        </div>
    </div>
</footer>
