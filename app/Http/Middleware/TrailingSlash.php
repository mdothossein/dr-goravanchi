<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Public pages live at URLs that end in "/", like WordPress
 * (/rhinoplasty/, /en/, /blog/gynecomastia-exercise/). A request without the
 * slash gets a 301 to the slashed URL, so only one version is ever indexed.
 *
 * Files such as /sitemap.xml and /robots.txt (last segment has a dot) are left alone.
 *
 * Never copy Laravel's default "Redirect Trailing Slashes" rule into
 * public/.htaccess: it does the opposite and would change every URL.
 */
class TrailingSlash
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethodSafe() && ($target = self::target($request))) {
            return redirect()->to($target, 301);
        }

        return $next($request);
    }

    public static function target(Request $request): ?string
    {
        $path = $request->getPathInfo();

        if ($path === '/' || str_ends_with($path, '/')) {
            return null;
        }

        $last = substr($path, strrpos($path, '/') + 1);

        if (str_contains($last, '.')) {
            return null;
        }

        $query = $request->getQueryString();

        return $request->getSchemeAndHttpHost().$request->getBaseUrl().$path.'/'.($query ? '?'.$query : '');
    }
}
