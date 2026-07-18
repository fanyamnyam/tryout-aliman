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
        
        // 1. DAFTARKAN ALIAS MIDDLEWARE
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);

        // 2. ATUR ARAH REDIRECT
        $middleware->redirectTo(
        guests: '/pilih-role',
        users: function () {
            $user = auth()->user();
            if (!$user) return '/pilih-role';

            // Ini yang bikin redirect dinamis biar gak ke Admin semua
            return match ($user->role) {
                'admin'             => route('admin.dashboard'),
                'guru'              => route('guru.dashboard'),
                'siswa'             => route('siswa.dashboard'),
                'orang_tua', 'orang_tua' => route('orang_tua.dashboard'),
                default             => '/pilih-role',
            };
        }
    );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();