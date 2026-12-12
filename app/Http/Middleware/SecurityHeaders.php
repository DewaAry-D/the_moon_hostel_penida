<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Apply per-request CSP nonces and baseline HTTP security headers.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        Vite::useCspNonce($nonce);

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=(), payment=(), usb=()'
        );
        $response->headers->set('Content-Security-Policy', $this->buildCspHeader($nonce));

        if (app()->isProduction() && $request->isSecure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        return $response;
    }

    /**
     * Build a measured Content-Security-Policy tailored for Vite, Alpine.js, self-hosted fonts, and Google Maps embeds.
     */
    private function buildCspHeader(string $nonce): string
    {
        $viteHttp = '';
        $viteWs = '';

        if (app()->isLocal() && Vite::isRunningHot()) {
            $viteHttp = ' http://[::1]:5173 http://localhost:5173 http://127.0.0.1:5173';
            $viteWs = ' ws://[::1]:5173 ws://localhost:5173 ws://127.0.0.1:5173';
        }

        $directives = [
            "default-src 'self'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
            "object-src 'none'",
            // Alpine.js standard build evaluates directive expressions via Function(), requiring 'unsafe-eval'.
            "script-src 'self' 'nonce-{$nonce}' 'unsafe-eval'{$viteHttp}",
            "style-src 'self' 'unsafe-inline'{$viteHttp}",
            "font-src 'self' data:{$viteHttp}",
            "img-src 'self' data: https://maps.gstatic.com https://maps.googleapis.com",
            "connect-src 'self'{$viteHttp}{$viteWs}",
            'frame-src https://www.google.com https://maps.google.com',
        ];

        return implode('; ', $directives);
    }
}
