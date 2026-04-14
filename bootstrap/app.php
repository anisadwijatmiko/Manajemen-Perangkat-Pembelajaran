<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\CheckAkses; // IMPORT MIDDLEWARE BARU

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Daftarkan middleware alias
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'akses' => CheckAkses::class, // ALIAS untuk cek hak akses CRUD
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();