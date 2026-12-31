
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureSingleActiveSession
{
    /**
     * Memastikan session pengguna masih merupakan
     * session terbaru yang tersimpan di database.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        // Mengambil pengguna yang sedang login
        $user = $request->user();

        if (!$user) {
            return redirect('/login');
        }

        // Mengambil token dari Laravel session
        $sessionToken = $request->session()->get('session_token');

        // Memeriksa format token
        if (
            !is_string($sessionToken) ||
            !preg_match('/^[a-f0-9]{64}$/i', $sessionToken)
        ) {
            return $this->forceLogout(
                $request,
                'Sesi login tidak valid. Silakan login kembali.'
            );
        }

        // Mengambil hash token terbaru dari database
        $tokenDatabase = DB::table('users')
            ->where('id', $user->getAuthIdentifier())
            ->value('session_token_hash');

        // Membandingkan token session dengan database
        $tokenCocok = (
            is_string($tokenDatabase) &&
            hash_equals(
                $tokenDatabase,
                hash('sha256', $sessionToken)
            )
        );

        // Jika token sudah digantikan oleh login terbaru
        if (!$tokenCocok) {

            return $this->forceLogout(
                $request,
                'Akun ini telah login di perangkat lain. Silakan login kembali.'
            );
        }

        // Session masih berlaku
        return $next($request);
    }

    /**
     * Mengeluarkan pengguna yang session-nya tidak valid.
     */
    private function forceLogout(
        Request $request,
        string $message
    ): Response {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login')->with('error', $message);
    }
}
