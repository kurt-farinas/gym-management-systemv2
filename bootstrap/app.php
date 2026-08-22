<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SecurityHeaders::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

if (getenv('APP_STORAGE') || getenv('VERCEL') || isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    $app->useStoragePath(getenv('APP_STORAGE') ?: '/tmp/storage');
}

$app->booting(function () use ($app) {
    $sessionDriver = env('SESSION_DRIVER') ?: 'cookie';
    $cacheStore = env('CACHE_STORE') ?: 'array';
    $dbConnection = env('DB_CONNECTION') ?: 'mysql';

    $app['config']->set('session.driver', $sessionDriver);
    $app['config']->set('cache.default', $cacheStore);
    $app['config']->set('database.default', $dbConnection);
});

return $app;
