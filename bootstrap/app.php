<?php

use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\SetSchoolContext;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Run after session/auth so the tenant context and locale are bound per request.
        $middleware->web(append: [
            SetSchoolContext::class,
            SetLocale::class,
        ]);

        // Safaricom Daraja posts server-to-server callbacks without a CSRF token.
        $middleware->validateCsrfTokens(except: [
            'mpesa/c2b/*',
            'mpesa/stk/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
