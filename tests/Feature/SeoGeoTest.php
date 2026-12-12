<?php

test('localized pages render all ten sections, metadata, and exactly one h1', function (string $locale) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    foreach (['home', 'about', 'facilities', 'rooftop', 'gallery', 'reviews', 'location', 'faq', 'reservasi', 'footer'] as $sectionId) {
        expect($html)->toContain("id=\"{$sectionId}\"");
    }

    expect(substr_count($html, '<h1'))->toBe(1);

    expect($html)
        ->toContain('<link rel="canonical" href="'.route('home', ['locale' => $locale]).'">')
        ->toContain('<link rel="alternate" hreflang="id" href="'.route('home', ['locale' => 'id']).'">')
        ->toContain('<link rel="alternate" hreflang="en" href="'.route('home', ['locale' => 'en']).'">')
        ->toContain('<link rel="alternate" hreflang="x-default" href="'.route('home', ['locale' => 'en']).'">')
        ->toContain('property="og:title"')
        ->toContain('property="og:description"')
        ->toContain('property="og:image"')
        ->toContain('name="twitter:card" content="summary_large_image"')
        ->toContain('cormorant-garamond-latin-600-normal')
        ->toContain('plus-jakarta-sans-latin-500-normal')
        ->not->toContain('Boska-Variable.woff2')
        ->not->toContain('Satoshi-Variable.woff2')
        ->not->toContain('<form')
        ->not->toContain('<input');
})->with(['id', 'en']);

test('localized pages emit valid lodging business and faqpage json-ld structured data', function (string $locale, string $expectedFirstFaq) {
    $html = $this->get("/{$locale}")->assertOk()->getContent();

    preg_match_all('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s', $html, $matches);
    expect($matches[1] ?? [])->toHaveCount(2);

    $lodging = json_decode($matches[1][0], true);
    $faqPage = json_decode($matches[1][1], true);

    expect($lodging)
        ->toBeArray()
        ->and($lodging['@type'])->toBe(['Hostel', 'LodgingBusiness'])
        ->and($lodging['geo']['@type'])->toBe('GeoCoordinates')
        ->and($lodging['aggregateRating']['ratingValue'])->toBe(4.8)
        ->and($lodging['aggregateRating']['reviewCount'])->toBe(311)
        ->and($lodging['review'])->toHaveCount(6);

    expect($faqPage)
        ->toBeArray()
        ->and($faqPage['@type'])->toBe('FAQPage')
        ->and($faqPage['mainEntity'])->toHaveCount(4)
        ->and($faqPage['mainEntity'][0]['name'])->toBe($expectedFirstFaq);
})->with([
    'indonesian' => ['id', 'Jam berapa waktu check-in, check-out, dan apakah tersedia penitipan bagasi?'],
    'english' => ['en', 'What are check-in/check-out times, and is luggage storage available?'],
]);

test('sitemap xml returns valid multilingual xml document with hreflang alternates', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

    $xml = simplexml_load_string($response->getContent());
    expect($xml)->not->toBeFalse();
    expect($response->getContent())
        ->toContain(route('home', ['locale' => 'id']))
        ->toContain(route('home', ['locale' => 'en']))
        ->toContain('hreflang="x-default"');
});

test('robots txt and llms txt exist with required crawl and geo directives', function () {
    $robotsPath = public_path('robots.txt');
    $llmsPath = public_path('llms.txt');

    expect(file_exists($robotsPath))->toBeTrue()
        ->and(file_exists($llmsPath))->toBeTrue();

    expect(file_get_contents($robotsPath))
        ->toContain('User-agent: *')
        ->toContain('Allow: /')
        ->toContain('Sitemap:');

    expect(file_get_contents($llmsPath))
        ->toContain('# The Moon Hostel Penida')
        ->toContain('WhatsApp Direct')
        ->toContain('Booking.com')
        ->toContain('Hostelworld')
        ->toContain('Nusa Penida, Bali');
});
