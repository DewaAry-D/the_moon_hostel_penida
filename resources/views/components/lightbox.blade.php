<div
    data-lightbox-root
    x-data="{
        isOpen: false,
        items: [],
        activeIndex: 0,
        touchStartX: null,
        lastFocused: null,
        get current() {
            return this.items[this.activeIndex] || { src: '', alt: '' };
        },
        open(detail) {
            this.items = Array.isArray(detail?.items) ? detail.items : [];
            if (this.items.length === 0) {
                return;
            }
            const idx = Number(detail?.index ?? 0);
            this.activeIndex = Number.isFinite(idx) ? Math.max(0, Math.min(idx, this.items.length - 1)) : 0;
            this.lastFocused = document.activeElement;
            this.isOpen = true;
            document.body.classList.add('overflow-hidden');
            this.$nextTick(() => {
                this.$refs.closeBtn?.focus();
            });
        },
        close() {
            if (!this.isOpen) {
                return;
            }
            this.isOpen = false;
            document.body.classList.remove('overflow-hidden');
            this.$nextTick(() => {
                this.lastFocused?.focus?.();
            });
        },
        prev() {
            if (this.items.length <= 1) {
                return;
            }
            this.activeIndex = (this.activeIndex - 1 + this.items.length) % this.items.length;
        },
        next() {
            if (this.items.length <= 1) {
                return;
            }
            this.activeIndex = (this.activeIndex + 1) % this.items.length;
        },
        onTouchStart(event) {
            this.touchStartX = event.changedTouches?.[0]?.clientX ?? null;
        },
        onTouchEnd(event) {
            if (this.touchStartX === null) {
                return;
            }
            const endX = event.changedTouches?.[0]?.clientX ?? this.touchStartX;
            const deltaX = endX - this.touchStartX;
            this.touchStartX = null;
            if (Math.abs(deltaX) >= 40) {
                deltaX > 0 ? this.prev() : this.next();
            }
        }
    }"
    @open-lightbox.window="open($event.detail)"
    @keydown.escape.window="close()"
    @keydown.arrow-left.window="isOpen && prev()"
    @keydown.arrow-right.window="isOpen && next()"
    x-show="isOpen"
    x-cloak
    x-transition:enter="transition-opacity duration-300 ease-out"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity duration-250 ease-in"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    role="dialog"
    aria-modal="true"
    aria-label="Gallery preview"
    @click.self="close()"
    @touchstart.passive="onTouchStart($event)"
    @touchend.passive="onTouchEnd($event)"
    class="fixed inset-0 z-50 flex items-center justify-center bg-[#242220]/85 p-4 backdrop-blur-sm md:p-8"
>
    <button
        x-ref="closeBtn"
        type="button"
        @click="close()"
        aria-label="Close lightbox"
        class="absolute right-4 top-4 z-10 inline-flex min-h-[44px] min-w-[44px] cursor-pointer items-center justify-center rounded-full border border-white/20 bg-[#242220]/60 text-white transition-colors duration-200 hover:bg-[#242220] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white md:right-6 md:top-6"
    >
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" class="size-5">
            <path d="M6 6l12 12" />
            <path d="M18 6l-12 12" />
        </svg>
    </button>

    <button
        x-show="items.length > 1"
        type="button"
        @click="prev()"
        aria-label="Previous image"
        class="absolute left-3 top-1/2 z-10 inline-flex min-h-[44px] min-w-[44px] -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-[#242220]/60 text-white transition-colors duration-200 hover:bg-[#242220] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white md:left-6"
    >
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-5">
            <path d="M15 6l-6 6 6 6" />
        </svg>
    </button>

    <figure
        x-show="isOpen"
        x-transition:enter="transition duration-[380ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
        x-transition:enter-start="opacity-0 scale-[0.92]"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition duration-[250ms] ease-in"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.95]"
        class="relative flex max-h-[88vh] max-w-5xl flex-col items-center gap-3"
    >
        <img
            :src="current.src"
            :alt="current.alt"
            class="max-h-[78vh] w-auto max-w-full rounded-[12px] object-contain shadow-2xl md:rounded-[16px]"
        >
        <figcaption class="flex items-center gap-3 text-center font-sans text-ui text-bg-primary/90">
            <span x-text="current.alt"></span>
            <span x-show="items.length > 1" class="text-bg-primary/65" x-text="`${activeIndex + 1} / ${items.length}`"></span>
        </figcaption>
    </figure>

    <button
        x-show="items.length > 1"
        type="button"
        @click="next()"
        aria-label="Next image"
        class="absolute right-3 top-1/2 z-10 inline-flex min-h-[44px] min-w-[44px] -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-[#242220]/60 text-white transition-colors duration-200 hover:bg-[#242220] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white md:right-6"
    >
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-5">
            <path d="M9 6l6 6-6 6" />
        </svg>
    </button>
</div>
