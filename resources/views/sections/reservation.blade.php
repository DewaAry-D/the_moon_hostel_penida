@php
    $whatsappBase = strtok((string) ($hostel['links']['whatsapp'] ?? 'https://wa.me/6281234567890'), '?');
    $whatsappUrl = $whatsappBase.'?text='.rawurlencode(__('reservation.whatsapp.prefill'));

    $channels = [
        [
            'key' => 'whatsapp',
            'title' => __('reservation.whatsapp.title'),
            'description' => __('reservation.whatsapp.description'),
            'cta' => __('reservation.whatsapp.cta'),
            'url' => $whatsappUrl,
            'span' => 'md:col-span-2 lg:col-span-1',
        ],
        [
            'key' => 'booking',
            'title' => __('reservation.booking.title'),
            'description' => __('reservation.booking.description'),
            'cta' => __('reservation.booking.cta'),
            'url' => $hostel['links']['booking_com'] ?? '#',
            'span' => 'md:col-span-1 lg:col-span-1',
        ],
        [
            'key' => 'hostelworld',
            'title' => __('reservation.hostelworld.title'),
            'description' => __('reservation.hostelworld.description'),
            'cta' => __('reservation.hostelworld.cta'),
            'url' => $hostel['links']['hostelworld'] ?? '#',
            'span' => 'md:col-span-1 lg:col-span-1',
        ],
    ];
@endphp

<section id="reservasi" class="bg-bg-warm-sand py-14 md:py-16 lg:py-24">
    <div class="container-hostel space-y-8 md:space-y-12">
        <x-reveal :delay="0">
            <x-section-header
                :eyebrow="__('reservation.eyebrow')"
                :title="__('reservation.title')"
                :subtitle="__('reservation.subtitle')"
            />
        </x-reveal>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-5 lg:grid-cols-3 lg:gap-6">
            @foreach ($channels as $channel)
                <x-reveal
                    tag="article"
                    :delay="$loop->index * 150"
                    class="{{ $channel['span'] }} apple-hover-card flex h-full flex-col justify-between gap-6 rounded-[12px] border border-border-neutral/50 bg-bg-card px-6 py-8 hover:border-border-warm hover:shadow-[var(--shadow-card-hover)]"
                >
                    <div class="space-y-4">
                        <div class="flex size-12 items-center justify-center rounded-[10px] bg-brand-teal/[0.08] text-brand-teal">
                            @switch($channel['key'])
                                @case('whatsapp')
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-6">
                                        <path d="M21 11.5C21.0034 12.8199 20.6951 14.1219 20.1 15.3C19.3944 16.7117 18.3098 17.8992 16.9674 18.7293C15.6251 19.5594 14.0782 19.9994 12.5 20C11.1801 20.0034 9.87812 19.6951 8.7 19.1L3 21L4.9 15.3C4.30493 14.1219 3.99656 12.8199 4 11.5C4.00061 9.92176 4.44061 8.37485 5.27072 7.03255C6.10083 5.69025 7.28825 4.60557 8.7 3.9C9.87812 3.30493 11.1801 2.99656 12.5 3H13C15.0843 3.11499 17.053 3.99476 18.5291 5.47086C20.0052 6.94696 20.885 8.91565 21 11V11.5Z" />
                                    </svg>
                                    @break

                                @case('booking')
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-6">
                                        <path d="M8 3V7M16 3V7M4 11H20M4 7C4 6.46957 4.21071 5.96086 4.58579 5.58579C4.96086 5.21071 5.46957 5 6 5H18C18.5304 5 19.0391 5.21071 19.4142 5.58579C19.7893 5.96086 20 6.46957 20 7V19C20 19.5304 19.7893 20.0391 19.4142 20.4142C19.0391 20.7893 18.5304 21 18 21H6C5.46957 21 4.96086 20.7893 4.58579 20.4142C4.21071 20.0391 4 19.5304 4 19V7Z" />
                                    </svg>
                                    @break

                                @default
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-6">
                                        <path d="M12 21C13.1819 21 14.3522 20.7672 15.4442 20.3149C16.5361 19.8626 17.5282 19.1997 18.364 18.364C19.1997 17.5282 19.8626 16.5361 20.3149 15.4442C20.7672 14.3522 21 13.1819 21 12C21 10.8181 20.7672 9.64778 20.3149 8.55585C19.8626 7.46392 19.1997 6.47177 18.364 5.63604C17.5282 4.80031 16.5361 4.13738 15.4442 3.68508C14.3522 3.23279 13.1819 3 12 3M12 21C9.61305 21 7.32387 20.0518 5.63604 18.364C3.94821 16.6761 3 14.3869 3 12C3 9.61305 3.94821 7.32387 5.63604 5.63604C7.32387 3.94821 9.61305 3 12 3M12 21C13.4634 19.2563 14.4695 17.1946 14.951 15M12 21C10.5366 19.2563 9.53048 17.1946 9.04899 15M12 3C13.4634 4.74367 14.4695 6.80538 14.951 9M12 3C10.5366 4.74367 9.53048 6.80538 9.04899 9M3.6 9H9.04899M9.04899 9H14.951M9.04899 9C8.83419 9.97903 8.72381 10.9845 8.72381 12C8.72381 13.0155 8.83419 14.021 9.04899 15M14.951 9H20.4M14.951 9C15.1658 9.97903 15.2762 10.9845 15.2762 12C15.2762 13.0155 15.1658 14.021 14.951 15M3.6 15H9.04899M9.04899 15H14.951M14.951 15H20.4" />
                                    </svg>
                            @endswitch
                        </div>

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
                </x-reveal>
            @endforeach
        </div>
    </div>
</section>
