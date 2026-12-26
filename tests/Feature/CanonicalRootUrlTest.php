<?php

use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\URL;

beforeEach(function () {
    $this->originalEnv = $this->app['env'];
    $this->originalAppUrl = config('app.url');

    $this->app['env'] = 'production';
    config()->set('app.url', 'https://themoonhostelpenida.com/');

    (new AppServiceProvider($this->app))->boot();
});

afterEach(function () {
    URL::forceRootUrl(null);
    URL::forceScheme(null);

    $this->app['env'] = $this->originalEnv;
    config()->set('app.url', $this->originalAppUrl);
});

test('home routes force https non-www canonical, hreflang, og:url, and asset urls under www host', function (string $uri, string $canonicalLocale) {
    $response = $this->withHeaders([
        'Host' => 'www.themoonhostelpenida.com',
    ])->get($uri);

    $response->assertOk();
    $html = $response->getContent();

    $expectedCanonical = "https://themoonhostelpenida.com/{$canonicalLocale}";

    expect($html)
        ->toContain('<link rel="canonical" href="'.$expectedCanonical.'">')
        ->toContain('<link rel="alternate" hreflang="id" href="https://themoonhostelpenida.com/id">')
        ->toContain('<link rel="alternate" hreflang="en" href="https://themoonhostelpenida.com/en">')
        ->toContain('<link rel="alternate" hreflang="x-default" href="https://themoonhostelpenida.com/en">')
        ->toContain('<meta property="og:url" content="'.$expectedCanonical.'">')
        ->toContain('https://themoonhostelpenida.com/images/og-cover.webp')
        ->toContain('https://themoonhostelpenida.com/favicon.png')
        ->not->toContain('www.themoonhostelpenida.com')
        ->not->toContain('http://themoonhostelpenida.com');
})->with([
    'root' => ['/', 'en'],
    'english' => ['/en', 'en'],
    'indonesian' => ['/id', 'id'],
]);

test('sitemap xml forces https non-www urls under www host', function () {
    $response = $this->withHeaders([
        'Host' => 'www.themoonhostelpenida.com',
    ])->get('/sitemap.xml');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

    $content = $response->getContent();
    $xml = simplexml_load_string($content);

    expect($xml)->not->toBeFalse();
    expect($content)
        ->toContain('https://themoonhostelpenida.com/id')
        ->toContain('https://themoonhostelpenida.com/en')
        ->toContain('https://themoonhostelpenida.com/id/about')
        ->toContain('https://themoonhostelpenida.com/en/about')
        ->toContain('https://themoonhostelpenida.com/id/contact')
        ->toContain('https://themoonhostelpenida.com/en/contact')
        ->toContain('https://themoonhostelpenida.com/id/terms')
        ->toContain('https://themoonhostelpenida.com/en/terms')
        ->toContain('https://themoonhostelpenida.com/id/privacy')
        ->toContain('https://themoonhostelpenida.com/en/privacy')
        ->not->toContain('www.themoonhostelpenida.com')
        ->not->toContain('http://themoonhostelpenida.com');
});

test('localized info and legal pages force https non-www canonical, hreflang, and og:url under www host', function (string $locale, string $page) {
    $uri = "/{$locale}/{$page}";
    $response = $this->withHeaders([
        'Host' => 'www.themoonhostelpenida.com',
    ])->get($uri);

    $response->assertOk();
    $html = $response->getContent();

    $expectedCanonical = "https://themoonhostelpenida.com/{$locale}/{$page}";

    expect($html)
        ->toContain('<link rel="canonical" href="'.$expectedCanonical.'">')
        ->toContain('<link rel="alternate" hreflang="id" href="https://themoonhostelpenida.com/id/'.$page.'">')
        ->toContain('<link rel="alternate" hreflang="en" href="https://themoonhostelpenida.com/en/'.$page.'">')
        ->toContain('<link rel="alternate" hreflang="x-default" href="https://themoonhostelpenida.com/en/'.$page.'">')
        ->toContain('<meta property="og:url" content="'.$expectedCanonical.'">')
        ->not->toContain('www.themoonhostelpenida.com')
        ->not->toContain('http://themoonhostelpenida.com');
})->with([
    'en about' => ['en', 'about'],
    'id about' => ['id', 'about'],
    'en contact' => ['en', 'contact'],
    'id contact' => ['id', 'contact'],
    'en terms' => ['en', 'terms'],
    'id terms' => ['id', 'terms'],
    'en privacy' => ['en', 'privacy'],
    'id privacy' => ['id', 'privacy'],
]);
