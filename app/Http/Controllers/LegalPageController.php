<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LegalPageController extends Controller
{
    /**
     * Render the Terms & House Rules page.
     */
    public function terms(): View
    {
        return $this->renderPage('terms');
    }

    /**
     * Render the Privacy Policy page.
     */
    public function privacy(): View
    {
        return $this->renderPage('privacy');
    }

    /**
     * Render a localized legal page using shared hostel metadata and design tokens.
     */
    private function renderPage(string $page): View
    {
        $locale = app()->getLocale();
        $defaultLocale = (string) config('hostel.default_locale', 'en');
        $canonicalLocale = request()->routeIs('terms.root', 'privacy.root') ? $defaultLocale : $locale;

        /** @var array<string, mixed> $hostelConfig */
        $hostelConfig = config('hostel');

        /** @var array<string, mixed> $legal */
        $legal = trans('legal', [], $locale);

        /** @var array<string, mixed> $pageContent */
        $pageContent = $legal[$page] ?? [];

        return view('pages.legal', [
            'locale' => $locale,
            'pageKey' => $page,
            'routeName' => $page,
            'hostel' => $hostelConfig,
            'legal' => $legal,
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
