
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IdleSessionTimeout
{
    // Batas waktu tidak aktif: 5 menit
    private const IDLE_TIMEOUT = 300;

    /**
     * Memeriksa batas waktu aktivitas pengguna.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        $sekarang = time();

        // Mengambil waktu aktivitas terakhir
        $aktivitasTerakhir = $request->session()->get(
            'last_activity_at'
        );

        // Memeriksa apakah sesi sudah tidak aktif
        if (
            !is_numeric($aktivitasTerakhir) ||
            ($sekarang - (int) $aktivitasTerakhir) >= self::IDLE_TIMEOUT
        ) {

            // Mengeluarkan pengguna
            Auth::logout();

            // Menghapus session lama
            $request->session()->invalidate();

            // Membuat token CSRF baru
            $request->session()->regenerateToken();

            return redirect('/login')->with(
                'error',
                'Sesi kamu telah berakhir karena tidak aktif selama 5 menit. Silakan login kembali.'
            );
        }

        // Memperbarui waktu aktivitas
        $request->session()->put(
            'last_activity_at',
            $sekarang
        );

        return $next($request);
    }
}
