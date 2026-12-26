<?php

test('homepage serves html with vary accept and rfc 8288 discovery link header for standard browsers', function (string $uri, string $acceptHeader) {
    $response = $this->withHeaders([
        'Accept' => $acceptHeader,
    ])->get($uri);

    $response->assertOk()
        ->assertHeader('Vary', 'Accept')
        ->assertHeader(
            'Link',
            '</llms.txt>; rel="describedby"; type="text/markdown", </>; rel="alternate"; type="text/markdown"'
        );

    expect((string) $response->headers->get('Content-Type'))
        ->toContain('text/html');

    expect($response->getContent())
        ->toContain('<!DOCTYPE html>')
        ->toContain('application/ld+json');
})->with([
    'root browser accept' => ['/', 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8'],
    'en wildcard accept' => ['/en', '*/*'],
    'id html before markdown equal q' => ['/id', 'text/html, text/markdown'],
    'root higher q html' => ['/', 'text/html;q=1.0, text/markdown;q=0.9'],
    'root zero q markdown' => ['/', 'text/markdown;q=0, text/html;q=0.8'],
]);

test('homepage negotiates clean markdown when text/markdown is explicitly preferred', function (string $uri, string $acceptHeader, string $expectedSectionHeading, string $expectedTermsPath) {
    $response = $this->withHeaders([
        'Accept' => $acceptHeader,
    ])->get($uri);

    $response->assertOk()
        ->assertHeader('Content-Type', 'text/markdown; charset=utf-8')
        ->assertHeader('Vary', 'Accept')
        ->assertHeader(
            'Link',
            '</llms.txt>; rel="describedby"; type="text/markdown", </>; rel="alternate"; type="text/markdown"'
        );

    $markdown = $response->getContent();

    expect($markdown)
        ->toStartWith('# The Moon Hostel Nusa Penida')
        ->toContain($expectedSectionHeading)
        ->toContain('tel:'.preg_replace('/[^+\d]/', '', (string) config('hostel.telephone')))
        ->toContain('mailto:'.config('hostel.email'))
        ->toContain('https://wa.me/')
        ->toContain((string) config('hostel.links.booking_com'))
        ->toContain((string) config('hostel.links.hostelworld'))
        ->toContain('/about')
        ->toContain('/contact')
        ->toContain($expectedTermsPath)
        ->toContain('/privacy')
        ->not->toContain('<!DOCTYPE html>');
})->with([
    'root explicit markdown' => ['/', 'text/markdown', '## About Us', '/en/terms'],
    'en higher q markdown' => ['/en', 'text/markdown;q=1.0, text/html;q=0.8', '## Guest Reviews', '/en/terms'],
    'id explicit markdown' => ['/id', 'text/markdown, */*;q=0.5', '## Tentang Kami', '/id/terms'],
]);

test('dedicated about and contact pages render localized content, machine-readable contacts, and cross-page navbar links', function (string $uri, string $locale, string $expectedHeading, string $expectedBackAnchorPrefix, string $expectedRouteName) {
    $html = $this->get($uri)->assertOk()->getContent();

    expect(substr_count($html, '<h1'))->toBe(1);

    expect($html)
        ->toContain('<html lang="'.$locale.'"')
        ->toContain($expectedHeading)
        ->toContain('href="'.$expectedBackAnchorPrefix.'#about"')
        ->toContain('href="'.$expectedBackAnchorPrefix.'#facilities"')
        ->toContain('href="'.$expectedBackAnchorPrefix.'#faq"')
        ->toContain('href="'.$expectedBackAnchorPrefix.'#reservasi"')
        ->toContain('href="'.route($expectedRouteName, ['locale' => 'id']).'"')
        ->toContain('href="'.route($expectedRouteName, ['locale' => 'en']).'"')
        ->toContain('https://wa.me/')
        ->toContain('href="mailto:');

    if ($expectedRouteName === 'contact') {
        expect($html)
            ->toContain('href="tel:')
            ->toContain('https://wa.me/')
            ->toContain((string) config('hostel.links.booking_com'))
            ->toContain((string) config('hostel.links.hostelworld'))
            ->toContain(e((string) config('hostel.links.google_maps_embed')))
            ->toContain('loading="lazy"');
    }
})->with([
    'root about' => ['/about', 'en', 'A Warm, Spotless &amp; Calm Home Base in Batununggul, Nusa Penida', '/', 'about'],
    'root contact' => ['/contact', 'en', 'Get in Touch With The Moon Hostel Penida', '/', 'contact'],
    'id about' => ['/id/about', 'id', 'Tempat Singgah yang Hangat &amp; Tenang di Batununggul, Nusa Penida', '/id', 'about'],
    'en about' => ['/en/about', 'en', 'A Warm, Spotless &amp; Calm Home Base in Batununggul, Nusa Penida', '/en', 'about'],
    'id contact' => ['/id/contact', 'id', 'Hubungi The Moon Hostel Penida', '/id', 'contact'],
    'en contact' => ['/en/contact', 'en', 'Get in Touch With The Moon Hostel Penida', '/en', 'contact'],
]);

test('root homepage navbar uses root-prefixed anchors and footer links explicitly to info and legal pages', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)
        ->toContain('href="/#about"')
        ->toContain('href="/#facilities"')
        ->toContain('href="/#faq"')
        ->toContain('href="/#reservasi"')
        ->toContain('href="/about"')
        ->toContain('href="/contact"')
        ->toContain('href="/terms"')
        ->toContain('href="/privacy"');
});

test('fictitious mcp server card endpoint does not exist', function () {
    expect(file_exists(public_path('.well-known/mcp/server-card.json')))->toBeFalse();

    $this->get('/.well-known/mcp/server-card.json')->assertNotFound();
});
