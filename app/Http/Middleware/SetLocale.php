<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Validate and apply the active application locale from route or default config.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var array<int, string> $supportedLocales */
        $supportedLocales = config('hostel.supported_locales', ['id', 'en']);
        $defaultLocale = (string) config('hostel.default_locale', 'en');
        $locale = (string) ($request->route('locale') ?? $defaultLocale);

        if (! in_array($locale, $supportedLocales, true)) {
            abort(404);
        }

        App::setLocale($locale);

        return $next($request);
    }
}
