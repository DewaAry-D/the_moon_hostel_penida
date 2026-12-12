<?php

test('root route serves default locale with canonical and hreflang tags', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('<html lang="en"', false)
        ->assertSee('<link rel="canonical" href="'.route('home', ['locale' => 'en']).'">', false)
        ->assertSee('<link rel="alternate" hreflang="id" href="'.route('home', ['locale' => 'id']).'">', false)
        ->assertSee('<link rel="alternate" hreflang="en" href="'.route('home', ['locale' => 'en']).'">', false)
        ->assertSee('<link rel="alternate" hreflang="x-default" href="'.route('home', ['locale' => 'en']).'">', false)
        ->assertSee('A Warm Stay for Your Nusa Penida Adventure.');
});

test('localized home routes render matching language content and canonical tags', function (string $locale, string $expectedHeadline, string $expectedCta) {
    $response = $this->get("/{$locale}");

    $response->assertOk()
        ->assertSee('<html lang="'.$locale.'"', false)
        ->assertSee('<link rel="canonical" href="'.route('home', ['locale' => $locale]).'">', false)
        ->assertSee($expectedHeadline)
        ->assertSee($expectedCta);
})->with([
    'indonesian' => ['id', 'Tempat Singgah yang Nyaman di Nusa Penida.', 'Pesan Sekarang'],
    'english' => ['en', 'A Warm Stay for Your Nusa Penida Adventure.', 'Book Now'],
]);

test('unsupported locale routes return not found', function (string $invalidLocale) {
    $this->get("/{$invalidLocale}")->assertNotFound();
})->with(['fr', 'jp', 'es', 'de']);

test('localized review and hostel dictionaries maintain balanced data across locales', function (string $locale) {
    $reviews = trans('reviews', [], $locale);
    $hostel = trans('hostel', [], $locale);

    expect($reviews)->toBeArray()->toHaveCount(6);
    expect(collect($reviews)->pluck('platform')->countBy()->all())->toBe([
        'Hostelworld' => 2,
        'Booking.com' => 2,
        'Google Maps' => 2,
    ]);

    expect($hostel['facilities'] ?? [])->toHaveCount(6);
    expect($hostel['faqs'] ?? [])->toHaveCount(4);
})->with(['id', 'en']);

test('trusted reverse proxy headers preserve https scheme and host for assets and links', function () {
    $response = $this->withHeaders([
        'X-Forwarded-Proto' => 'https',
        'X-Forwarded-Host' => 'demo.ngrok-free.app',
        'X-Forwarded-Port' => '443',
    ])->get('/id');

    $response->assertOk()
        ->assertSee('<link rel="canonical" href="https://demo.ngrok-free.app/id">', false)
        ->assertSee('https://demo.ngrok-free.app/build/assets/', false);
});
