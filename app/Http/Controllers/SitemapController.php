<?php

namespace App\Http\Controllers;

use FilesystemIterator;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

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
        $lastModified = Carbon::createFromTimestamp(
            $this->latestModifiedTimestamp([
                resource_path('views'),
                lang_path(),
            ]),
            'UTC'
        )->toAtomString();

        $xml = ltrim(view('sitemap', [
            'locales' => $locales,
            'defaultLocale' => $defaultLocale,
            'lastModified' => $lastModified,
        ])->render());

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * @param  array<int, string>  $directories
     */
    private function latestModifiedTimestamp(array $directories): int
    {
        $latest = 0;

        foreach ($directories as $directory) {
            if (! is_dir($directory)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $latest = max($latest, $file->getMTime());
                }
            }
        }

        return $latest > 0 ? $latest : (int) strtotime('2026-12-17T00:00:00Z');
    }
}
