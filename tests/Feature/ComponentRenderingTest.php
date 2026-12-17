<?php

use Illuminate\Support\Facades\Blade;

test('reusable button renders as anchor or button with earth accent and 44px minimum target', function () {
    $anchorHtml = Blade::render('<x-button href="#reservasi">Book Now</x-button>');
    $buttonHtml = Blade::render('<x-button type="submit" :arrow="false">Submit</x-button>');

    expect($anchorHtml)
        ->toContain('<a href="#reservasi"')
        ->toContain('bg-accent-earth')
        ->toContain('min-h-[44px]')
        ->toContain('Book Now');

    expect($buttonHtml)
        ->toContain('<button type="submit"')
        ->toContain('bg-accent-earth')
        ->toContain('Submit');
});

test('reveal component configures intersection observer delay and reduced-motion classes', function () {
    $html = Blade::render('<x-reveal :delay="150" :scale="true" tag="article"><p>Card</p></x-reveal>');

    expect($html)
        ->toContain('<article')
        ->toContain('x-data="reveal(150)"')
        ->toContain('apple-reveal')
        ->toContain('motion-reduce:transition-none')
        ->toContain('scale-[1.03]')
        ->toContain('<p>Card</p>');
});

test('navbar component renders localized links, language switcher, and accessible mobile drawer', function () {
    app()->setLocale('id');
    $html = Blade::render('<x-navbar locale="id" />');

    expect($html)
        ->toContain('href="/id#home"')
        ->toContain('Beranda')
        ->toContain('Tentang Kami')
        ->toContain('Fasilitas')
        ->toContain('FAQ')
        ->toContain('href="/id#reservasi"')
        ->toContain('Pesan Sekarang')
        ->toContain('id="mobile-nav-drawer"')
        ->toContain('aria-controls="mobile-nav-drawer"');
});

test('lightbox component supports keyboard escape, arrow navigation, and backdrop close', function () {
    $html = Blade::render('<x-lightbox />');

    expect($html)
        ->toContain('@open-lightbox.window')
        ->toContain('@keydown.escape.window="close()"')
        ->toContain('@keydown.arrow-left.window')
        ->toContain('@keydown.arrow-right.window')
        ->toContain('@click.self="close()"')
        ->toContain('role="dialog"');
});

test('review slider renders manual scroll-snap track and prev/next controls without auto-slide', function () {
    $reviews = trans('reviews', [], 'en');
    $html = Blade::render('<x-review-slider :reviews="$reviews" eyebrow="Stories" title="Reviews" rating-value="4.8" summary="verified" />', [
        'reviews' => $reviews,
    ]);

    expect($html)
        ->toContain('snap-x snap-mandatory')
        ->toContain('data-review-card')
        ->toContain('aria-label="Previous review"')
        ->toContain('aria-label="Next review"')
        ->toContain('Aidan J.');
});

test('accordion component renders accessible aria triggers and regions', function () {
    $faqs = trans('hostel.faqs', [], 'id');
    $html = Blade::render('<x-accordion :items="$faqs" />', [
        'faqs' => $faqs,
    ]);

    expect($html)
        ->toContain('id="faq-trigger-0"')
        ->toContain('id="faq-panel-0"')
        ->toContain('aria-controls="faq-panel-0"')
        ->toContain('role="region"')
        ->toContain('14.00 WITA');
});

test('section header supports light and dark themes', function () {
    $lightHtml = Blade::render('<x-section-header eyebrow="Gallery" title="Inside" subtitle="Light" />');
    $darkHtml = Blade::render('<x-section-header eyebrow="Facilities" title="Rest" subtitle="Dark" theme="dark" />');

    expect($lightHtml)->toContain('text-text-primary')->toContain('text-brand-teal');
    expect($darkHtml)->toContain('text-white')->toContain('text-bg-primary/85');
});
