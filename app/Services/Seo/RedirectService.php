<?php

namespace App\Services\Seo;

use App\Models\Redirect;
use App\Support\Url;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * 301 redirects and 410 gone (from 30niz).
 *
 * - from_path is stored decoded and without trailing slash, so /a, /a/ and
 *   the percent-encoded form all match the same row.
 * - No chains: A → B then B → C makes A and B both point straight to C.
 * - No loops: a path that becomes live again loses its old redirect.
 * - Looked up only when a request 404s; normal requests pay nothing.
 */
class RedirectService
{
    public function record(string $fromUrl, string $toUrl): void
    {
        $from = self::key($fromUrl);
        $to = self::target($toUrl);

        if ($from === self::key($to)) {
            return;
        }

        DB::transaction(function () use ($from, $to) {
            Redirect::query()->where('from_path', self::key($to))->delete();
            Redirect::query()->where('to_path', self::target($from))->update(['to_path' => $to, 'updated_at' => now()]);
            Redirect::query()->updateOrCreate(['from_path' => $from], ['to_path' => $to, 'status' => 301]);
        });
    }

    public function gone(string $url, ?string $note = null): void
    {
        Redirect::query()->updateOrCreate(['from_path' => self::key($url)], ['to_path' => null, 'status' => 410, 'note' => $note]);
    }

    /** @return array{status: int, url: ?string}|null */
    public function resolve(Request $request): ?array
    {
        $redirect = Redirect::query()->where('from_path', self::key($request->getPathInfo()))->first();

        if (! $redirect) {
            return null;
        }

        Redirect::query()->whereKey($redirect->id)->toBase()->increment('hits');

        if ($redirect->status === 410 || $redirect->to_path === null) {
            return ['status' => 410, 'url' => null];
        }

        $query = $request->getQueryString();
        $to = str_starts_with($redirect->to_path, 'http')
            ? $redirect->to_path
            : Url::base().self::encodePath($redirect->to_path);

        return ['status' => 301, 'url' => $to.($query ? '?'.$query : '')];
    }

    /** Lookup key: decoded path, leading slash, no trailing slash. */
    public static function key(string $urlOrPath): string
    {
        $path = parse_url($urlOrPath, PHP_URL_PATH) ?? '/';

        return '/'.trim(rawurldecode($path), '/');
    }

    /** Stored target: decoded path with trailing slash, or an absolute external URL. */
    public static function target(string $urlOrPath): string
    {
        $host = parse_url($urlOrPath, PHP_URL_HOST);

        if ($host && $host !== parse_url(Url::base(), PHP_URL_HOST)) {
            return $urlOrPath;
        }

        $key = self::key($urlOrPath);

        return $key === '/' ? '/' : $key.'/';
    }

    private static function encodePath(string $path): string
    {
        $segments = array_filter(explode('/', $path), fn ($s) => $s !== '');
        $encoded = implode('/', array_map(Url::encodeSegment(...), $segments));

        return '/'.($encoded === '' ? '' : $encoded.'/');
    }
}
