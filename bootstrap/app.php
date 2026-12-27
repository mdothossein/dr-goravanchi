<?php

use App\Http\Middleware\CachePage;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\RobotsTag;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\StagingAuth;
use App\Http\Middleware\TrailingSlash;
use App\Services\Seo\RedirectService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // "web" (session, cookies, CSRF) is kept for the admin panel, added later
            Route::middleware('web')->group(base_path('routes/web.php'));
            Route::middleware('site')->group(base_path('routes/site.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // order: lock → slash → robots → cache → (page is built) → security headers
        $middleware->group('site', [
            StagingAuth::class,
            TrailingSlash::class,
            RobotsTag::class,
            CachePage::class,
            SubstituteBindings::class,
            SecurityHeaders::class,
        ]);

        // the lock's cookie is already a signed hash and is set outside "web"; decrypting it would lock the admin for good
        $middleware->encryptCookies(except: [StagingAuth::COOKIE]);

        $middleware->appendToGroup('web', [StagingAuth::class, RobotsTag::class.':noindex', SecurityHeaders::class.':admin']);

        $middleware->alias([
            'locale' => SetLocale::class,
            'noindex' => RobotsTag::class.':noindex',
            'admin' => EnsureAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // a missing page: a stored 301 or 410 before the 404 page
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if (! $request->isMethodSafe()) {
                return null;
            }

            $hit = app(RedirectService::class)->resolve($request);

            if ($hit === null) {
                return null;
            }

            if ($hit['status'] === 410) {
                return response()->view('errors.410', [], 410, ['X-Robots-Tag' => 'noindex']);
            }

            return redirect()->to($hit['url'], 301);
        });

        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->expectsJson());
    })->create();
