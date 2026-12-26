<?php

test('full page maintains strict alternating background rhythm from hero to footer without adjacent duplicates', function (string $locale) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    preg_match_all('/<(?:section|footer)\b[^>]*id="([^"]+)"[^>]*class="([^"]+)"/s', $html, $matches, PREG_SET_ORDER);

    $observed = [];
    foreach ($matches as $match) {
        $bg = match (true) {
            str_contains($match[2], 'bg-bg-primary') => 'primary',
            str_contains($match[2], 'bg-bg-warm-sand') => 'warm-sand',
            str_contains($match[2], 'bg-brand-teal') => 'brand-teal',
            default => 'unknown',
        };
        $observed[$match[1]] = $bg;
    }

    expect($observed)->toBe([
        'home' => 'primary',
        'about' => 'warm-sand',
        'facilities' => 'brand-teal',
        'rooftop' => 'primary',
        'gallery' => 'warm-sand',
        'reviews' => 'primary',
        'location' => 'warm-sand',
        'faq' => 'primary',
        'reservasi' => 'warm-sand',
        'footer' => 'brand-teal',
    ]);
})->with(['id', 'en']);

test('location section renders lazy map iframe, nearby distances, and external maps link', function (string $locale) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    preg_match('/<section id="location".*?<\/section>/s', $html, $match);
    $locationHtml = $match[0] ?? '';

    expect($locationHtml)
        ->toContain('<iframe')
        ->toContain('loading="lazy"')
        ->toContain('referrerpolicy="no-referrer-when-downgrade"')
        ->toContain('Sampalan')
        ->toContain('https://maps.app.goo.gl/MkaTnSvWPWTSB7H26')
        ->toContain('rel="noopener noreferrer"');
})->with(['id', 'en']);

test('faq section renders four answer-first localized accordion items', function (string $locale, string $expectedQuestion) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    preg_match('/<section id="faq".*?<\/section>/s', $html, $match);
    $faqHtml = $match[0] ?? '';

    expect($faqHtml)
        ->toContain($expectedQuestion)
        ->toContain('Nusa Penida, Bali');

    preg_match_all('/id="faq-trigger-\d+"/', $faqHtml, $triggers);
    expect($triggers[0])->toHaveCount(4);
})->with([
    'indonesian' => ['id', 'Jam berapa waktu check-in, check-out, dan apakah tersedia penitipan bagasi?'],
    'english' => ['en', 'What are check-in/check-out times, and is luggage storage available?'],
]);

test('reservation section provides three earth-accent booking channels and page has no direct booking forms', function (string $locale, array $expectedCtas) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    expect($html)
        ->not->toContain('<form')
        ->not->toContain('<input');

    preg_match('/<section id="reservasi".*?<\/section>/s', $html, $match);
    $reservationHtml = $match[0] ?? '';

    foreach ($expectedCtas as $cta) {
        expect($reservationHtml)->toContain($cta);
    }

    preg_match_all('/\bbg-accent-earth(?![-\w])/', $reservationHtml, $earthButtons);
    expect($earthButtons[0])->toHaveCount(3);

    preg_match_all('/target="_blank"\s+rel="noopener noreferrer"/', $reservationHtml, $externalTargets);
    expect($externalTargets[0])->toHaveCount(3);
})->with([
    'indonesian' => ['id', ['Chat via WhatsApp', 'Pesan di Booking.com', 'Pesan di Hostelworld']],
    'english' => ['en', ['Chat via WhatsApp', 'Book on Booking.com', 'Book on Hostelworld']],
]);

test('footer renders quick links including gallery and reviews, locale switcher, and zero earth cta buttons on teal', function (string $locale) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    preg_match('/<footer id="footer".*?<\/footer>/s', $html, $match);
    $footerHtml = $match[0] ?? '';

    expect($footerHtml)
        ->toContain('bg-brand-teal')
        ->toContain("href=\"/{$locale}#about\"")
        ->toContain("href=\"/{$locale}#gallery\"")
        ->toContain("href=\"/{$locale}#reviews\"")
        ->toContain("href=\"/{$locale}#reservasi\"")
        ->toContain((string) config('hostel.links.whatsapp'))
        ->toContain('href="mailto:')
        ->toContain((string) config('hostel.links.google_maps'))
        ->toContain('grid-cols-[18px_auto]')
        ->toContain('aria-hidden="true"')
        ->not->toContain('&middot;')
        ->toContain("/{$locale}/about")
        ->toContain("/{$locale}/contact")
        ->toContain("/{$locale}/terms")
        ->toContain("/{$locale}/privacy")
        ->toContain('data-locale-switch="id"')
        ->toContain('data-locale-switch="en"')
        ->toContain('@themoonhostelpenida')
        ->toContain('rel="noopener noreferrer"')
        ->not->toContain('bg-accent-earth');
})->with(['id', 'en']);
