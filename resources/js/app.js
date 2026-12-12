import Alpine from 'alpinejs';

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const SCROLL_RESTORE_KEY = 'moon_hostel_scroll_restore';

/**
 * Restore scroll position at the exact section when switching language (ID <-> EN)
 * before Alpine initializes reveal observers.
 */
const restoreScrollAfterLocaleSwitch = () => {
    try {
        const raw = sessionStorage.getItem(SCROLL_RESTORE_KEY);
        if (!raw) {
            return;
        }

        sessionStorage.removeItem(SCROLL_RESTORE_KEY);
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
        const state = JSON.parse(raw);

        let targetY = typeof state.scrollY === 'number' ? state.scrollY : 0;
        if (state.sectionId) {
            const section = document.getElementById(state.sectionId);
            if (section) {
                const offset = typeof state.offset === 'number' ? state.offset : 0;
                targetY = Math.max(0, section.offsetTop + offset);
            }
        }

        const previousBehavior = document.documentElement.style.scrollBehavior;
        document.documentElement.style.scrollBehavior = 'auto';
        window.scrollTo(0, targetY);
        requestAnimationFrame(() => {
            document.documentElement.style.scrollBehavior = previousBehavior;
        });
    } catch {
        // Ignore storage/parse errors.
    }
};

const pendingReveals = new Set();
let scrollCheckQueued = false;

const checkPendingReveals = () => {
    scrollCheckQueued = false;
    const triggerThreshold = window.innerHeight * 0.85;
    for (const item of Array.from(pendingReveals)) {
        if (item.el.getBoundingClientRect().top <= triggerThreshold) {
            item.trigger();
            pendingReveals.delete(item);
        }
    }
};

window.addEventListener(
    'scroll',
    () => {
        if (pendingReveals.size === 0 || scrollCheckQueued) {
            return;
        }
        scrollCheckQueued = true;
        requestAnimationFrame(checkPendingReveals);
    },
    { passive: true }
);

/**
 * Apple-style scroll reveal component (once, triggers when top crosses 85vh).
 * Matches audited StaggeredFadeIn behavior: 700ms move / 900ms opacity / 150ms stagger.
 */
Alpine.data('reveal', (delay = 0) => ({
    shown: prefersReducedMotion(),
    settled: prefersReducedMotion(),
    init() {
        if (this.shown) {
            return;
        }

        let triggered = false;
        const triggerReveal = () => {
            if (triggered) {
                return;
            }
            triggered = true;

            const activate = () => {
                this.shown = true;
                setTimeout(() => {
                    this.settled = true;
                }, 900);
            };

            if (delay > 0) {
                setTimeout(activate, delay);
            } else {
                requestAnimationFrame(activate);
            }
        };

        const rect = this.$el.getBoundingClientRect();
        if (rect.top <= window.innerHeight * 0.85) {
            triggerReveal();
            return;
        }

        const entryItem = { el: this.$el, trigger: triggerReveal };
        pendingReveals.add(entryItem);

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting && entry.boundingClientRect.top > window.innerHeight * 0.85) {
                        return;
                    }

                    pendingReveals.delete(entryItem);
                    triggerReveal();
                    observer.unobserve(entry.target);
                });
            },
            {
                rootMargin: '0px 0px -15% 0px',
                threshold: 0,
            }
        );

        observer.observe(this.$el);
    },
}));

/**
 * Persist chosen locale in localStorage when switching languages.
 */
window.setHostelLocalePreference = (locale) => {
    try {
        localStorage.setItem('moon_hostel_locale', locale);
    } catch {
        // Ignore storage errors in restricted browsing contexts.
    }
};

/**
 * Save active section & relative scroll offset before navigating to another locale,
 * and handle smooth scrolling for in-page hash anchors.
 */
document.addEventListener('click', (event) => {
    const localeLink = event.target.closest('a[data-locale-switch]');
    if (localeLink) {
        try {
            const sections = Array.from(document.querySelectorAll('main section[id], footer[id]'));
            let activeSection = sections[0] || null;

            for (const section of sections) {
                if (section.getBoundingClientRect().top <= 140) {
                    activeSection = section;
                }
            }

            const payload = {
                sectionId: activeSection ? activeSection.id : null,
                offset: activeSection ? window.scrollY - activeSection.offsetTop : 0,
                scrollY: window.scrollY,
            };

            sessionStorage.setItem(SCROLL_RESTORE_KEY, JSON.stringify(payload));
        } catch {
            // Ignore storage errors.
        }
        return;
    }

    const link = event.target.closest('a[href^="#"]');
    if (!link) {
        return;
    }

    const hash = link.getAttribute('href');
    if (!hash || hash === '#') {
        return;
    }

    const target = document.querySelector(hash);
    if (!target) {
        return;
    }

    event.preventDefault();

    const navbarOffset = 72;
    const targetTop =
        target.getBoundingClientRect().top + window.scrollY - navbarOffset;

    window.scrollTo({
        top: Math.max(0, targetTop),
        behavior: prefersReducedMotion() ? 'auto' : 'smooth',
    });

    if (history.replaceState) {
        history.replaceState(null, '', hash);
    }
});

restoreScrollAfterLocaleSwitch();

window.Alpine = Alpine;
Alpine.start();
