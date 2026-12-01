<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['role' => \App\Http\Middleware\EnsureRole::class]);
        // Endpoint ini dipakai kiosk/PWA yang bisa terbuka lama & sinkron saat kembali online
        $middleware->validateCsrfTokens(except: ['api/sync', 'e/*/scan', 'kiosk/*/exit']);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
