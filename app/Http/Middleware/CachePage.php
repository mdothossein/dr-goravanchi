<?php

namespace App\Http\Middleware;

use App\Support\ContentVersion;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Full-page cache for public pages (from Medalik, on the "file" store so it
 * runs on shared cPanel hosting without Redis).
 *
 * The finished HTML is kept and served without touching the database or
 * Blade. The key carries the content version, so the moment anything is
 * saved every page is rebuilt on its next visit.
 *
 * Response headers that must match the body (CSP nonce, X-Robots-Tag, …)
 * are stored with it and replayed on a hit.
 */
class CachePage
{
    /** query parameters that change the page; anything else bypasses the cache */
    private const ALLOWED_QUERY = ['page'];

    private const KEPT_HEADERS = [
        'Content-Type',
        'Content-Security-Policy',
        'X-Robots-Tag',
        'X-Content-Type-Options',
        'Referrer-Policy',
        'X-Frame-Options',
        'Permissions-Policy',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->cacheable($request)) {
            return $next($request);
        }

        $store = ContentVersion::store();

        // scheme and host are part of the key: a page built for http:// must never be served on https://
        $key = 'page:'.ContentVersion::key(sha1($request->getSchemeAndHttpHost().$request->getPathInfo().'?'.$request->getQueryString()));

        if (is_array($hit = $store->get($key))) {
            return response($hit['body'], 200, $hit['headers'] + ['X-Page-Cache' => 'HIT'])
                ->setPublic()->setMaxAge(60)->setSharedMaxAge(120);
        }

        $response = $next($request);

        if ($this->storable($response)) {
            $headers = [];

            foreach (self::KEPT_HEADERS as $name) {
                if ($response->headers->has($name)) {
                    $headers[$name] = $response->headers->get($name);
                }
            }

            $store->put($key, ['body' => $response->getContent(), 'headers' => $headers], config('site.page_cache.ttl'));

            $response->headers->set('X-Page-Cache', 'MISS');
            $response->setPublic()->setMaxAge(60)->setSharedMaxAge(120);
        }

        return $response;
    }

    private function cacheable(Request $request): bool
    {
        if (! config('site.page_cache.enabled') || ! $request->isMethodCacheable()) {
            return false;
        }

        $extra = array_diff(array_keys($request->query()), self::ALLOWED_QUERY);
        $page = $request->query('page');

        return $extra === [] && ($page === null || ctype_digit((string) $page) && (int) $page <= 200);
    }

    private function storable(Response $response): bool
    {
        if ($response->getStatusCode() !== 200 || $response->getContent() === false || $response->headers->has('Set-Cookie')) {
            return false;
        }

        $type = (string) $response->headers->get('Content-Type');

        return str_contains($type, 'text/html') || str_contains($type, 'xml') || str_contains($type, 'text/plain');
    }
}
