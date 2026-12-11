<?php

use App\Http\Middleware\EstAdmin;
use App\Http\Middleware\VerifierAbonnement;
use App\Http\Middleware\EnsureRequiredEmailIsVerified;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up'
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'abonnement.actif' => VerifierAbonnement::class,
            'admin' => EstAdmin::class,
            'email.verified.required' => EnsureRequiredEmailIsVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
