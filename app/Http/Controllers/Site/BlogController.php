<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Support\Seo\Schema;
use App\Support\Url;
use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $articles = Article::query()->published()
            ->locale(app()->getLocale())
            ->latest('published_at')
            ->paginate(12)
            ->withPath(Url::to('blog'));

        $page = $articles->currentPage();

        seo()->title(__('site.blog').($page > 1 ? ' – '.__('site.page_n', ['n' => $page]) : ''))
            ->description(__('site.blog_description'))
            ->canonical(Url::to('blog').($page > 1 ? '?page='.$page : ''))
            ->alternates(collect(config('site.locales'))->map(fn ($c, $l) => Url::to('blog', $l))->all())
            ->breadcrumbs([[__('site.home'), Url::to('')], [__('site.blog'), null]]);

        return view('blog.index', ['articles' => $articles]);
    }

    public function show(string $slug): View
    {
        $article = Article::query()->published()
            ->locale(app()->getLocale())
            ->where('slug', trim($slug, '/'))
            ->with('page')
            ->firstOrFail();

        seo()->title($article->meta_title ?: $article->title, raw: (bool) $article->meta_title)
            ->description($article->metaDescription())
            ->canonical($article->url())
            ->image($article->image_url)
            ->type('article')
            ->alternates($article->alternateUrls())
            ->breadcrumbs([[__('site.home'), Url::to('')], [__('site.blog'), Url::to('blog')], [$article->title, null]])
            ->schema(Schema::article($article));

        if ($article->published_at) {
            seo()->meta('article:published_time', $article->published_at->toAtomString());
        }

        return view('blog.show', ['article' => $article]);
    }
}
