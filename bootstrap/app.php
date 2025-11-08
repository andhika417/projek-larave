<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\HandleCors; // <-- PASTIKAN BARIS INI ADA

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        
        // ===== INI KODE BARU YANG SAYA TAMBAHKAN =====
        api: __DIR__.'/../routes/api.php', // Memuat file routes/api.php
        apiPrefix: 'api', // Menambahkan prefix /api
        // ===== AKHIR DARI KODE BARU =====

        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // AKTIFKAN CORS SECARA GLOBAL
        $middleware->prepend([
            HandleCors::class,
        ]);

        // NONAKTIFKAN CSRF UNTUK RUTE-RUTE INI
        // Kita tetap biarkan ini, meskipun rute kita ada di /api
        $middleware->validateCsrfTokens(except: [
            'register', 
            'login',    
            'logout',
            'api/register', // Menambahkan rute API kita
            'api/login',    // Menambahkan rute API kita
            'api/logout'
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();