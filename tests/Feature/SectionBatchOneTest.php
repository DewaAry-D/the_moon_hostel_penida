<?php

test('batch one sections render with alternating background rhythm on localized routes', function (string $locale) {
    $response = $this->get("/{$locale}");

    $response->assertOk()
        ->assertSee('<section id="home" class="bg-bg-primary', false)
        ->assertSee('<section id="about" class="bg-bg-warm-sand', false)
        ->assertSee('<section id="facilities" class="bg-brand-teal', false);
})->with(['id', 'en']);

test('document contains exactly one h1 heading and eager high-priority hero images', function (string $locale) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    expect(substr_count($html, '<h1'))->toBe(1);

    preg_match('/<section id="home".*?<\/section>/s', $html, $heroMatch);
    $heroHtml = $heroMatch[0] ?? '';

    expect($heroHtml)
        ->toContain('fetchpriority="high"')
        ->toContain('hostel-hero.webp')
        ->toContain('room-inset.webp')
        ->not->toContain('loading="lazy"');
})->with(['id', 'en']);

test('about section lazy loads authentic image and facilities renders six core amenities without earth cta buttons', function (string $locale, array $expectedTitles) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    preg_match('/<section id="about".*?<\/section>/s', $html, $aboutMatch);
    $aboutHtml = $aboutMatch[0] ?? '';

    expect($aboutHtml)
        ->toContain('common-area.webp')
        ->toContain('loading="lazy"');

    preg_match('/<section id="facilities".*?<\/section>/s', $html, $facilitiesMatch);
    $facilitiesHtml = $facilitiesMatch[0] ?? '';

    expect($facilitiesHtml)->not->toContain('bg-accent-earth');

    foreach ($expectedTitles as $title) {
        expect($facilitiesHtml)->toContain($title);
    }
})->with([
    'indonesian' => [
        'id',
        [
            'Kamar Mandi Air Panas',
            'Kopi &amp; Teh Gratis',
            'Loker Keamanan Pribadi',
            'AC &amp; Ruang Nyaman',
            'Wi-Fi Cepat',
            'Stopkontak &amp; Lampu Baca',
        ],
    ],
    'english' => [
        'en',
        [
            'Hot Water Showers',
            'Free Coffee &amp; Tea',
            'Personal Security Lockers',
            'Air Conditioning &amp; Comfort',
            'Fast Wi-Fi',
            'Power Outlet &amp; Reading Light',
        ],
    ],
]);
