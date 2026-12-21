<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\Seo\RedirectService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->query('locale') === 'fa' ? 'fa' : 'en';

        return view('admin.pages.index', [
            'locale' => $locale,
            'pages' => Page::query()->locale($locale)->orderByRaw("template = 'home' desc")->orderBy('title')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.pages.form', ['page' => new Page(['locale' => $request->query('locale') === 'fa' ? 'fa' : 'en', 'template' => 'procedure', 'status' => Page::STATUS_DRAFT])]);
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', ['page' => $page]);
    }

    public function store(Request $request)
    {
        $page = Page::create($this->validated($request));

        return redirect()->route('admin.pages.edit', $page)->with('status', 'صفحه ساخته شد.');
    }

    public function update(Request $request, Page $page, RedirectService $redirects)
    {
        $oldUrl = $page->url();
        $wasPublished = $page->isPublished();
        $page->update($this->validated($request, $page));

        // a published page that changes its address keeps its Google traffic with a 301
        if ($wasPublished && $page->url() !== $oldUrl) {
            $redirects->record($oldUrl, $page->url());
        }

        return back()->with('status', 'ذخیره شد.');
    }

    public function destroy(Page $page, RedirectService $redirects)
    {
        if ($page->isPublished()) {
            $redirects->gone($page->url(), 'page deleted in admin');
        }
        $page->delete();

        return redirect()->route('admin.pages.index', ['locale' => $page->locale])->with('status', 'صفحه حذف شد.');
    }

    private function validated(Request $request, ?Page $page = null): array
    {
        $data = $request->validate([
            'locale' => ['required', Rule::in(array_keys(config('site.locales')))],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:191'],
            'template' => ['required', Rule::in(Page::TEMPLATES)],
            'h1' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'excerpt' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in([Page::STATUS_DRAFT, Page::STATUS_PUBLISHED])],
            'translation_group' => ['nullable', 'string', 'max:64'],
        ]);

        $data['slug'] = trim(rawurldecode($data['slug']), '/ ');
        $taken = Page::query()->where('locale', $data['locale'])->where('slug', $data['slug'])->when($page, fn ($q) => $q->whereKeyNot($page->id))->exists();
        abort_if($taken, 422, 'این نامک در این زبان قبلاً استفاده شده است.');
        $data['translation_group'] = ($data['translation_group'] ?? null) ?: ($page?->translation_group ?? Str::random(12));

        return $data;
    }
}
