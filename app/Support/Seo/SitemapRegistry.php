<?php

namespace App\Support\Seo;

use Closure;
use DateTimeInterface;

/**
 * Each indexable section registers its own sitemap (from 30niz):
 *
 *     app(SitemapRegistry::class)->register('pages-fa', fn () => [
 *         ['loc' => $page->url(), 'lastmod' => $page->updated_at],
 *     ]);
 *
 * /sitemap.xml lists every section, /sitemap-{name}.xml lists its URLs.
 */
class SitemapRegistry
{
    /** @var array<string, Closure(): iterable<array{loc: string, lastmod?: ?DateTimeInterface}>> */
    private array $sections = [];

    /**
     * @param  Closure(): iterable<array{loc: string, lastmod?: ?DateTimeInterface}>  $urls
     */
    public function register(string $name, Closure $urls): void
    {
        $this->sections[$name] = $urls;
    }

    /** @return list<string> */
    public function names(): array
    {
        return array_keys($this->sections);
    }

    public function has(string $name): bool
    {
        return isset($this->sections[$name]);
    }

    /** @return iterable<array{loc: string, lastmod?: ?DateTimeInterface}> */
    public function urls(string $name): iterable
    {
        return ($this->sections[$name])();
    }
}
