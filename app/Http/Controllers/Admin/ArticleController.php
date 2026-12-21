<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\Seo\RedirectService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->query('locale') === 'fa' ? 'fa' : 'en';

        return view('admin.articles.index', [
            'locale' => $locale,
            'articles' => Article::query()->locale($locale)->latest('updated_at')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.articles.form', ['article' => new Article(['locale' => $request->query('locale') === 'fa' ? 'fa' : 'en', 'status' => Article::STATUS_DRAFT])]);
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', ['article' => $article]);
    }

    public function store(Request $request)
    {
        $article = Article::create($this->validated($request));

        return redirect()->route('admin.articles.edit', $article)->with('status', 'صفحه ساخته شد.');
    }

    public function update(Request $request, Article $article, RedirectService $redirects)
    {
        $oldUrl = $article->url();
        $wasPublished = $article->isPublished();
        $article->update($this->validated($request, $article));

        // a published article that changes its address keeps its Google traffic with a 301
        if ($wasPublished && $article->url() !== $oldUrl) {
            $redirects->record($oldUrl, $article->url());
        }

        return back()->with('status', 'ذخیره شد.');
    }

    public function destroy(Article $article, RedirectService $redirects)
    {
        if ($article->isPublished()) {
            $redirects->gone($article->url(), 'article deleted in admin');
        }
        $article->delete();

        return redirect()->route('admin.articles.index', ['locale' => $article->locale])->with('status', 'صفحه حذف شد.');
    }

    private function validated(Request $request, ?Article $article = null): array
    {
        $data = $request->validate([
            'locale' => ['required', Rule::in(array_keys(config('site.locales')))],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:191'],
            'page_id' => ['nullable', 'integer', 'exists:pages,id'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'excerpt' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in([Article::STATUS_DRAFT, Article::STATUS_PUBLISHED])],
            'translation_group' => ['nullable', 'string', 'max:64'],
        ]);

        $data['slug'] = trim(rawurldecode($data['slug']), '/ ');
        $taken = Article::query()->where('locale', $data['locale'])->where('slug', $data['slug'])->when($article, fn ($q) => $q->whereKeyNot($article->id))->exists();
        abort_if($taken, 422, 'این نامک در این زبان قبلاً استفاده شده است.');
        $data['translation_group'] = ($data['translation_group'] ?? null) ?: ($article?->translation_group ?? Str::random(12));

        return $data;
    }
}
