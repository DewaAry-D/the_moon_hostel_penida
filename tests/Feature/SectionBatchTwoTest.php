<?php

test('batch two sections render with alternating background rhythm on localized routes', function (string $locale) {
    $response = $this->get("/{$locale}");

    $response->assertOk()
        ->assertSee('<section id="rooftop" class="bg-bg-primary', false)
        ->assertSee('id="gallery"', false)
        ->assertSee('class="bg-bg-warm-sand', false)
        ->assertSee('<section id="reviews" class="bg-bg-primary', false);
})->with(['id', 'en']);

test('rooftop section renders lazy-loaded photo with subtle scale reveal', function (string $locale) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    preg_match('/<section id="rooftop".*?<\/section>/s', $html, $rooftopMatch);
    $rooftopHtml = $rooftopMatch[0] ?? '';

    expect($rooftopHtml)
        ->toContain('rooftop-sunset.webp')
        ->toContain('loading="lazy"')
        ->toContain('scale-[1.03]')
        ->toContain('width="1486"')
        ->toContain('height="991"');
})->with(['id', 'en']);

test('gallery renders six webp images wired to lightbox with apple hover motion', function (string $locale, string $expectedTitle) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    preg_match('/<section\s+id="gallery".*?<\/section>/s', $html, $galleryMatch);
    $galleryHtml = $galleryMatch[0] ?? '';

    expect($galleryHtml)
        ->toContain($expectedTitle)
        ->toContain('apple-hover-media')
        ->toContain('open-lightbox')
        ->toContain('loading="lazy"');

    for ($i = 1; $i <= 6; $i++) {
        expect($galleryHtml)->toContain(sprintf('gallery-0%d.webp', $i));
    }
})->with([
    'indonesian' => ['id', 'Suasana di The Moon Hostel Penida'],
    'english' => ['en', 'Inside The Moon Hostel Penida'],
]);

test('reviews section renders localized curated reviews, platform summary, and manual slider controls', function (string $locale, string $expectedQuoteSnippet, string $expectedHostelworldScore) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    preg_match('/<section id="reviews".*?<\/section>/s', $html, $reviewsMatch);
    $reviewsHtml = $reviewsMatch[0] ?? '';

    expect($reviewsHtml)
        ->toContain('Google Maps')
        ->toContain('Booking.com')
        ->toContain('Hostelworld')
        ->toContain($expectedHostelworldScore)
        ->toContain('snap-x snap-mandatory')
        ->toContain('apple-paddle-btn')
        ->toContain('apple-hover-card')
        ->toContain($expectedQuoteSnippet)
        ->not->toContain('/ 5')
        ->not->toContain('maps.google.com');

    preg_match_all('/<article\b[^>]*data-review-card/s', $reviewsHtml, $cardMatches);
    expect($cardMatches[0])->toHaveCount(6);
})->with([
    'indonesian' => [
        'id',
        'Ranjangnya sangat nyaman dengan tirai privasi, colokan listrik, dan lampu baca.',
        '9,8',
    ],
    'english' => [
        'en',
        'Beds were super comfy with privacy curtains, charging ports, and reading lights.',
        '9.8',
    ],
]);

test('localized pages emit valid lodging business and review json-ld schema', function (string $locale) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    preg_match_all('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s', $html, $matches);
    expect($matches[1] ?? [])->not->toBeEmpty();

    $schema = collect($matches[1])
        ->map(static fn (string $json): mixed => json_decode($json, true))
        ->first(static fn (mixed $item): bool => is_array($item) && ($item['@type'] ?? null) === ['Hostel', 'LodgingBusiness', 'LocalBusiness']);

    expect($schema)
        ->toBeArray()
        ->and($schema['@type'])->toBe(['Hostel', 'LodgingBusiness', 'LocalBusiness'])
        ->and($schema['telephone'])->toBe(config('hostel.telephone'))
        ->and($schema['email'])->toBe(config('hostel.email'))
        ->and($schema['priceRange'])->toBe(config('hostel.price_range'))
        ->and($schema['aggregateRating']['reviewCount'])->toBe(311)
        ->and($schema['review'])->toHaveCount(6);
})->with(['id', 'en']);
