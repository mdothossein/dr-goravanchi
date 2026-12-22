<?php

namespace App\Http\Middleware;

use App\Support\Url;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Password lock for the staging subdomain (STAGING_USER / STAGING_PASSWORD
 * in .env). Does nothing when the values are empty (production).
 *
 * Visitors get a small sign-in page (POST /_staging/); a correct login sets
 * a signed cookie for 30 days. HTTP Basic credentials are accepted too.
 * Every locked response is 401 + noindex + no-store, so it is never cached
 * or indexed.
 */
class StagingAuth
{
    public const COOKIE = 'staging_ok';

    public const PATH = '/_staging/';

    public function handle(Request $request, Closure $next): Response
    {
        $user = (string) config('site.staging_auth.user');
        $password = (string) config('site.staging_auth.password');

        if ($user === '' || $password === '') {
            return $next($request);
        }

        $token = hash_hmac('sha256', $user."\n".$password, (string) config('app.key'));

        if ($request->isMethod('POST') && $request->getPathInfo() === self::PATH) {
            // phone keyboards capitalise the first letter and add a trailing space
            $ok = hash_equals(mb_strtolower(trim($user)), mb_strtolower(trim((string) $request->input('user'))))
                && hash_equals(trim($password), trim((string) $request->input('password')));

            if (! $ok) {
                return $this->locked($request, failed: true);
            }

            // a full URL: redirect()->to() would strip the trailing slash from a bare path
            return redirect()->to(Url::base().$this->safeNext((string) $request->input('next')), 303)
                ->withCookie(new Cookie(self::COOKIE, $token, now()->addDays(30), '/', null, $request->isSecure(), true, false, Cookie::SAMESITE_LAX));
        }

        $cookieOk = hash_equals($token, (string) $request->cookies->get(self::COOKIE));
        $basicOk = hash_equals($user, (string) $request->getUser()) && hash_equals($password, (string) $request->getPassword());

        if ($cookieOk || $basicOk) {
            return $next($request);
        }

        return $this->locked($request);
    }

    private function locked(Request $request, bool $failed = false): Response
    {
        $next = $request->getPathInfo() === self::PATH ? (string) $request->input('next', '/') : $request->getRequestUri();
        $e = fn (string $s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

        $html = '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
            .'<meta name="robots" content="noindex, nofollow"><title>Staging</title><link rel="stylesheet" href="/css/app.css"></head>'
            .'<body class="staging-lock"><main class="staging-lock__box"><h1>Staging</h1>'
            .($failed ? '<p class="staging-lock__error">Wrong username or password.</p>' : '<p>new.dr-goravanchi.com is private. Please sign in.</p>')
            .'<form method="post" action="'.self::PATH.'">'
            .'<input type="hidden" name="next" value="'.$e($this->safeNext($next)).'">'
            .'<label>Username <input name="user" autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false" required></label>'
            .'<label>Password <input name="password" type="password" autocomplete="current-password" autocapitalize="none" autocorrect="off" spellcheck="false" required></label>'
            .'<button class="btn" type="submit">Sign in</button></form></main></body></html>';

        return response($html, 401, [
            'WWW-Authenticate' => 'FormBased',
            'X-Robots-Tag' => 'noindex, nofollow',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    /** Only a local path may follow the sign-in, never another site. */
    private function safeNext(string $next): string
    {
        return str_starts_with($next, '/') && ! str_starts_with($next, '//') && $next !== self::PATH ? $next : '/';
    }
}
