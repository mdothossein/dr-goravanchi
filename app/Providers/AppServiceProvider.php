<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Page;
use App\Support\Seo\Seo;
use App\Support\Seo\SitemapRegistry;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Seo::class);
        $this->app->scoped('csp.nonce', fn () => Str::random(24));
        $this->app->singleton(SitemapRegistry::class);
    }

    public function boot(): void
    {
        $this->registerSitemaps();
    }

    private function registerSitemaps(): void
    {
        $registry = $this->app->make(SitemapRegistry::class);

        foreach (array_keys(config('site.locales')) as $locale) {
            $registry->register("pages-$locale", fn () => Page::query()->published()->locale($locale)
                ->orderByRaw("template = 'home' desc")->orderBy('id')
                ->get(['id', 'locale', 'slug', 'template', 'updated_at'])
                ->map(fn (Page $p) => ['loc' => $p->url(), 'lastmod' => $p->updated_at]));

            $registry->register("blog-$locale", fn () => Article::query()->published()->locale($locale)
                ->latest('published_at')
                ->get(['id', 'locale', 'slug', 'updated_at', 'published_at'])
                ->map(fn (Article $a) => ['loc' => $a->url(), 'lastmod' => $a->updated_at]));
        }
    }
}
