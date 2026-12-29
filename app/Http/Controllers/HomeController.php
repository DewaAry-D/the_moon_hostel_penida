<?php

namespace App\Http\Controllers;

use App\Support\HostelMarkdownRenderer;
use App\Support\HostelStructuredData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class HomeController extends Controller
{
    private const DISCOVERY_LINK_HEADER = '</llms.txt>; rel="describedby"; type="text/markdown", </>; rel="alternate"; type="text/markdown"';

    /**
     * Render the localized single-page hostel experience as HTML or negotiated Markdown.
     */
    public function __invoke(
        Request $request,
        HostelStructuredData $structuredData,
        HostelMarkdownRenderer $markdownRenderer,
    ): Response {
        $locale = app()->getLocale();

        /** @var array<string, mixed> $hostelConfig */
        $hostelConfig = config('hostel');

        /** @var array<string, mixed> $hostelContent */
        $hostelContent = trans('hostel', [], $locale);

        /** @var array<int, array<string, mixed>> $reviews */
        $reviews = trans('reviews', [], $locale);

        if ($this->prefersMarkdown($request)) {
            $markdown = $markdownRenderer->render($locale, $hostelConfig, $hostelContent, $reviews);

            return response($markdown, 200, [
                'Content-Type' => 'text/markdown; charset=utf-8',
                'Vary' => 'Accept',
                'Link' => self::DISCOVERY_LINK_HEADER,
            ]);
        }

        /** @var array<int, array<string, mixed>> $facilities */
        $facilities = $hostelContent['facilities'] ?? [];

        /** @var array<int, array<string, string>> $faqs */
        $faqs = $hostelContent['faqs'] ?? [];

        return response()
            ->view('home', [
                'locale' => $locale,
                'hostel' => $hostelConfig,
                'facilities' => $facilities,
                'galleryCaptions' => $hostelContent['gallery_captions'] ?? [],
                'platformRatings' => $hostelContent['platform_ratings'] ?? [],
                'nearbyPlaces' => $hostelContent['nearby'] ?? [],
                'faqs' => $faqs,
                'reviews' => $reviews,
                'websiteSchema' => $structuredData->websiteSchema($hostelConfig),
                'lodgingSchema' => $structuredData->lodgingSchema($locale, $hostelConfig, $facilities, $reviews),
                'faqSchema' => $structuredData->faqSchema($faqs),
            ])
            ->withHeaders([
                'Vary' => 'Accept',
                'Link' => self::DISCOVERY_LINK_HEADER,
            ]);
    }

    /**
     * Determine whether the client explicitly prioritizes text/markdown over text/html.
     */
    private function prefersMarkdown(Request $request): bool
    {
        $acceptHeader = trim((string) $request->header('Accept', ''));
        if ($acceptHeader === '' || ! str_contains(strtolower($acceptHeader), 'text/markdown')) {
            return false;
        }

        $markdownQuality = null;
        $markdownPosition = null;
        $htmlQuality = 0.0;
        $htmlPosition = PHP_INT_MAX;

        foreach (explode(',', $acceptHeader) as $index => $rawRange) {
            $parts = array_map('trim', explode(';', strtolower($rawRange)));
            $mediaType = $parts[0] ?? '';
            if ($mediaType === '') {
                continue;
            }

            $quality = 1.0;
            foreach (array_slice($parts, 1) as $param) {
                if (str_starts_with($param, 'q=')) {
                    $quality = max(0.0, min(1.0, (float) substr($param, 2)));
                }
            }

            if ($mediaType === 'text/markdown') {
                if ($markdownQuality === null || $quality > $markdownQuality) {
                    $markdownQuality = $quality;
                    $markdownPosition = $index;
                }
            } elseif (in_array($mediaType, ['text/html', 'application/xhtml+xml'], true)) {
                if ($quality > $htmlQuality || ($quality === $htmlQuality && $index < $htmlPosition)) {
                    $htmlQuality = $quality;
                    $htmlPosition = $index;
                }
            }
        }

        if ($markdownQuality === null || $markdownQuality <= 0.0) {
            return false;
        }

        if ($markdownQuality > $htmlQuality) {
            return true;
        }

        return $markdownQuality === $htmlQuality && $markdownPosition < $htmlPosition;
    }
}
