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

$app->resolving('session', function ($sessionManager) {
    $sessionManager->setDefaultDriver(env('SESSION_DRIVER') ?: 'cookie');
});
$app->resolving('cache', function ($cacheManager) {
    $cacheManager->setDefaultDriver(env('CACHE_STORE') ?: 'array');
});
$app->resolving('db', function ($dbManager) {
    $dbManager->setDefaultConnection(env('DB_CONNECTION') ?: 'mysql');
});

return $app;
