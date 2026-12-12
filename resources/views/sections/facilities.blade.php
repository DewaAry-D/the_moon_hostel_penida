<section id="facilities" class="bg-brand-teal py-14 text-white md:py-16 lg:py-24">
    <div class="container-hostel space-y-8 md:space-y-12">
        <x-reveal>
            <x-section-header
                :eyebrow="__('facilities.eyebrow')"
                :title="__('facilities.title')"
                theme="dark"
            />
        </x-reveal>

        <div class="grid grid-cols-2 gap-4 md:gap-6 lg:grid-cols-3">
            @foreach ($facilities as $facility)
                <x-reveal
                    tag="article"
                    :delay="($loop->index + 1) * 150"
                    class="flex h-full flex-col items-start gap-3 rounded-[12px] border border-[#F2F0EF]/[0.18] bg-white/[0.08] p-4 transition-colors duration-300 hover:bg-white/[0.11] sm:p-5 md:gap-4 md:p-6"
                >
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-[10px] bg-[#F2F0EF]/[0.12] text-bg-primary md:size-12">
                        @switch($facility['icon'] ?? '')
                            @case('shower')
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-5 md:size-6">
                                    <path d="M4 12H20M8 12V7C8 5.93913 8.42143 4.92172 9.17157 4.17157C9.92172 3.42143 10.9391 3 12 3C13.0609 3 14.0783 3.42143 14.8284 4.17157C15.5786 4.92172 16 5.93913 16 7V12M9 17V19M12 16V19M15 17V19" />
                                </svg>
                                @break

                            @case('coffee')
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-5 md:size-6">
                                    <path d="M17 8H18C19.0609 8 20.0783 8.42143 20.8284 9.17157C21.5786 9.92172 22 10.9391 22 12C22 13.0609 21.5786 14.0783 20.8284 14.8284C20.0783 15.5786 19.0609 16 18 16H17M17 8H3V17C3 18.0609 3.42143 19.0783 4.17157 19.8284C4.92172 20.5786 5.93913 21 7 21H13C14.0609 21 15.0783 20.5786 15.8284 19.8284C16.5786 19.0783 17 18.0609 17 17V16M17 8V16M6 3V5M10 3V5M14 3V5" />
                                </svg>
                                @break

                            @case('locker')
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-5 md:size-6">
                                    <path d="M7 11V7C7 5.67392 7.52678 4.40215 8.46447 3.46447C9.40215 2.52678 10.6739 2 12 2C13.3261 2 14.5979 2.52678 15.5355 3.46447C16.4732 4.40215 17 5.67392 17 7V11M12 15V17M5 11H19C19.2652 11 19.5196 11.1054 19.7071 11.2929C19.8946 11.4804 20 11.7348 20 12V20C20 20.2652 19.8946 20.5196 19.7071 20.7071C19.5196 20.8946 19.2652 21 19 21H5C4.73478 21 4.48043 20.8946 4.29289 20.7071C4.10536 20.5196 4 20.2652 4 20V12C4 11.7348 4.10536 11.4804 4.29289 11.2929C4.48043 11.1054 4.73478 11 5 11Z" />
                                </svg>
                                @break

                            @case('ac')
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-5 md:size-6">
                                    <path d="M3 8H16C16.5933 8 17.1734 7.82405 17.6667 7.49441C18.1601 7.16476 18.5446 6.69623 18.7716 6.14805C18.9987 5.59987 19.0581 4.99667 18.9424 4.41473C18.8266 3.83279 18.5409 3.29824 18.1213 2.87868C17.7018 2.45912 17.1672 2.1734 16.5853 2.05764C16.0033 1.94189 15.4001 2.0013 14.8519 2.22836C14.3038 2.45542 13.8352 2.83994 13.5056 3.33329C13.1759 3.82664 13 4.40666 13 5M3 12H19C19.5933 12 20.1734 12.1759 20.6667 12.5056C21.1601 12.8352 21.5446 13.3038 21.7716 13.8519C21.9987 14.4001 22.0581 15.0033 21.9424 15.5853C21.8266 16.1672 21.5409 16.7018 21.1213 17.1213C20.7018 17.5409 20.1672 17.8266 19.5853 17.9424C19.0033 18.0581 18.4001 17.9987 17.8519 17.7716C17.3038 17.5446 16.8352 17.1601 16.5056 16.6667C16.1759 16.1734 16 15.5933 16 15M3 16H12" />
                                </svg>
                                @break

                            @case('wifi')
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-5 md:size-6">
                                    <path d="M5 12.55C6.97656 10.9037 9.46761 10.0021 12.04 10.0021C14.6124 10.0021 17.1034 10.9037 19.08 12.55M1.42 9C4.34242 6.42397 8.1043 5.00265 12 5.00265C15.8957 5.00265 19.6576 6.42397 22.58 9M8.53 16.11C9.5452 15.3887 10.7597 15.0013 12.005 15.0013C13.2503 15.0013 14.4648 15.3887 15.48 16.11M12 20H12.01" />
                                </svg>
                                @break

                            @default
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-5 md:size-6">
                                    <path d="M12 22V17M9 8V2M15 8V2M18 8V13C18 14.0609 17.5786 15.0783 16.8284 15.8284C16.0783 16.5786 15.0609 17 14 17H10C8.93913 17 7.92172 16.5786 7.17157 15.8284C6.42143 15.0783 6 14.0609 6 13V8H18Z" />
                                </svg>
                        @endswitch
                    </div>

                    <h3 class="font-display text-[20px] font-semibold leading-[1.25] tracking-[-0.01em] text-white sm:text-[24px] lg:text-h3">
                        {{ $facility['title'] ?? '' }}
                    </h3>

                    <p class="font-sans text-[14px] leading-[1.5] text-[#F2F0EF]/85 md:text-body">
                        {{ $facility['description'] ?? '' }}
                    </p>
                </x-reveal>
            @endforeach
        </div>
    </div>
</section>
