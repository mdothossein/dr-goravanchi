<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Security headers and a CSP with a per-request nonce. Inline <script> and
 * <style> tags work only with nonce="{{ csp_nonce() }}"; style="" attributes
 * are blocked. Runs inside CachePage, so a cached page keeps the CSP whose
 * nonce matches its HTML.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $nonce = csp_nonce();

        // hosts of the (temporary) mock-up videos, if any are configured
        $media = collect(config('site.mockup'))->filter()
            ->map(fn ($url) => parse_url($url, PHP_URL_SCHEME).'://'.parse_url($url, PHP_URL_HOST))
            ->unique()->implode(' ');

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'nonce-$nonce'",
            "style-src 'self' 'nonce-$nonce'",
            "img-src 'self' data: https:",
            trim("media-src 'self' $media"),
            "font-src 'self'",
            "connect-src 'self'",
            "frame-src 'self' https://www.google.com https://www.aparat.com https://www.youtube-nocookie.com",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
            "object-src 'none'",
        ]);

        $response->headers->set('Content-Security-Policy', $csp);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        return $response;
    }
}
