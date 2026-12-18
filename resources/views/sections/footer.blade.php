@php
    $switchRoute = $switchRoute ?? 'home';
    $isRootContext = request()->routeIs('root', 'about.root', 'contact.root', 'terms.root', 'privacy.root');
    $homePrefix = $isRootContext ? '/' : route('home', ['locale' => $locale], false);
    $telephone = (string) ($hostel['telephone'] ?? '+62 813-3869-1329');
    $telHref = 'tel:'.preg_replace('/[^+\d]/', '', $telephone);
    $email = (string) ($hostel['email'] ?? 'themoonhostelpenida@gmail.com');

    $quickLinksLeft = [
        ['href' => $homePrefix.'#home', 'label' => __('footer.home')],
        ['href' => $homePrefix.'#about', 'label' => __('footer.about')],
        ['href' => $homePrefix.'#facilities', 'label' => __('footer.facilities')],
        ['href' => $homePrefix.'#gallery', 'label' => __('footer.gallery')],
    ];

    $quickLinksRight = [
        ['href' => $homePrefix.'#reviews', 'label' => __('footer.reviews')],
        ['href' => $homePrefix.'#location', 'label' => __('footer.location')],
        ['href' => $homePrefix.'#faq', 'label' => __('footer.faq')],
        ['href' => $homePrefix.'#reservasi', 'label' => __('footer.reservation')],
    ];

    $infoLinks = [
        ['href' => $isRootContext ? route('about.root', [], false) : route('about', ['locale' => $locale], false), 'label' => __('footer.about')],
        ['href' => $isRootContext ? route('contact.root', [], false) : route('contact', ['locale' => $locale], false), 'label' => __('footer.contact')],
        ['href' => $isRootContext ? route('terms.root', [], false) : route('terms', ['locale' => $locale], false), 'label' => __('footer.terms')],
        ['href' => $isRootContext ? route('privacy.root', [], false) : route('privacy', ['locale' => $locale], false), 'label' => __('footer.privacy')],
    ];
@endphp

<footer id="footer" class="border-t border-[#F2F0EF]/[0.22] bg-brand-teal pt-12 pb-10 text-bg-primary lg:pt-16">
    <div class="container-hostel">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12 md:items-start md:justify-between">
            <div class="space-y-4 md:col-span-5">
                <x-logo theme="dark" :href="$homePrefix.'#home'" />

                <p class="max-w-[440px] font-sans text-body leading-[1.5] text-bg-primary">
                    {{ $hostel['address'] }}
                </p>

                <div class="space-y-1 font-sans text-ui font-medium tracking-[0.01em] text-bg-primary/85">
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                        <a
                            href="{{ $telHref }}"
                            class="inline-flex min-h-[44px] items-center underline-offset-4 transition-colors duration-200 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-[4px]"
                        >
                            {{ $telephone }}
                        </a>
                        <span aria-hidden="true">&middot;</span>
                        <a
                            href="mailto:{{ $email }}"
                            class="inline-flex min-h-[44px] items-center underline-offset-4 transition-colors duration-200 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-[4px]"
                        >
                            {{ $email }}
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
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
            </div>

            <div class="flex flex-col gap-8 sm:flex-row sm:items-start sm:justify-between md:col-span-7 md:justify-end md:gap-10 lg:gap-12">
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

                <div class="space-y-3">
                    <p class="font-sans text-ui font-semibold tracking-[0.01em] text-white">
                        {{ __('footer.info') }}
                    </p>

                    <ul class="space-y-1">
                        @foreach ($infoLinks as $item)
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

                <div class="flex items-center justify-between gap-4 sm:justify-start">
                    <span class="font-sans text-ui font-medium text-bg-primary/85 md:hidden">
                        {{ __('footer.language_label') }}
                    </span>

                    <nav aria-label="{{ __('footer.language_label') }}" class="inline-flex items-center gap-1 text-ui tracking-[0.01em]">
                        <a
                            href="{{ route($switchRoute, ['locale' => 'id']) }}"
                            data-locale-switch="id"
                            aria-current="{{ $locale === 'id' ? 'true' : 'false' }}"
                            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-[6px] px-2 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ $locale === 'id' ? 'font-semibold text-white underline underline-offset-4' : 'font-normal text-bg-primary/80 hover:text-white' }}"
                        >
                            ID
                        </a>
                        <span aria-hidden="true" class="text-bg-primary/70">|</span>
                        <a
                            href="{{ route($switchRoute, ['locale' => 'en']) }}"
                            data-locale-switch="en"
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
