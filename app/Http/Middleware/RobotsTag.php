<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * X-Robots-Tag header.
 *
 * - `noindex` mode: for the admin panel and other private routes.
 * - When SEO_INDEXABLE=false (the staging subdomain) the whole site is
 *   noindex, so the staging copy can never enter Google's index and
 *   compete with the live site as duplicate content.
 */
class RobotsTag
{
    public function handle(Request $request, Closure $next, string $mode = 'auto'): Response
    {
        $response = $next($request);

        if ($mode === 'noindex' || ! config('site.indexable')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
