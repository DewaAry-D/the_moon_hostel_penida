<section id="location" class="bg-bg-warm-sand py-12 md:py-16 lg:pt-[88px] lg:pb-24">
    <div class="container-hostel grid grid-cols-1 items-center gap-8 md:grid-cols-12 md:gap-10 lg:gap-12">
        <div class="md:col-span-6">
            <x-reveal :delay="0" class="rounded-[16px] border border-border-neutral/50 bg-bg-card p-2.5">
                <iframe
                    src="{{ $hostel['links']['google_maps_embed'] }}"
                    title="{{ __('location.map_title') }}"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="h-[240px] w-full rounded-[10px] border-0 md:h-[360px] lg:h-[404px]"
                ></iframe>
            </x-reveal>
        </div>

        <div class="md:col-span-6">
            <x-reveal :delay="150" class="space-y-5">
                <x-section-header
                    :eyebrow="__('location.eyebrow')"
                    :title="__('location.title')"
                />

                <div class="flex items-start gap-3">
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 size-5 shrink-0 text-brand-teal">
                        <path d="M10 17.5s5.5-4.4 5.5-9a5.5 5.5 0 1 0-11 0c0 4.6 5.5 9 5.5 9Z" />
                        <circle cx="10" cy="8.5" r="1.75" />
                    </svg>
                    <p class="font-sans text-body leading-[1.5] text-text-secondary">
                        {{ $hostel['address'] }}
                    </p>
                </div>

                <ul class="divide-y divide-border-neutral/50 border-t border-b border-border-neutral/50">
                    @foreach ($nearbyPlaces as $place)
                        <li class="flex items-center justify-between gap-4 py-3">
                            <span class="font-sans text-body text-text-primary">
                                {{ $place['name'] ?? '' }}
                            </span>
                            <span class="shrink-0 font-sans text-ui font-semibold tracking-[0.01em] text-brand-teal">
                                {{ $place['distance'] ?? '' }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                <div class="pt-2">
                    <a
                        href="{{ $hostel['links']['google_maps'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] border-[1.5px] border-brand-teal bg-bg-card px-6 py-3 font-sans text-ui font-semibold tracking-[0.01em] text-brand-teal transition-colors duration-250 hover:bg-brand-teal hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2 focus-visible:ring-offset-bg-warm-sand"
                    >
                        <span>{{ __('location.maps_cta') }}</span>
                        <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-4 shrink-0 transition-transform duration-250 ease-out group-hover:translate-x-1">
                            <path d="M3 8h10" />
                            <path d="M9 4l4 4-4 4" />
                        </svg>
                    </a>
                </div>
            </x-reveal>
        </div>
    </div>
</section>
