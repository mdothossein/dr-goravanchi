<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo\SitemapRegistry;
use App\Support\Url;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /** Paths crawlers must never visit, even on production. */
    public const DISALLOWED = ['/admin/', '/login/'];

    public function robots(): Response
    {
        $lines = config('site.indexable')
            ? ['User-agent: *', ...array_map(fn ($p) => 'Disallow: '.$p, self::DISALLOWED), '', 'Sitemap: '.Url::base().'/sitemap.xml']
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function index(SitemapRegistry $registry): Response
    {
        return response()->view('seo.sitemap-index', ['names' => $registry->names()], 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function section(SitemapRegistry $registry, string $name): Response
    {
        abort_unless($registry->has($name), 404);

        return response()->view('seo.sitemap', ['urls' => $registry->urls($name)], 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
