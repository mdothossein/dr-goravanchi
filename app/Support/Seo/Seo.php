<?php

namespace App\Support\Seo;

use App\Support\Url;

/**
 * SEO data of the current page (from 30niz, plus hreflang alternates).
 *
 * One instance per request. Controllers fill it with seo(); the
 * <x-seo.head /> component prints it in the layout:
 *
 *     seo()->title('رینوپلاستی')
 *          ->description('...')
 *          ->canonical($page->url())
 *          ->alternates(['fa' => $faUrl, 'en' => $enUrl])
 *          ->breadcrumbs([['خانه', Url::to('')], ['رینوپلاستی', null]])
 *          ->schema(Schema::article(...));
 */
class Seo
{
    private ?string $title = null;

    private bool $rawTitle = false;

    private ?string $description = null;

    private ?string $canonical = null;

    private ?string $image = null;

    private string $type = 'website';

    private bool $noindex = false;

    /** @var array<string, string> locale => absolute URL */
    private array $alternates = [];

    /** @var list<array{0: string, 1: ?string}> */
    private array $breadcrumbs = [];

    /** @var list<array<string, mixed>> */
    private array $schemas = [];

    /** @var array<string, string> */
    private array $extraMeta = [];

    /** @param  bool  $raw  true = print as is, without " – site name" */
    public function title(string $title, bool $raw = false): static
    {
        $this->title = trim($title);
        $this->rawTitle = $raw;

        return $this;
    }

    public function description(?string $description): static
    {
        $this->description = $description === null || trim($description) === '' ? null : self::cleanText($description);

        return $this;
    }

    public function canonical(?string $url): static
    {
        $this->canonical = $url;

        return $this;
    }

    public function image(?string $url): static
    {
        $this->image = $url;

        return $this;
    }

    public function type(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function noindex(bool $noindex = true): static
    {
        $this->noindex = $noindex;

        return $this;
    }

    /**
     * Language versions of this page, current one included. Printed as
     * <link rel="alternate" hreflang>, only when more than one exists.
     *
     * @param  array<string, string>  $urls  locale => absolute URL
     */
    public function alternates(array $urls): static
    {
        $this->alternates = $urls;

        return $this;
    }

    /**
     * @param  list<array{0: string, 1: ?string}>  $items  [label, url]; the last url may be null
     */
    public function breadcrumbs(array $items): static
    {
        $this->breadcrumbs = $items;

        return $this;
    }

    /** @param  array<string, mixed>  $schema  one JSON-LD object (see Schema) */
    public function schema(array $schema): static
    {
        $this->schemas[] = $schema;

        return $this;
    }

    public function meta(string $name, string $content): static
    {
        $this->extraMeta[$name] = $content;

        return $this;
    }

    public function getTitle(): string
    {
        $site = (string) self::localeConfig('site_name');

        if ($this->title === null || $this->title === '') {
            return (string) self::localeConfig('home_title', $site);
        }

        if ($this->rawTitle || $this->title === $site) {
            return $this->title;
        }

        return $this->title.config('site.title_separator').$site;
    }

    public function getDescription(): string
    {
        return $this->description ?? (string) self::localeConfig('default_description');
    }

    /** Explicit canonical, or the current URL (with trailing slash) without query string. */
    public function getCanonical(): string
    {
        return $this->canonical ?? Url::current();
    }

    public function getImage(): string
    {
        return $this->image ?? asset(config('site.default_image'));
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getRobots(): string
    {
        if ($this->noindex || ! config('site.indexable')) {
            return 'noindex, nofollow';
        }

        return 'index, follow, max-image-preview:large';
    }

    public function isIndexable(): bool
    {
        return ! $this->noindex && config('site.indexable');
    }

    public function getOgLocale(): string
    {
        return (string) self::localeConfig('og_locale', 'fa_IR');
    }

    /**
     * hreflang links plus x-default (the Persian version, the site's default
     * language — same as Polylang on the WordPress site).
     *
     * @return array<string, string>
     */
    public function getAlternates(): array
    {
        if (count($this->alternates) < 2) {
            return [];
        }

        $default = config('site.default_locale');
        $links = $this->alternates;

        if (isset($links[$default])) {
            $links['x-default'] = $links[$default];
        }

        return $links;
    }

    /** @return list<array{0: string, 1: ?string}> */
    public function getBreadcrumbs(): array
    {
        return $this->breadcrumbs;
    }

    /** @return array<string, string> */
    public function getExtraMeta(): array
    {
        return $this->extraMeta;
    }

    /**
     * Every JSON-LD object of the page, BreadcrumbList included.
     *
     * @return list<array<string, mixed>>
     */
    public function getSchemas(): array
    {
        $schemas = $this->schemas;

        if (count($this->breadcrumbs) > 1) {
            $schemas[] = Schema::breadcrumbList($this->breadcrumbs);
        }

        return $schemas;
    }

    /** Plain text for meta tags: no HTML, single spaces, at most 160 characters. */
    public static function cleanText(string $text, int $limit = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($text)));

        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        $cut = mb_substr($text, 0, $limit - 1);
        $lastSpace = mb_strrpos($cut, ' ');

        return rtrim($lastSpace > $limit * 0.6 ? mb_substr($cut, 0, $lastSpace) : $cut, ' ،,.').'…';
    }

    private static function localeConfig(string $key, mixed $default = null): mixed
    {
        return config('site.locales.'.app()->getLocale().'.'.$key, $default);
    }
}
