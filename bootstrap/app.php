<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\ForceJsonResponse;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Http\Middleware\SecurityHeaders;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->group('auth.apikey', [
            ApiKeyMiddleware::class,
        ]);
        $middleware->alias([
            'auth.file' => \App\Http\Middleware\AuthenticateFileAccess::class,
            'auth.role' => \App\Http\Middleware\EnsureRole::class,
            'auth.school' => \App\Http\Middleware\EnsureSameSchool::class,
        ]);
        $middleware->append(SecurityHeaders::class);
        $middleware->remove([\Illuminate\Foundation\Http\Middleware\TrimStrings::class]);
        $middleware->api(prepend: [ForceJsonResponse::class]);
        // Aplikasi tidak punya route bernama "login"; tanpa ini guest diarahkan ke route() yang tidak ada → 500.
        $middleware->redirectGuestsTo('/login');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
