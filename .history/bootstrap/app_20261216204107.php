
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Middleware khusus CuacaPintar
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureSingleActiveSession;
use App\Http\Middleware\IdleSessionTimeout;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // ==========================================
        // PENDAFTARAN MIDDLEWARE CUACAPINTAR
        // ==========================================

        $middleware->alias([

            // Pemeriksaan status akun
            'active' => EnsureUserIsActive::class,

            // Pemeriksaan role Admin dan User
            'role' => EnsureRole::class,

            // Pemeriksaan satu akun satu sesi aktif
            'single.session' => EnsureSingleActiveSession::class,

            // Auto logout setelah 5 menit tidak aktif
            'idle.timeout' => IdleSessionTimeout::class,

        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
