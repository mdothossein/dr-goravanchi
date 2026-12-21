<?php

/*
 * Admin panel (session, CSRF, noindex — see bootstrap/app.php).
 * Public pages are in routes/site.php.
 */

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'show'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:8,1,admin-login')->name('login.attempt');
    Route::get('setup', [Admin\AuthController::class, 'setup'])->name('setup');
    Route::post('setup', [Admin\AuthController::class, 'storeSetup'])->middleware('throttle:5,1,admin-setup')->name('setup.store');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::post('sections/seed', [Admin\SectionController::class, 'seed'])->name('sections.seed');
        Route::post('sections/{section}/toggle', [Admin\SectionController::class, 'toggle'])->name('sections.toggle');
        Route::post('sections/{section}/move', [Admin\SectionController::class, 'move'])->name('sections.move');
        Route::resource('sections', Admin\SectionController::class)->except('show');

        Route::resource('pages', Admin\PageController::class)->except('show');
        Route::resource('articles', Admin\ArticleController::class)->except('show');

        Route::get('media', [Admin\MediaController::class, 'index'])->name('media.index');
        Route::post('media', [Admin\MediaController::class, 'store'])->name('media.store');
        Route::delete('media/{medium}', [Admin\MediaController::class, 'destroy'])->name('media.destroy');

        Route::get('system', [Admin\SystemController::class, 'index'])->name('system');
        Route::post('system', [Admin\SystemController::class, 'run'])->middleware('throttle:20,1,admin-system')->name('system.run');
    });
});

// Laravel's auth middleware redirects guests to a route named "login"
Route::get('admin-login', fn () => redirect()->route('admin.login'))->name('login');
