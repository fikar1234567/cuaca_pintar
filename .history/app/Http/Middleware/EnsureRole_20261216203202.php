
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Memeriksa hak akses berdasarkan role pengguna.
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        // Mengambil pengguna yang sedang login
        $user = $request->user();

        // Memastikan pengguna sudah login
        if (!$user) {
            return redirect('/login');
        }

        // Memeriksa apakah role pengguna diizinkan
        if (!in_array($user->role, $roles, true)) {

            // Pengguna biasa tidak boleh membuka halaman Admin
            if ($user->role === 'user') {
                return redirect('/dashboard')->with(
                    'error',
                    'Kamu tidak memiliki izin untuk mengakses halaman tersebut.'
                );
            }

            // Menolak role yang tidak memiliki izin
            abort(403, 'Akses tidak diizinkan.');
        }

        // Jika role sesuai, lanjutkan permintaan
        return $next($request);
    }
}
