@php
    $activeLocale = app()->getLocale();
    $switchRoute = $switchRoute ?? 'home';
    $isRootContext = request()->routeIs('root', 'about.root', 'contact.root', 'terms.root', 'privacy.root');
    $homePrefix = $isRootContext ? '/' : route('home', ['locale' => $activeLocale], false);
    $telephone = (string) ($hostel['telephone'] ?? '+62 813-3869-1329');
    $whatsappHref = (string) ($hostel['links']['whatsapp'] ?? 'https://wa.me/'.preg_replace('/\D/', '', $telephone));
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
        ['href' => $isRootContext ? route('about.root', [], false) : route('about', ['locale' => $activeLocale], false), 'label' => __('footer.about')],
        ['href' => $isRootContext ? route('contact.root', [], false) : route('contact', ['locale' => $activeLocale], false), 'label' => __('footer.contact')],
        ['href' => $isRootContext ? route('terms.root', [], false) : route('terms', ['locale' => $activeLocale], false), 'label' => __('footer.terms')],
        ['href' => $isRootContext ? route('privacy.root', [], false) : route('privacy', ['locale' => $activeLocale], false), 'label' => __('footer.privacy')],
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

                <ul class="space-y-1 sm:space-y-2.5 font-sans text-ui font-medium tracking-[0.01em] text-bg-primary/85">
                    <li>
                        <a
                            href="{{ $whatsappHref }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-grid min-h-[44px] w-fit grid-cols-[18px_auto] items-center gap-x-2.5 rounded-[4px] underline-offset-4 transition-colors duration-200 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:min-h-0"
                        >
                            <svg
                                aria-hidden="true"
                                class="size-4 shrink-0"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21" />
                                <path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" />
                            </svg>
                            <span>{{ $telephone }}</span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="mailto:{{ $email }}"
                            class="inline-grid min-h-[44px] w-fit grid-cols-[18px_auto] items-center gap-x-2.5 rounded-[4px] underline-offset-4 transition-colors duration-200 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:min-h-0"
                        >
                            <svg
                                aria-hidden="true"
                                class="size-4 shrink-0"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <span>{{ $email }}</span>
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ $hostel['links']['google_maps'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-grid min-h-[44px] w-fit grid-cols-[18px_auto] items-center gap-x-2.5 rounded-[4px] underline-offset-4 transition-colors duration-200 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:min-h-0"
                        >
                            <svg
                                aria-hidden="true"
                                class="size-4 shrink-0"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <span>Google Maps</span>
                        </a>
                    </li>
                </ul>

                <div class="space-y-1.5 pt-1 font-sans text-ui font-medium tracking-[0.01em] text-bg-primary/85">
                    <p>{{ __('footer.hours_label') }}: {{ $hostel['reception_hours'] }}</p>
                    <a
                        href="{{ $hostel['links']['instagram'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[44px] w-fit items-center rounded-[4px] underline-offset-4 transition-colors duration-200 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:min-h-0"
                    >
                        @themoonhostelpenida
                    </a>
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

                    <x-locale-switcher :switch-route="$switchRoute" variant="dark" />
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
