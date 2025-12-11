<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
// --- IMPORT KELAS CUSTOM MIDDLEWARE ANDA ---
use App\Http\Middleware\AdminMiddleware;
// ------------------------------------------

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // ... middleware global dan group lainnya ...

        // --- DAFTARKAN ALIAS UNTUK ROLE ADMIN ---
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);
        // ----------------------------------------

        // Jika Anda menggunakan Breeze/Jetstream, Anda mungkin melihat alias berikut:
        $middleware->web(append: [
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
