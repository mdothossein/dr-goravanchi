<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Sets the app language from the route group: `locale:fa` or `locale:en`. */
class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale): Response
    {
        abort_unless(array_key_exists($locale, config('site.locales')), 404);

        app()->setLocale($locale);

        return $next($request);
    }
}
