<?php

/*
 * Public site. No session, no cookies (so pages can be cached whole).
 * URL shapes copied from WordPress and must not change:
 *
 *   /                       /en/
 *   /{slug}/                /en/{slug}/          pages (slug may be Persian)
 *   /blog/                  /en/blog/            blog index
 *   /blog/{slug}/           /en/blog/{slug}/     articles
 *
 * Order matters: files first, then English (prefix "en"), then Persian,
 * whose single-segment {slug} route catches everything else.
 */

use App\Http\Controllers\Site\BlogController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\SeoController;
use App\Support\Url;
use Illuminate\Support\Facades\Route;

// staging sign-in: handled entirely by StagingAuth; on production it just goes home
Route::match(['get', 'post'], '/_staging', fn () => redirect()->to(Url::to(''), 302))->name('staging.login');

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'index'])->name('sitemap');
Route::get('/sitemap-{name}.xml', [SeoController::class, 'section'])->where('name', '[a-z0-9-]+')->name('sitemap.section');

$pages = function (string $locale) {
    Route::get('/', [PageController::class, 'home'])->name("$locale.home");
    Route::get('/blog', [BlogController::class, 'index'])->name("$locale.blog");
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->where('slug', '[^/]+')->name("$locale.article");
    Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '[^/]+')->name("$locale.page");
};

Route::prefix('en')->middleware('locale:en')->group(fn () => $pages('en'));

Route::middleware('locale:fa')->group(fn () => $pages('fa'));
