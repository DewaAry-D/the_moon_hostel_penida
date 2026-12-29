<?php

use Illuminate\Support\Facades\RateLimiter;

test('public routes return strict security headers and valid csp policy', function (string $uri) {
    $response = $this->get($uri)->assertOk();

    $response
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');

    $csp = (string) $response->headers->get('Content-Security-Policy');

    expect($csp)
        ->toContain("default-src 'self'")
        ->toContain("object-src 'none'")
        ->toContain("frame-ancestors 'self'")
        ->toContain("font-src 'self' data:")
        ->toContain('frame-src https://www.google.com https://maps.google.com')
        ->toMatch("/script-src 'self' 'nonce-[A-Za-z0-9+\/=]+' 'unsafe-eval'/")
        ->not->toMatch("/script-src[^;]*'unsafe-inline'/");
})->with(['/', '/id', '/en', '/about', '/contact', '/terms', '/privacy', '/id/about', '/en/contact', '/id/terms', '/en/privacy', '/sitemap.xml']);

test('root response uses a fresh per-request csp nonce on inline tags and avoids inline onclick handlers', function () {
    $first = $this->get('/')->assertOk();
    $second = $this->get('/')->assertOk();

    preg_match("/'nonce-([A-Za-z0-9+\/=]+)'/", (string) $first->headers->get('Content-Security-Policy'), $firstMatch);
    preg_match("/'nonce-([A-Za-z0-9+\/=]+)'/", (string) $second->headers->get('Content-Security-Policy'), $secondMatch);

    $firstNonce = $firstMatch[1] ?? '';
    $secondNonce = $secondMatch[1] ?? '';

    expect($firstNonce)->not->toBeEmpty()
        ->and($secondNonce)->not->toBeEmpty()
        ->and($firstNonce)->not->toBe($secondNonce);

    expect($first->getContent())
        ->toContain('<script nonce="'.$firstNonce.'">')
        ->toContain('<style nonce="'.$firstNonce.'">')
        ->not->toContain('onclick=');
});

test('hsts header is emitted only in production over https', function () {
    $httpResponse = $this->get('/id')->assertOk();
    expect($httpResponse->headers->has('Strict-Transport-Security'))->toBeFalse();

    $originalEnv = app()->environment();
    app()->instance('env', 'production');

    try {
        $httpsProdResponse = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'example.com',
            'X-Forwarded-Port' => '443',
        ])->get('/id')->assertOk();

        $httpsProdResponse->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    } finally {
        app()->instance('env', $originalEnv);
    }
});

test('json-ld blocks escape dangerous html script-closing sequences', function () {
    $html = view('home', [
        'locale' => 'en',
        'hostel' => config('hostel'),
        'facilities' => trans('hostel.facilities', [], 'en'),
        'galleryCaptions' => trans('hostel.gallery_captions', [], 'en'),
        'platformRatings' => trans('hostel.platform_ratings', [], 'en'),
        'nearbyPlaces' => trans('hostel.nearby', [], 'en'),
        'faqs' => trans('hostel.faqs', [], 'en'),
        'reviews' => trans('reviews', [], 'en'),
        'websiteSchema' => [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'The Moon Hostel Penida',
            'url' => 'https://themoonhostelpenida.com',
        ],
        'lodgingSchema' => [
            '@context' => 'https://schema.org',
            '@type' => 'Hostel',
            'name' => '</script><script>alert("xss")</script>',
        ],
        'faqSchema' => [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [],
        ],
    ])->render();

    expect($html)
        ->toContain('\u003C/script\u003E\u003Cscript\u003Ealert(\u0022xss\u0022)\u003C/script\u003E')
        ->not->toContain('</script><script>alert("xss")</script>');
});

test('external links include rel noopener noreferrer and maps iframe stays hardened', function () {
    $html = $this->get('/en')->assertOk()->getContent();

    preg_match_all('/<a\b[^>]*target="_blank"[^>]*>/i', $html, $blankAnchors);
    expect($blankAnchors[0])->not->toBeEmpty();

    foreach ($blankAnchors[0] as $anchorTag) {
        expect($anchorTag)->toContain('rel="noopener noreferrer"');
    }

    expect($html)
        ->toContain('src="'.e(config('hostel.links.google_maps_embed')).'"')
        ->toContain('referrerpolicy="no-referrer-when-downgrade"')
        ->toContain('loading="lazy"');
});

test('public routes enforce rate limiting against request floods', function () {
    RateLimiter::clear('public-web');

    for ($i = 0; $i < 120; $i++) {
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.42'])
            ->get('/id')
            ->assertOk();
    }

    $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.42'])
        ->get('/id')
        ->assertTooManyRequests();
});
