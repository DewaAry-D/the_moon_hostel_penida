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

        const rect = this.$el.getBoundingClientRect();
        if (window.__moonLocaleSwitching && rect.top <= window.innerHeight * 0.9) {
            this.$el.style.transition = 'none';
            this.shown = true;
            this.settled = true;
            requestAnimationFrame(() => {
                this.$el.style.transition = '';
            });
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

const SUPPORTED_LOCALES = new Set(['id', 'en']);

/**
 * Persist chosen locale in localStorage when switching languages.
 */
window.setHostelLocalePreference = (locale) => {
    if (!SUPPORTED_LOCALES.has(locale)) {
        return;
    }

    try {
        localStorage.setItem('moon_hostel_locale', locale);
    } catch {
        // Ignore storage errors in restricted browsing contexts.
    }
};

/**
 * Validate that any locale navigation stays strictly same-origin on localized home or legal routes.
 */
const resolveSafeLocaleUrl = (rawUrl, expectedLocale = null) => {
    try {
        const parsed = new URL(rawUrl, window.location.origin);
        if (parsed.origin !== window.location.origin) {
            return null;
        }

        const match = parsed.pathname.match(/^\/(id|en)(?:\/(about|contact|terms|privacy))?$/);
        if (!match) {
            return null;
        }

        if (expectedLocale && match[1] !== expectedLocale) {
            return null;
        }

        return `${parsed.origin}${parsed.pathname}`;
    } catch {
        return null;
    }
};

let localeAbortController = null;

const syncHeadMetadata = (newDoc, fallbackLocale) => {
    document.documentElement.lang = newDoc.documentElement.lang || fallbackLocale;
    document.title = newDoc.title;

    const selectors = [
        'meta[name="description"]',
        'link[rel="canonical"]',
        'meta[property="og:title"]',
        'meta[property="og:description"]',
        'meta[property="og:url"]',
        'meta[property="og:locale"]',
        'meta[property="og:locale:alternate"]',
        'meta[name="twitter:title"]',
        'meta[name="twitter:description"]',
    ];

    selectors.forEach((selector) => {
        const current = document.head.querySelector(selector);
        const next = newDoc.head.querySelector(selector);
        if (current && next) {
            Array.from(next.attributes).forEach((attr) => {
                current.setAttribute(attr.name, attr.value);
            });
        }
    });

    document.head
        .querySelectorAll('script[type="application/ld+json"]')
        .forEach((node) => node.remove());

    newDoc.head
        .querySelectorAll('script[type="application/ld+json"]')
        .forEach((node) => {
            const clone = document.createElement('script');
            clone.type = 'application/ld+json';
            clone.textContent = node.textContent;
            document.head.appendChild(clone);
        });
};

const switchLocaleSmoothly = async (targetUrl, targetLocale, { pushHistory = true } = {}) => {
    const safeUrl = resolveSafeLocaleUrl(targetUrl, targetLocale);
    if (!safeUrl) {
        window.location.href = targetUrl;
        return;
    }

    if (localeAbortController) {
        localeAbortController.abort();
    }
    localeAbortController = new AbortController();

    const oldHeader = document.querySelector('header[data-site-header]') || document.querySelector('header');
    const oldMain = document.querySelector('main');
    const oldFooter = document.querySelector('footer#footer');
    const oldLightbox = document.querySelector('[data-lightbox-root]');

    if (!oldHeader || !oldMain || !oldFooter) {
        window.location.href = targetUrl;
        return;
    }

    const sections = Array.from(document.querySelectorAll('main section[id], footer[id]'));
    let activeSection = sections[0] || null;
    for (const section of sections) {
        if (section.getBoundingClientRect().top <= 140) {
            activeSection = section;
        }
    }

    const activeSectionId = activeSection ? activeSection.id : null;
    const anchorViewportTop = activeSection ? activeSection.getBoundingClientRect().top : 0;
    const fallbackScrollY = window.scrollY;

    const expandedFaq = document.querySelector('#faq button[aria-expanded="true"]');
    const savedFaqIndex = expandedFaq ? Number(expandedFaq.id.replace('faq-trigger-', '')) : null;
    const oldReviewTrack = document.querySelector('#reviews [x-ref="track"]');
    const savedReviewScrollLeft = oldReviewTrack ? oldReviewTrack.scrollLeft : 0;

    if (!prefersReducedMotion()) {
        oldMain.style.transition = 'opacity 140ms cubic-bezier(0.45, 0, 0.55, 1)';
        oldMain.style.opacity = '0.45';
    }

    try {
        const response = await fetch(safeUrl, {
            signal: localeAbortController.signal,
            headers: {
                'X-Requested-With': 'MoonHostelLocaleSwitch',
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const html = await response.text();
        const newDoc = new DOMParser().parseFromString(html, 'text/html');
        const newHeader = newDoc.querySelector('header[data-site-header]') || newDoc.querySelector('header');
        const newMain = newDoc.querySelector('main');
        const newFooter = newDoc.querySelector('footer#footer');
        const newLightbox = newDoc.querySelector('[data-lightbox-root]');

        if (!newHeader || !newMain || !newFooter) {
            throw new Error('Unexpected locale payload');
        }

        pendingReveals.clear();
        window.__moonLocaleSwitching = true;
        window.__moonFaqActiveIndex = Number.isFinite(savedFaqIndex) ? savedFaqIndex : null;

        if (!prefersReducedMotion()) {
            newMain.style.opacity = '0.45';
            newMain.style.transition = 'opacity 180ms cubic-bezier(0.45, 0, 0.55, 1)';
        }

        document.body.classList.remove('overflow-hidden');
        oldHeader.replaceWith(document.importNode(newHeader, true));
        oldMain.replaceWith(document.importNode(newMain, true));
        oldFooter.replaceWith(document.importNode(newFooter, true));
        if (oldLightbox && newLightbox) {
            oldLightbox.replaceWith(document.importNode(newLightbox, true));
        }

        syncHeadMetadata(newDoc, targetLocale);

        const prevScrollBehavior = document.documentElement.style.scrollBehavior;
        document.documentElement.style.scrollBehavior = 'auto';

        const targetSection = activeSectionId ? document.getElementById(activeSectionId) : null;
        if (targetSection) {
            const newSectionTop = targetSection.getBoundingClientRect().top + window.scrollY;
            window.scrollTo(0, Math.max(0, newSectionTop - anchorViewportTop));
        } else {
            window.scrollTo(0, fallbackScrollY);
        }

        const newReviewTrack = document.querySelector('#reviews [x-ref="track"]');
        if (newReviewTrack && savedReviewScrollLeft > 0) {
            newReviewTrack.scrollLeft = savedReviewScrollLeft;
        }

        document.documentElement.style.scrollBehavior = prevScrollBehavior;

        if (targetLocale) {
            window.setHostelLocalePreference(targetLocale);
        }

        if (pushHistory && history.pushState) {
            history.pushState({ locale: targetLocale }, '', safeUrl + window.location.hash);
        }

        const liveMain = document.querySelector('main');
        requestAnimationFrame(() => {
            if (liveMain) {
                liveMain.style.opacity = '1';
            }
            requestAnimationFrame(() => {
                window.__moonLocaleSwitching = false;
                delete window.__moonFaqActiveIndex;
                if (liveMain) {
                    liveMain.style.transition = '';
                    liveMain.style.opacity = '';
                }
            });
        });
    } catch (error) {
        if (error && error.name === 'AbortError') {
            return;
        }

        try {
            sessionStorage.setItem(
                SCROLL_RESTORE_KEY,
                JSON.stringify({
                    sectionId: activeSectionId,
                    offset: activeSection ? window.scrollY - activeSection.offsetTop : 0,
                    scrollY: window.scrollY,
                })
            );
        } catch {
            // Ignore storage errors.
        }
        window.location.href = safeUrl;
    }
};

window.addEventListener('popstate', () => {
    const pathMatch = window.location.pathname.match(/^\/(id|en)(?:\/(about|contact|terms|privacy))?$/);
    if (pathMatch) {
        switchLocaleSmoothly(window.location.href, pathMatch[1], { pushHistory: false });
        return;
    }

    if (['/', '/about', '/contact', '/terms', '/privacy'].includes(window.location.pathname)) {
        window.location.reload();
    }
});

/**
 * Seamlessly switch locales in place and handle smooth scrolling for in-page hash anchors.
 */
document.addEventListener('click', (event) => {
    const localeLink = event.target.closest('a[data-locale-switch]');
    if (localeLink) {
        const targetLocale = localeLink.getAttribute('data-locale-switch');
        if (targetLocale) {
            window.setHostelLocalePreference(targetLocale);
        }

        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
            return;
        }

        event.preventDefault();
        const currentLocale = document.documentElement.lang?.slice(0, 2);

        if (targetLocale && targetLocale === currentLocale && localeLink.getAttribute('aria-current') === 'true') {
            return;
        }

        switchLocaleSmoothly(localeLink.href, targetLocale);
        return;
    }

    const link = event.target.closest('a[href*="#"]');
    if (!link) {
        return;
    }

    let parsed;
    try {
        parsed = new URL(link.href, window.location.origin);
    } catch {
        return;
    }

    if (parsed.origin !== window.location.origin || !parsed.hash || parsed.hash === '#') {
        return;
    }

    if (parsed.pathname !== window.location.pathname) {
        return;
    }

    const target = document.querySelector(parsed.hash);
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
        history.replaceState(null, '', parsed.pathname + parsed.hash);
    }
});

restoreScrollAfterLocaleSwitch();

window.Alpine = Alpine;
Alpine.start();
