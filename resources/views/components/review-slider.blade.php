@props([
    'reviews' => [],
    'eyebrow' => null,
    'title' => null,
    'ratingValue' => null,
    'summary' => null,
    'platforms' => [],
])

<div
    x-data="{
        canPrev: false,
        canNext: true,
        isAnimating: false,
        init() {
            this.$nextTick(() => this.syncButtons());
        },
        syncButtons() {
            const track = this.$refs.track;
            if (!track) {
                return;
            }
            const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
            this.canPrev = track.scrollLeft > 4;
            this.canNext = track.scrollLeft < maxScroll - 4;
        },
        stepSize() {
            const track = this.$refs.track;
            const firstCard = track?.querySelector('[data-review-card]');
            if (!track || !firstCard) {
                return 360;
            }
            const style = window.getComputedStyle(track);
            const gap = parseFloat(style.columnGap || style.gap || '24') || 24;
            return firstCard.getBoundingClientRect().width + gap;
        },
        scrollByCard(direction) {
            const track = this.$refs.track;
            if (!track || this.isAnimating) {
                return;
            }

            const delta = this.stepSize() * direction;
            const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
            const targetLeft = Math.max(0, Math.min(maxScroll, track.scrollLeft + delta));

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                track.scrollLeft = targetLeft;
                this.syncButtons();
                return;
            }

            const startLeft = track.scrollLeft;
            const distance = targetLeft - startLeft;
            if (Math.abs(distance) < 1) {
                this.syncButtons();
                return;
            }

            const duration = 500;
            const startTime = performance.now();
            const easeInOutQuad = (t) => (t < 0.5 ? 2 * t * t : (4 - 2 * t) * t - 1);

            const prevSnapType = track.style.scrollSnapType;
            track.style.scrollSnapType = 'none';
            this.isAnimating = true;

            const step = (now) => {
                const elapsed = now - startTime;
                const progress = Math.min(1, elapsed / duration);
                track.scrollLeft = startLeft + distance * easeInOutQuad(progress);

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    track.style.scrollSnapType = prevSnapType;
                    this.isAnimating = false;
                    this.syncButtons();
                }
            };

            requestAnimationFrame(step);
        }
    }"
    @resize.window.debounce.150ms="syncButtons()"
    {{ $attributes->merge(['class' => 'space-y-8 md:space-y-12']) }}
>
    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
        <div>
            @if ($eyebrow)
                <p class="font-sans text-eyebrow font-semibold uppercase tracking-[0.08em] text-brand-teal">
                    {{ $eyebrow }}
                </p>
            @endif

            @if ($title)
                <h2 class="mt-3 font-display text-[28px] font-semibold leading-[1.15] tracking-[-0.015em] text-text-primary lg:text-h2">
                    {{ $title }}
                </h2>
            @endif

            @if ($ratingValue || $summary)
                <p class="mt-3 flex flex-wrap items-center gap-2 font-sans text-body text-text-secondary">
                    @if ($ratingValue)
                        <span class="inline-flex items-center gap-1.5 font-semibold text-text-primary">
                            <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" class="size-4 text-accent-earth">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 0 0 .95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.447a1 1 0 0 0-.364 1.118l1.286 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.447a1 1 0 0 0-1.176 0l-3.367 2.447c-.784.57-1.838-.197-1.539-1.118l1.285-3.957a1 1 0 0 0-.363-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 0 0 .95-.69l1.286-3.957Z" />
                            </svg>
                            <span>{{ $ratingValue }} / 5</span>
                        </span>
                    @endif
                    @if ($summary)
                        <span>{{ $summary }}</span>
                    @endif
                </p>
            @endif
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 lg:justify-end">
            @if (! empty($platforms))
                <div class="flex flex-wrap items-center gap-2.5 md:gap-3">
                    @foreach ($platforms as $platform)
                        <div class="inline-flex items-center gap-2 rounded-[8px] border border-border-neutral/50 bg-bg-card px-3.5 py-2 text-ui">
                            <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" class="size-4 shrink-0 text-accent-earth">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 0 0 .95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.447a1 1 0 0 0-.364 1.118l1.286 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.447a1 1 0 0 0-1.176 0l-3.367 2.447c-.784.57-1.838-.197-1.539-1.118l1.285-3.957a1 1 0 0 0-.363-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 0 0 .95-.69l1.286-3.957Z" />
                            </svg>
                            <span class="font-semibold text-text-primary">{{ $platform['score'] ?? '' }}</span>
                            <span class="font-medium text-text-secondary">{{ $platform['name'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="flex items-center gap-2.5">
                <button
                    type="button"
                    @click="scrollByCard(-1)"
                    :disabled="!canPrev"
                    aria-label="{{ __('reviews.prev') }}"
                    class="apple-paddle-btn inline-flex size-[44px] cursor-pointer items-center justify-center rounded-full border border-border-neutral/60 bg-bg-card text-text-primary hover:border-text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth"
                >
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                        <path d="M12.5 5l-5 5 5 5" />
                    </svg>
                </button>

                <button
                    type="button"
                    @click="scrollByCard(1)"
                    :disabled="!canNext"
                    aria-label="{{ __('reviews.next') }}"
                    class="apple-paddle-btn inline-flex size-[44px] cursor-pointer items-center justify-center rounded-full border border-border-neutral/60 bg-bg-card text-text-primary hover:border-text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth"
                >
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                        <path d="M7.5 5l5 5-5 5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div
        x-ref="track"
        @scroll.passive="syncButtons()"
        role="region"
        aria-label="{{ $title ?? 'Guest reviews' }}"
        class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2 md:gap-6"
    >
        @foreach ($reviews as $review)
            <article
                data-review-card
                tabindex="0"
                class="apple-hover-card flex h-auto w-[85%] shrink-0 snap-start flex-col justify-between gap-5 rounded-[12px] border border-border-neutral/50 bg-bg-card p-6 hover:border-border-warm hover:shadow-[var(--shadow-card-hover)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth md:w-[calc((100%-24px)/2.18)] lg:w-[calc((100%-48px)/3.18)]"
            >
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-1 text-accent-earth" role="img" aria-label="{{ ($review['rating'] ?? 5) }} out of 5 stars">
                            @for ($star = 0; $star < (int) ($review['rating'] ?? 5); $star++)
                                <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" class="size-4">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 0 0 .95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.447a1 1 0 0 0-.364 1.118l1.286 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.447a1 1 0 0 0-1.176 0l-3.367 2.447c-.784.57-1.838-.197-1.539-1.118l1.285-3.957a1 1 0 0 0-.363-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 0 0 .95-.69l1.286-3.957Z" />
                                </svg>
                            @endfor
                        </div>

                        <span class="font-sans text-ui font-medium tracking-[0.01em] text-text-secondary">
                            {{ $review['platform'] ?? 'Google' }}
                        </span>
                    </div>

                    <blockquote class="font-sans text-body leading-[1.5] text-text-primary">
                        “{{ $review['quote'] ?? '' }}”
                    </blockquote>
                </div>

                <footer class="font-sans text-ui font-medium tracking-[0.01em] text-text-secondary">
                    {{ $review['author'] ?? '' }}
                    @if (! empty($review['country']))
                        <span aria-hidden="true"> &bull; </span>{{ $review['country'] }}
                    @endif
                </footer>
            </article>
        @endforeach
    </div>
</div>
