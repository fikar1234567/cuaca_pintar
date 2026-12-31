<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class OtpController extends Controller
{
    // ==========================================
    // MENAMPILKAN HALAMAN VERIFIKASI OTP
    // ==========================================

    public function show(): View|RedirectResponse
    {
        // Jika pengguna sudah login
        if (Auth::check()) {
            $user = Auth::user();

            return redirect(
                $user->role === 'admin'
                    ? '/admin/dashboard'
                    : '/dashboard'
            );
        }

        // Memastikan pengguna sudah melewati login
        if (!session()->has('pending_otp_user_id')) {
            return redirect('/login')->withErrors([
                'email' => 'Silakan login terlebih dahulu.'
            ]);
        }

        // Menyamarkan alamat email
        $email = session('pending_otp_email', '');

        return view('auth.verify-otp', [
            'emailTampil' => $this->maskEmail($email),
        ]);
    }

    // ==========================================
    // PROSES VERIFIKASI OTP
    // ==========================================

    public function verify(Request $request): RedirectResponse
    {
        // Memastikan proses login sebelumnya tersedia
        $userId = session('pending_otp_user_id');

        if (!$userId || !is_numeric($userId)) {
            return redirect('/login')->withErrors([
                'email' => 'Sesi verifikasi tidak ditemukan. Silakan login kembali.'
            ]);
        }

        // Validasi kode OTP
        $validated = $request->validate(
            [
                'kode_otp' => [
                    'required',
                    'string',
                    'regex:/^[0-9]{6}$/',
                ],
            ],
            [
                'kode_otp.required' => 'Kode OTP wajib diisi.',
                'kode_otp.regex' => 'Masukkan kode OTP enam digit.',
            ]
        );

        $kodeOTP = $validated['kode_otp'];

        // Membuat token sesi baru.
        // Token asli hanya disimpan di session Laravel.
        $sessionToken = bin2hex(random_bytes(32));

        $sessionTokenHash = hash(
            'sha256',
            $sessionToken
        );

        // ======================================
        // TRANSAKSI PEMERIKSAAN OTP
        // ======================================

        try {

            $hasil = DB::transaction(function () use (
                $userId,
                $kodeOTP,
                $sessionTokenHash
            ) {

                // Mengunci data pengguna
                $user = DB::table('users')
                    ->where('id', $userId)
                    ->lockForUpdate()
                    ->first();

                if (!$user) {
                    return [
                        'status' => 'user_not_found',
                    ];
                }

                // Mengambil OTP terbaru yang belum digunakan
                $otp = DB::table('user_otps')
                    ->select('id', 'otp_hash', 'expires_at', 'attempts')
                    ->selectRaw(
                        'CASE
                            WHEN expires_at > UTC_TIMESTAMP()
                            THEN 1
                            ELSE 0
                        END AS masih_berlaku'
                    )
                    ->where('user_id', $userId)
                    ->whereNull('used_at')
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                // OTP tidak ditemukan
                if (!$otp) {
                    return [
                        'status' => 'otp_not_found',
                    ];
                }

                // Memeriksa jumlah percobaan
                if ((int) $otp->attempts >= 5) {

                    DB::table('user_otps')
                        ->where('id', $otp->id)
                        ->update([
                            'used_at' => DB::raw('UTC_TIMESTAMP()'),
                        ]);

                    return [
                        'status' => 'max_attempts',
                    ];
                }

                // OTP sudah kedaluwarsa
                if ((int) $otp->masih_berlaku !== 1) {

                    DB::table('user_otps')
                        ->where('id', $otp->id)
                        ->update([
                            'used_at' => DB::raw('UTC_TIMESTAMP()'),
                        ]);

                    return [
                        'status' => 'expired',
                    ];
                }

                // Memeriksa status akun
                if ($user->status !== 'aktif') {

                    DB::table('user_otps')
                        ->where('id', $otp->id)
                        ->update([
                            'used_at' => DB::raw('UTC_TIMESTAMP()'),
                        ]);

                    return [
                        'status' => 'inactive',
                    ];
                }

                // ==================================
                // MEMERIKSA KODE OTP
                // ==================================

                if (!Hash::check($kodeOTP, $otp->otp_hash)) {

                    $jumlahPercobaan =
                        (int) $otp->attempts + 1;

                    $dataUpdate = [
                        'attempts' => $jumlahPercobaan,
                    ];

                    // OTP dinonaktifkan setelah 5 kali kesalahan
                    if ($jumlahPercobaan >= 5) {
                        $dataUpdate['used_at'] =
                            DB::raw('UTC_TIMESTAMP()');
                    }

                    DB::table('user_otps')
                        ->where('id', $otp->id)
                        ->update($dataUpdate);

                    return [
                        'status' => 'wrong_otp',
                        'remaining' => max(
                            0,
                            5 - $jumlahPercobaan
                        ),
                    ];
                }

                // ==================================
                // OTP BENAR
                // MEMBUAT SESSION AKTIF BARU
                // ==================================

                // Menyimpan hash token ke database
                $updated = DB::table('users')
                    ->where('id', $userId)
                    ->where('status', 'aktif')
                    ->update([
                        'session_token_hash' => $sessionTokenHash,
                        'updated_at' => now(),
                    ]);

                if ($updated !== 1) {
                    throw new RuntimeException(
                        'Gagal memperbarui token sesi pengguna.'
                    );
                }

                // Menandai OTP telah digunakan
                DB::table('user_otps')
                    ->where('id', $otp->id)
                    ->update([
                        'used_at' => DB::raw('UTC_TIMESTAMP()()'),
                    ]);

                return [
                    'status' => 'success',
                    'user_id' => $user->id,
                ];
            });
        } catch (Throwable $e) {

            Log::error('Verifikasi OTP CuacaPintar gagal.', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'kode_otp' =>
                'Terjadi kesalahan sistem. Silakan coba kembali.'
            ]);
        }

        // ======================================
        // MENANGANI HASIL VERIFIKASI
        // ======================================

        if ($hasil['status'] === 'wrong_otp') {

            $sisa = (int) $hasil['remaining'];

            if ($sisa <= 0) {

                $this->clearPendingSession($request);

                return redirect('/login')->withErrors([
                    'email' =>
                    'Kode OTP salah lima kali. Silakan login kembali.'
                ]);
            }

            return back()->withErrors([
                'kode_otp' =>
                'Kode OTP salah. Sisa percobaan: ' .
                    $sisa . ' kali.'
            ]);
        }

        if ($hasil['status'] !== 'success') {

            $this->clearPendingSession($request);

            $pesan = match ($hasil['status']) {
                'otp_not_found' =>
                'Kode OTP tidak ditemukan atau sudah digunakan.',

                'max_attempts' =>
                'Batas percobaan OTP telah habis.',

                'expired' =>
                'Kode OTP sudah kedaluwarsa.',

                'inactive' =>
                'Akun tidak ditemukan atau sudah tidak aktif.',

                default =>
                'Verifikasi OTP tidak berhasil.',
            };

            return redirect('/login')->withErrors([
                'email' => $pesan . ' Silakan login kembali.'
            ]);
        }

        // ======================================
        // MENYELESAIKAN AUTENTIKASI LARAVEL
        // ======================================

        $user = User::find($hasil['user_id']);

        // Memeriksa ulang status akun setelah transaksi
        if (!$user || !$user->isActive()) {

            // Membatalkan token jika akun sudah tidak aktif
            DB::table('users')
                ->where('id', $hasil['user_id'])
                ->where('session_token_hash', $sessionTokenHash)
                ->update([
                    'session_token_hash' => null,
                    'updated_at' => now(),
                ]);

            $this->clearPendingSession($request);

            return redirect('/login')->withErrors([
                'email' => 'Akun tidak aktif. Silakan hubungi Administrator.'
            ]);
        }

        // Login resmi setelah OTP benar
        Auth::login($user);

        // Membuat ID session baru
        $request->session()->regenerate();

        // Menghapus session sementara OTP
        $request->session()->forget([
            'pending_otp_user_id',
            'pending_otp_email',
        ]);

        // Menyimpan data keamanan session
        $request->session()->put([
            'otp_verified' => true,
            'session_token' => $sessionToken,
            'last_activity_at' => time(),
        ]);

        // ======================================
        // PENGALIHAN BERDASARKAN ROLE
        // ======================================

        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/dashboard');
    }

    // ==========================================
    // MENGHAPUS SESSION OTP SEMENTARA
    // ==========================================

    private function clearPendingSession(
        Request $request
    ): void {

        $request->session()->forget([
            'pending_otp_user_id',
            'pending_otp_email',
        ]);

        $request->session()->regenerateToken();
    }

    // ==========================================
    // MENYAMARKAN ALAMAT EMAIL
    // ==========================================

    private function maskEmail(string $email): string
    {
        $bagianEmail = explode('@', $email);

        if (count($bagianEmail) !== 2) {
            return 'Email pengguna';
        }

        $namaEmail = $bagianEmail[0];
        $domainEmail = $bagianEmail[1];

        $namaTampil = substr($namaEmail, 0, 2);

        $jumlahBintang = max(
            2,
            strlen($namaEmail) - 2
        );

        return $namaTampil .
            str_repeat('*', $jumlahBintang) .
            '@' . $domainEmail;
    }
}
