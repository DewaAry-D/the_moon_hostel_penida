<?php

function extractElementHtml(string $html, string $pattern): string
{
    preg_match($pattern, $html, $match);

    return $match[0] ?? '';
}

function extractLocaleSwitchers(string $fragment): array
{
    preg_match_all('/<a\b[^>]*data-locale-switch="(id|en)"[^>]*>/i', $fragment, $matches);

    $result = ['id' => [], 'en' => []];

    foreach ($matches[0] ?? [] as $index => $tag) {
        $code = $matches[1][$index];
        preg_match('/href="([^"]+)"/i', $tag, $hrefMatch);
        preg_match('/hreflang="([^"]+)"/i', $tag, $hreflangMatch);

        $result[$code][] = [
            'href' => $hrefMatch[1] ?? null,
            'hreflang' => $hreflangMatch[1] ?? null,
            'active' => str_contains($tag, 'aria-current="true"'),
        ];
    }

    return $result;
}

test('navbar and footer locale switchers, active state, labels, and hrefs stay synchronized across all routes', function (string $uri, string $expectedLocale, string $switchRouteName, bool $isRootContext) {
    $html = $this->get($uri)->assertOk()->getContent();

    $headerHtml = extractElementHtml($html, '/<header\b[^>]*data-site-header[^>]*>.*?<\/header>/s');
    $footerHtml = extractElementHtml($html, '/<footer id="footer".*?<\/footer>/s');

    expect($headerHtml)->not->toBeEmpty()
        ->and($footerHtml)->not->toBeEmpty();

    $headerSwitchers = extractLocaleSwitchers($headerHtml);
    $footerSwitchers = extractLocaleSwitchers($footerHtml);

    // Navbar has desktop + mobile switchers (2 each), footer has 1 switcher.
    expect($headerSwitchers['id'])->toHaveCount(2)
        ->and($headerSwitchers['en'])->toHaveCount(2)
        ->and($footerSwitchers['id'])->toHaveCount(1)
        ->and($footerSwitchers['en'])->toHaveCount(1);

    $expectedIdHref = route($switchRouteName, ['locale' => 'id']);
    $expectedEnHref = route($switchRouteName, ['locale' => 'en']);

    foreach (['id' => $expectedIdHref, 'en' => $expectedEnHref] as $code => $expectedHref) {
        $shouldBeActive = $expectedLocale === $code;

        foreach ($headerSwitchers[$code] as $item) {
            expect($item['href'])->toBe($expectedHref)
                ->and($item['hreflang'])->toBe($code)
                ->and($item['active'])->toBe($shouldBeActive);
        }

        foreach ($footerSwitchers[$code] as $item) {
            expect($item['href'])->toBe($expectedHref)
                ->and($item['hreflang'])->toBe($code)
                ->and($item['active'])->toBe($shouldBeActive);
        }
    }

    // Labels in navbar and footer must strictly match active locale (no mixed ID/EN labels).
    $expectedLabels = $expectedLocale === 'id'
        ? [
            'nav_home' => 'Beranda',
            'nav_about' => 'Tentang Kami',
            'nav_facilities' => 'Fasilitas',
            'nav_book' => 'Pesan Sekarang',
            'footer_nav' => 'Navigasi',
            'footer_info' => 'Informasi',
            'footer_gallery' => 'Galeri',
            'footer_reviews' => 'Ulasan',
            'footer_terms' => 'Syarat &amp; Aturan Hostel',
            'footer_privacy' => 'Kebijakan Privasi',
        ]
        : [
            'nav_home' => 'Home',
            'nav_about' => 'About Us',
            'nav_facilities' => 'Facilities',
            'nav_book' => 'Book Now',
            'footer_nav' => 'Navigation',
            'footer_info' => 'Information',
            'footer_gallery' => 'Gallery',
            'footer_reviews' => 'Reviews',
            'footer_terms' => 'Terms &amp; House Rules',
            'footer_privacy' => 'Privacy Policy',
        ];

    $unexpectedLabels = $expectedLocale === 'id'
        ? ['About Us', 'Book Now', 'Navigation', 'Information', 'Privacy Policy']
        : ['Tentang Kami', 'Pesan Sekarang', 'Navigasi', 'Informasi', 'Kebijakan Privasi'];

    expect($headerHtml)
        ->toContain($expectedLabels['nav_home'])
        ->toContain($expectedLabels['nav_about'])
        ->toContain($expectedLabels['nav_facilities'])
        ->toContain($expectedLabels['nav_book']);

    expect($footerHtml)
        ->toContain($expectedLabels['footer_nav'])
        ->toContain($expectedLabels['footer_info'])
        ->toContain($expectedLabels['footer_gallery'])
        ->toContain($expectedLabels['footer_reviews'])
        ->toContain($expectedLabels['footer_terms'])
        ->toContain($expectedLabels['footer_privacy']);

    foreach ($unexpectedLabels as $wrongLabel) {
        expect($headerHtml)->not->toContain($wrongLabel);
        expect($footerHtml)->not->toContain($wrongLabel);
    }

    // Navigation links must use the active locale prefix on localized routes (not leaking to the other locale).
    if (! $isRootContext) {
        $otherLocale = $expectedLocale === 'id' ? 'en' : 'id';

        expect($headerHtml)
            ->toContain("href=\"/{$expectedLocale}#home\"")
            ->toContain("href=\"/{$expectedLocale}#about\"")
            ->toContain("href=\"/{$expectedLocale}#facilities\"")
            ->toContain("href=\"/{$expectedLocale}#faq\"")
            ->toContain("href=\"/{$expectedLocale}#reservasi\"")
            ->not->toContain("href=\"/{$otherLocale}#");

        expect($footerHtml)
            ->toContain("href=\"/{$expectedLocale}#home\"")
            ->toContain("href=\"/{$expectedLocale}#gallery\"")
            ->toContain("href=\"/{$expectedLocale}#reviews\"")
            ->toContain("href=\"/{$expectedLocale}/about\"")
            ->toContain("href=\"/{$expectedLocale}/contact\"")
            ->toContain("href=\"/{$expectedLocale}/terms\"")
            ->toContain("href=\"/{$expectedLocale}/privacy\"")
            ->not->toContain("href=\"/{$otherLocale}#");
    }
})->with([
    'root' => ['/', 'en', 'home', true],
    'en home' => ['/en', 'en', 'home', false],
    'id home' => ['/id', 'id', 'home', false],
    'en about' => ['/en/about', 'en', 'about', false],
    'id about' => ['/id/about', 'id', 'about', false],
    'en contact' => ['/en/contact', 'en', 'contact', false],
    'id contact' => ['/id/contact', 'id', 'contact', false],
    'en terms' => ['/en/terms', 'en', 'terms', false],
    'id terms' => ['/id/terms', 'id', 'terms', false],
    'en privacy' => ['/en/privacy', 'en', 'privacy', false],
    'id privacy' => ['/id/privacy', 'id', 'privacy', false],
]);
