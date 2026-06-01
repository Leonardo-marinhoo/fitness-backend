<?php

use App\Http\Middleware\AuthenticateWithApiTokenCookie;
use App\Http\Middleware\EnsureUserIsStudent;
use App\Http\Middleware\EnsureUserIsSuperAdmin;
use App\Http\Middleware\EnsureUserIsTrainer;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $trustedProxies = env('TRUSTED_PROXIES');
        if ($trustedProxies !== null && $trustedProxies !== '') {
            $middleware->trustProxies(at: $trustedProxies === '*' ? '*' : array_map(trim(...), explode(',', $trustedProxies)));
        }

        $middleware->api(prepend: [
            AuthenticateWithApiTokenCookie::class,
        ]);

        $middleware->encryptCookies(except: [
            env('AUTH_COOKIE_NAME', 'auth_token'),
        ]);

        $middleware->alias([
            'super_admin' => EnsureUserIsSuperAdmin::class,
            'trainer' => EnsureUserIsTrainer::class,
            'student' => EnsureUserIsStudent::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
