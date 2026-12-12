<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Render the multilingual XML sitemap with hreflang alternates.
     */
    public function __invoke(): Response
    {
        /** @var array<int, string> $locales */
        $locales = config('hostel.supported_locales', ['id', 'en']);
        $defaultLocale = (string) config('hostel.default_locale', 'en');
        $lastModified = now()->toAtomString();

        $xml = view('sitemap', [
            'locales' => $locales,
            'defaultLocale' => $defaultLocale,
            'lastModified' => $lastModified,
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
