@props([
    'locale' => app()->getLocale(),
    'onHome' => true,
    'switchRoute' => 'home',
])

@php
    $isRootContext = request()->routeIs('root', 'about.root', 'contact.root', 'terms.root', 'privacy.root');
    $homePrefix = $isRootContext ? '/' : route('home', ['locale' => $locale], false);
    $navLinks = [
        ['href' => $homePrefix.'#home', 'label' => __('nav.home')],
        ['href' => $homePrefix.'#about', 'label' => __('nav.about')],
        ['href' => $homePrefix.'#facilities', 'label' => __('nav.facilities')],
        ['href' => $homePrefix.'#faq', 'label' => __('nav.faq')],
    ];
@endphp

<header
    x-data="{
        mobileOpen: false,
        close() {
            this.mobileOpen = false;
        },
        toggle() {
            this.mobileOpen = !this.mobileOpen;
        }
    }"
    @keydown.escape.window="close()"
    class="sticky top-0 z-40 border-b border-border-neutral/40 bg-bg-primary/95 backdrop-blur-sm"
>
    <div class="container-hostel flex h-[72px] items-center justify-between gap-4">
        <x-logo :href="$homePrefix.'#home'" :compact="true" />

        <nav aria-label="Primary navigation" class="hidden items-center gap-8 lg:flex">
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    class="inline-flex min-h-[44px] items-center px-1 font-sans text-ui font-medium tracking-[0.01em] text-text-primary transition-colors duration-200 hover:text-brand-teal focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth focus-visible:ring-offset-2 focus-visible:ring-offset-bg-primary rounded-[6px]"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2 md:gap-4">
            <nav aria-label="{{ __('footer.language_label') }}" class="hidden items-center gap-1 text-ui tracking-[0.01em] md:inline-flex">
                <a
                    href="{{ route($switchRoute, ['locale' => 'id']) }}"
                    data-locale-switch="id"
                    aria-current="{{ $locale === 'id' ? 'true' : 'false' }}"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-[6px] px-2 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth {{ $locale === 'id' ? 'font-semibold text-text-primary underline underline-offset-4' : 'font-normal text-text-secondary hover:text-text-primary' }}"
                >
                    ID
                </a>
                <span aria-hidden="true" class="text-border-neutral">|</span>
                <a
                    href="{{ route($switchRoute, ['locale' => 'en']) }}"
                    data-locale-switch="en"
                    aria-current="{{ $locale === 'en' ? 'true' : 'false' }}"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-[6px] px-2 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth {{ $locale === 'en' ? 'font-semibold text-text-primary underline underline-offset-4' : 'font-normal text-text-secondary hover:text-text-primary' }}"
                >
                    EN
                </a>
            </nav>

            <x-button
                :href="$homePrefix.'#reservasi'"
                :arrow="false"
                size="sm"
                class="px-4 text-[13px] md:px-5 md:text-ui whitespace-nowrap"
            >
                {{ __('nav.book_now') }}
            </x-button>

            <button
                type="button"
                @click="toggle()"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="mobile-nav-drawer"
                aria-label="{{ __('nav.menu_open') }}"
                class="inline-flex min-h-[44px] min-w-[44px] cursor-pointer items-center justify-center rounded-[8px] border border-border-neutral/50 text-text-primary transition-colors duration-200 hover:bg-bg-warm-sand/60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth lg:hidden"
            >
                <svg
                    x-show="!mobileOpen"
                    aria-hidden="true"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.75"
                    stroke-linecap="round"
                    class="size-5"
                >
                    <path d="M4 7h16" />
                    <path d="M4 12h16" />
                    <path d="M4 17h16" />
                </svg>
                <svg
                    x-show="mobileOpen"
                    x-cloak
                    aria-hidden="true"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.75"
                    stroke-linecap="round"
                    class="size-5"
                >
                    <path d="M6 6l12 12" />
                    <path d="M18 6l-12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div
        id="mobile-nav-drawer"
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="close()"
        class="border-t border-border-neutral/40 bg-bg-primary shadow-lg lg:hidden"
    >
        <div class="container-hostel flex flex-col py-4">
            <nav aria-label="Mobile navigation" class="flex flex-col">
                @foreach ($navLinks as $link)
                    <a
                        href="{{ $link['href'] }}"
                        @click="close()"
                        class="flex min-h-[48px] items-center border-b border-border-neutral/40 font-sans text-[18px] font-medium text-text-primary transition-colors duration-200 hover:text-brand-teal focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-3 flex min-h-[48px] items-center justify-between">
                <span class="font-sans text-ui font-medium text-text-secondary">
                    {{ __('footer.language_label') }}
                </span>

                <nav aria-label="{{ __('footer.language_label') }}" class="inline-flex items-center gap-1 text-ui">
                    <a
                        href="{{ route($switchRoute, ['locale' => 'id']) }}"
                        data-locale-switch="id"
                        aria-current="{{ $locale === 'id' ? 'true' : 'false' }}"
                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-[6px] px-2 {{ $locale === 'id' ? 'font-semibold text-text-primary underline underline-offset-4' : 'text-text-secondary hover:text-text-primary' }}"
                    >
                        ID
                    </a>
                    <span aria-hidden="true" class="text-border-neutral">|</span>
                    <a
                        href="{{ route($switchRoute, ['locale' => 'en']) }}"
                        data-locale-switch="en"
                        aria-current="{{ $locale === 'en' ? 'true' : 'false' }}"
                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-[6px] px-2 {{ $locale === 'en' ? 'font-semibold text-text-primary underline underline-offset-4' : 'text-text-secondary hover:text-text-primary' }}"
                    >
                        EN
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>
