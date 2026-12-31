
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Memastikan akun pengguna masih aktif.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Mengambil pengguna yang sedang login
        $user = $request->user();

        // Memastikan pengguna sudah terautentikasi
        if (!$user) {
            return redirect('/login');
        }

        // Memeriksa status akun
        if ($user->status !== 'aktif') {

            // Mengeluarkan pengguna
            Auth::logout();

            // Menghapus session lama
            $request->session()->invalidate();

            // Membuat token CSRF baru
            $request->session()->regenerateToken();

            // Mengarahkan kembali ke halaman login
            return redirect('/login')->with(
                'error',
                'Akun kamu tidak aktif. Silakan hubungi Administrator.'
            );
        }

        // Jika akun aktif, lanjutkan permintaan
        return $next($request);
    }
}
