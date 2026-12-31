
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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
        // Mengambil pengguna yang sedang login
        $user = $request->user();

        // Mengambil token sesi dari session Laravel
        $sessionToken = $request->session()->get('session_token');

        // Menghapus token database hanya jika cocok
        // dengan sesi yang sedang digunakan.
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

        // Mengakhiri autentikasi Laravel
        Auth::logout();

        // Menghapus session lama
        $request->session()->invalidate();

        // Membuat token CSRF baru
        $request->session()->regenerateToken();

        // Kembali ke halaman login
        return redirect()->route('login')->with(
            'status',
            'Kamu berhasil logout dari CuacaPintar.'
        );
    }
}
