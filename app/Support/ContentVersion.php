<?php

namespace App\Support;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

/**
 * One counter that every page-cache key includes (from Medalik). Saving or
 * deleting any content bumps it, so every cached page is rebuilt on its next
 * visit without scanning or deleting keys; old entries just expire by TTL.
 */
final class ContentVersion
{
    private const KEY = 'content:version';

    public static function current(): int
    {
        return (int) self::store()->rememberForever(self::KEY, fn () => 1);
    }

    public static function bump(): void
    {
        self::current();
        self::store()->increment(self::KEY);
    }

    public static function key(string $name): string
    {
        return 'v'.self::current().':'.$name;
    }

    public static function store(): Repository
    {
        return Cache::store(config('site.page_cache.store'));
    }
}
