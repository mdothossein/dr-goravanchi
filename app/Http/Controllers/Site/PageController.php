<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Seo\Schema;
use App\Support\Url;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $locale = app()->getLocale();

        $page = Page::query()->published()->locale($locale)->where('template', 'home')->first();

        seo()->canonical(Url::to('', $locale))->schema(Schema::clinic());

        if ($page) {
            seo()->title($page->meta_title ?: '', raw: (bool) $page->meta_title)
                ->description($page->metaDescription())
                ->image($page->image_url)
                ->alternates($page->alternateUrls());
        } else {
            seo()->alternates(collect(config('site.locales'))->map(fn ($c, $l) => Url::to('', $l))->all());
        }

        return view('pages.home', ['page' => $page]);
    }

    public function show(string $slug): View
    {
        $page = Page::query()->published()
            ->locale(app()->getLocale())
            ->where('slug', trim($slug, '/'))
            ->where('template', '!=', 'home')
            ->firstOrFail();

        seo()->title($page->meta_title ?: $page->title, raw: (bool) $page->meta_title)
            ->description($page->metaDescription())
            ->canonical($page->url())
            ->image($page->image_url)
            ->alternates($page->alternateUrls())
            ->breadcrumbs([[__('site.home'), Url::to('')], [$page->title, null]])
            ->schema(Schema::clinic());

        if ($page->template === 'faq' && is_array($faq = $page->data['faq'] ?? null) && $faq !== []) {
            seo()->schema(Schema::faqPage(array_map(fn ($qa) => [$qa['q'], $qa['a']], $faq)));
        }

        $view = view()->exists('pages.'.$page->template) ? 'pages.'.$page->template : 'pages.page';

        return view($view, [
            'page' => $page,
            'articles' => $page->articles()->published()->latest('published_at')->limit(3)->get(),
        ]);
    }
}
