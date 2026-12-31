
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SecurityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LogoutController extends Controller
{
    /**
     * Mengakhiri sesi login pengguna dengan aman.
     */
    public function logout(Request $request): RedirectResponse
    {
        // ======================================
        // MENGAMBIL DATA PENGGUNA
        // ======================================

        $user = $request->user();

        $userId = $user
            ? (int) $user->getAuthIdentifier()
            : null;

        // Mengambil alamat IP pengguna
        $ipAddress = $request->ip();

        // Mengambil token sesi dari session Laravel
        $sessionToken = $request->session()->get('session_token');

        // ======================================
        // MENGHAPUS TOKEN SESSION DATABASE
        // ======================================

        // Token database hanya dihapus jika cocok
        // dengan token sesi yang sedang digunakan.

        if (
            $user &&
            is_string($sessionToken) &&
            preg_match('/^[a-f0-9]{64}$/i', $sessionToken)
        ) {
            DB::table('users')
                ->where('id', $user->getAuthIdentifier())
                ->where(
                    'session_token_hash',
                    hash('sha256', $sessionToken)
                )
                ->update([
                    'session_token_hash' => null,
                    'updated_at' => now(),
                ]);
        }

        // ======================================
        // MENCATAT AKTIVITAS LOGOUT
        // ======================================

        SecurityLogger::record(
            $userId,
            'auth.logout',
            'Pengguna berhasil mengakhiri sesi login CuacaPintar.',
            $ipAddress,
            'info'
        );

        // ======================================
        // MENGAKHIRI AUTENTIKASI LARAVEL
        // ======================================

        Auth::logout();

        // Menghapus session lama
        $request->session()->invalidate();

        // Membuat token CSRF baru
        $request->session()->regenerateToken();

        // ======================================
        // KEMBALI KE HALAMAN LOGIN
        // ======================================

        return redirect()->route('login')->with(
            'status',
            'Kamu berhasil logout dari CuacaPintar.'
        );
    }
}
