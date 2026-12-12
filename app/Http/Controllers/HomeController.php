<?php

namespace App\Http\Controllers;

use App\Support\HostelStructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Render the localized single-page hostel experience.
     */
    public function __invoke(Request $request, HostelStructuredData $structuredData): View
    {
        $locale = app()->getLocale();

        /** @var array<string, mixed> $hostelConfig */
        $hostelConfig = config('hostel');

        /** @var array<string, mixed> $hostelContent */
        $hostelContent = trans('hostel', [], $locale);

        /** @var array<int, array<string, mixed>> $reviews */
        $reviews = trans('reviews', [], $locale);

        /** @var array<int, array<string, mixed>> $facilities */
        $facilities = $hostelContent['facilities'] ?? [];

        /** @var array<int, array<string, string>> $faqs */
        $faqs = $hostelContent['faqs'] ?? [];

        return view('home', [
            'locale' => $locale,
            'hostel' => $hostelConfig,
            'facilities' => $facilities,
            'galleryCaptions' => $hostelContent['gallery_captions'] ?? [],
            'platformRatings' => $hostelContent['platform_ratings'] ?? [],
            'nearbyPlaces' => $hostelContent['nearby'] ?? [],
            'faqs' => $faqs,
            'reviews' => $reviews,
            'lodgingSchema' => $structuredData->lodgingSchema($locale, $hostelConfig, $facilities, $reviews),
            'faqSchema' => $structuredData->faqSchema($faqs),
        ]);
    }
}
