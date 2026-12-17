<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class InfoPageController extends Controller
{
    /**
     * Render the dedicated About Us page.
     */
    public function about(): View
    {
        return $this->renderPage('about');
    }

    /**
     * Render the dedicated Contact & Booking Channels page.
     */
    public function contact(): View
    {
        return $this->renderPage('contact');
    }

    /**
     * Render a localized informational page aligned with design.md tokens.
     */
    private function renderPage(string $page): View
    {
        $locale = app()->getLocale();
        $defaultLocale = (string) config('hostel.default_locale', 'en');
        $canonicalLocale = request()->routeIs('about.root', 'contact.root') ? $defaultLocale : $locale;

        /** @var array<string, mixed> $hostelConfig */
        $hostelConfig = config('hostel');

        /** @var array<string, mixed> $hostelContent */
        $hostelContent = trans('hostel', [], $locale);

        /** @var array<string, mixed> $pages */
        $pages = trans('pages', [], $locale);

        /** @var array<string, mixed> $pageContent */
        $pageContent = $pages[$page] ?? [];

        return view('pages.'.$page, [
            'locale' => $locale,
            'routeName' => $page,
            'hostel' => $hostelConfig,
            'facilities' => $hostelContent['facilities'] ?? [],
            'nearbyPlaces' => $hostelContent['nearby'] ?? [],
            'pages' => $pages,
            'pageContent' => $pageContent,
            'title' => (string) ($pageContent['seo_title'] ?? ''),
            'description' => (string) ($pageContent['seo_description'] ?? ''),
            'canonicalUrl' => route($page, ['locale' => $canonicalLocale]),
            'alternateUrls' => [
                'id' => route($page, ['locale' => 'id']),
                'en' => route($page, ['locale' => 'en']),
                'x-default' => route($page, ['locale' => $defaultLocale]),
            ],
        ]);
    }
}
