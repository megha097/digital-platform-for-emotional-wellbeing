<?php

use App\Http\Middleware\ExpertMiddleware;
use App\Http\Middleware\IsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\UserMiddleware;
use App\Http\Middleware\CheckAuthMiddleware;
use App\Http\Middleware\PreventBackHistory;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function ($middleware) {
        $middleware->alias([
            'is_admin' => IsAdmin::class,
            'expert'   => ExpertMiddleware::class,
            'user'     => UserMiddleware::class,
        ]);
        $middleware->append(CheckAuthMiddleware::class);
        $middleware->append(PreventBackHistory::class);
    })
    ->withExceptions(function (Exceptions $exceptions)
    : void {
        //
    })->create();