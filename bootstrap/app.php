<?php

use App\Http\Middleware\AttachAccessTokenFromCookie;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: 'api',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Temporary middleware to log incoming Livewire message requests for debugging
            $middleware->prependToGroup('api', AttachAccessTokenFromCookie::class);
            $middleware->append(App\Http\Middleware\LogLivewireRequests::class);
            $middleware->alias([
                'auth' => \App\Http\Middleware\Authenticate::class,
                'jwt.optional' => \App\Http\Middleware\JwtOptional::class,
                'role' => \App\Http\Middleware\RoleMiddleware::class,
                'permission' => \App\Http\Middleware\PermissionMiddleware::class,
                'check.enrollment' => \App\Http\Middleware\CheckEnrollment::class,
            ]);

            // API rate limiting
            // $middleware->throttleApi('6000,1'); // 60 requests per minute for authenticated users
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
