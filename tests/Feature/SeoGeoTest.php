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
        ->and($lodging['@type'])->toBe(['Hostel', 'LodgingBusiness', 'LocalBusiness'])
        ->and($lodging['telephone'])->toBe(config('hostel.telephone'))
        ->and($lodging['email'])->toBe(config('hostel.email'))
        ->and($lodging['priceRange'])->toBe(config('hostel.price_range'))
        ->and($lodging['address']['@type'])->toBe('PostalAddress')
        ->and($lodging['geo']['@type'])->toBe('GeoCoordinates')
        ->and($lodging['sameAs'])->toHaveCount(4)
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
        ->toContain(route('about', ['locale' => 'id']))
        ->toContain(route('about', ['locale' => 'en']))
        ->toContain(route('contact', ['locale' => 'id']))
        ->toContain(route('contact', ['locale' => 'en']))
        ->toContain(route('terms', ['locale' => 'id']))
        ->toContain(route('terms', ['locale' => 'en']))
        ->toContain(route('privacy', ['locale' => 'id']))
        ->toContain(route('privacy', ['locale' => 'en']))
        ->toContain('hreflang="x-default"');
});

test('robots txt and llms txt exist with required crawl and geo directives', function () {
    $robotsPath = public_path('robots.txt');
    $llmsPath = public_path('llms.txt');

    expect(file_exists($robotsPath))->toBeTrue()
        ->and(file_exists($llmsPath))->toBeTrue();

    expect(file_get_contents($robotsPath))
        ->toContain('User-agent: *')
        ->toContain('Content-Signal: search=yes, ai-input=yes, ai-train=no')
        ->toContain('Allow: /')
        ->toContain('Sitemap: https://themoonhostelpenida.com/sitemap.xml');

    expect(file_get_contents($llmsPath))
        ->toStartWith('# The Moon Hostel Nusa Penida')
        ->toContain("\n> ")
        ->toContain('https://themoonhostelpenida.com/about')
        ->toContain('https://themoonhostelpenida.com/contact')
        ->toContain('https://themoonhostelpenida.com/terms')
        ->toContain('https://themoonhostelpenida.com/privacy')
        ->toContain('WhatsApp Direct')
        ->toContain('Booking.com')
        ->toContain('Hostelworld')
        ->toContain('Nusa Penida, Bali');
});

test('legal pages render localized content, canonicals, and return links to homepage sections', function (string $uri, string $locale, string $expectedHeading, string $canonicalRoute) {
    $response = $this->get($uri)->assertOk();
    $html = $response->getContent();

    expect(substr_count($html, '<h1'))->toBe(1);

    expect($html)
        ->toContain('<html lang="'.$locale.'"')
        ->toContain($expectedHeading)
        ->toContain('<link rel="canonical" href="'.route($canonicalRoute, ['locale' => $locale === 'en' && str_starts_with($uri, '/'.$locale) ? 'en' : ($locale === 'id' ? 'id' : 'en')]).'">')
        ->toContain('href="'.route($canonicalRoute, ['locale' => 'id']).'"')
        ->toContain('href="'.route($canonicalRoute, ['locale' => 'en']).'"')
        ->toContain(route('home', ['locale' => $locale]).'#reservasi')
        ->toContain('https://wa.me/')
        ->toContain('href="mailto:');
})->with([
    'root terms' => ['/terms', 'en', 'Terms, Conditions &amp; House Rules', 'terms'],
    'root privacy' => ['/privacy', 'en', 'Website Privacy Policy', 'privacy'],
    'indonesian terms' => ['/id/terms', 'id', 'Syarat, Ketentuan, &amp; Aturan Menginap', 'terms'],
    'english terms' => ['/en/terms', 'en', 'Terms, Conditions &amp; House Rules', 'terms'],
    'indonesian privacy' => ['/id/privacy', 'id', 'Kebijakan Privasi Situs Web', 'privacy'],
    'english privacy' => ['/en/privacy', 'en', 'Website Privacy Policy', 'privacy'],
]);
