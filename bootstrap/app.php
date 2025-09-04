<?php

use App\Http\Middleware\RedirectIfAuthenticated;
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
        //
        $middleware->web(append: [
        \App\Http\Middleware\AdminRoleMiddleware::class,
        
    ]);
    // Atau sebagai route middleware
    $middleware->alias([
        'admin.role' => \App\Http\Middleware\AdminRoleMiddleware::class,
        'keranjang.tidak.kosong' => \App\Http\Middleware\KeranjangNotEmpty::class,
    ]);
     
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
