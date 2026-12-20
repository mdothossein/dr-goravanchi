<?php

namespace App\Support;

/**
 * Public URLs, always with a trailing slash, exactly like WordPress:
 *
 *     Url::to('rhinoplasty', 'fa')  → https://dr-goravanchi.com/rhinoplasty/
 *     Url::to('rhinoplasty', 'en')  → https://dr-goravanchi.com/en/rhinoplasty/
 *     Url::to('', 'en')             → https://dr-goravanchi.com/en/
 *
 * Laravel's url()/route() drop the trailing slash, so public links and
 * canonicals must come from here. Non-ASCII slugs are percent-encoded with
 * lowercase hex, as WordPress prints them.
 */
final class Url
{
    public static function to(string $path = '', ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $prefix = (string) config("site.locales.$locale.prefix", '');

        $segments = array_filter(
            [...explode('/', $prefix), ...explode('/', trim($path, '/'))],
            fn (string $s) => $s !== '',
        );

        $encoded = implode('/', array_map(self::encodeSegment(...), $segments));

        return self::base().'/'.($encoded === '' ? '' : $encoded.'/');
    }

    /** The current request URL with its trailing slash and no query string. */
    public static function current(): string
    {
        return self::base().request()->getPathInfo();
    }

    public static function base(): string
    {
        return rtrim((string) config('app.url'), '/');
    }

    public static function encodeSegment(string $segment): string
    {
        // already encoded (e.g. copied from a WordPress URL)? decode first so it isn't encoded twice
        $segment = rawurldecode($segment);

        return preg_replace_callback('/%[0-9A-F]{2}/', fn ($m) => strtolower($m[0]), rawurlencode($segment));
    }
}
