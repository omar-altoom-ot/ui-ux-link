<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\ShareStorefrontData;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: ['stripe/webhook']);
        $middleware->alias(['admin' => AdminMiddleware::class]);
        $middleware->web(append: [ShareStorefrontData::class]);
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()->isAdmin()
            ? route('admin.dashboard')
            : route('dashboard'));

        // Keep each role on its own sign-in screen when a session is required.
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('admin', 'admin/*', 'api/admin', 'api/admin/*')
            ? route('admin.login')
            : route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
