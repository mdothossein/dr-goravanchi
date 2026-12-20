<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * HTTP Basic password for the staging subdomain (STAGING_USER /
 * STAGING_PASSWORD in .env). A second lock next to cPanel "Directory
 * Privacy"; does nothing when the values are empty (production).
 */
class StagingAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = (string) config('site.staging_auth.user');
        $password = (string) config('site.staging_auth.password');

        if ($user === '' || $password === '') {
            return $next($request);
        }

        $ok = hash_equals($user, (string) $request->getUser())
            && hash_equals($password, (string) $request->getPassword());

        if (! $ok) {
            return response('Authentication required.', 401, [
                'WWW-Authenticate' => 'Basic realm="staging", charset="UTF-8"',
                'X-Robots-Tag' => 'noindex, nofollow',
                'Cache-Control' => 'no-store',
            ]);
        }

        return $next($request);
    }
}
