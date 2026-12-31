
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SecurityLogger;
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
    // BATAS PERCOBAAN OTP
    // ==========================================

    private const BATAS_PERCOBAAN_OTP = 5;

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
        $email = (string) session('pending_otp_email', '');

        return view('auth.verify-otp', [
            'emailTampil' => $this->maskEmail($email),
        ]);
    }

    // ==========================================
    // PROSES VERIFIKASI OTP
    // ==========================================

    public function verify(Request $request): RedirectResponse
    {
        // --------------------------------------
        // MEMERIKSA SESSION OTP
        // --------------------------------------

        $userId = filter_var(
            session('pending_otp_user_id'),
            FILTER_VALIDATE_INT
        );

        if ($userId === false || $userId <= 0) {

            $this->clearPendingSession($request);

            return redirect('/login')->withErrors([
                'email' => 'Sesi verifikasi tidak ditemukan. Silakan login kembali.'
            ]);
        }

        // --------------------------------------
        // VALIDASI KODE OTP
        // --------------------------------------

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

        // Alamat IP pengguna
        $ipAddress = $request->ip();

        // --------------------------------------
        // MEMBUAT TOKEN SESSION BARU
        // --------------------------------------

        // Token asli hanya disimpan dalam session Laravel.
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

                // ----------------------------------
                // MENGUNCI DATA PENGGUNA
                // ----------------------------------

                $user = DB::table('users')
                    ->where('id', $userId)
                    ->lockForUpdate()
                    ->first();

                if (!$user) {
                    return [
                        'status' => 'user_not_found',
                    ];
                }

                // ----------------------------------
                // MENGAMBIL OTP TERBARU
                // YANG BELUM DIGUNAKAN
                // ----------------------------------

                $otp = DB::table('user_otps')
                    ->select(
                        'id',
                        'otp_hash',
                        'expires_at',
                        'attempts'
                    )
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

                // OTP tidak ditemukan atau sudah digunakan
                if (!$otp) {
                    return [
                        'status' => 'otp_not_found',
                    ];
                }

                // ----------------------------------
                // MEMERIKSA BATAS PERCOBAAN
                // ----------------------------------

                if (
                    (int) $otp->attempts >=
                    self::BATAS_PERCOBAAN_OTP
                ) {

                    DB::table('user_otps')
                        ->where('id', $otp->id)
                        ->whereNull('used_at')
                        ->update([
                            'used_at' => DB::raw('UTC_TIMESTAMP()'),
                        ]);

                    return [
                        'status' => 'max_attempts',
                    ];
                }

                // ----------------------------------
                // MEMERIKSA MASA BERLAKU OTP
                // ----------------------------------

                if ((int) $otp->masih_berlaku !== 1) {

                    DB::table('user_otps')
                        ->where('id', $otp->id)
                        ->whereNull('used_at')
                        ->update([
                            'used_at' => DB::raw('UTC_TIMESTAMP()'),
                        ]);

                    return [
                        'status' => 'expired',
                    ];
                }

                // ----------------------------------
                // MEMERIKSA STATUS AKUN
                // ----------------------------------

                if ($user->status !== 'aktif') {

                    DB::table('user_otps')
                        ->where('id', $otp->id)
                        ->whereNull('used_at')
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
                    if (
                        $jumlahPercobaan >=
                        self::BATAS_PERCOBAAN_OTP
                    ) {
                        $dataUpdate['used_at'] =
                            DB::raw('UTC_TIMESTAMP()');
                    }

                    DB::table('user_otps')
                        ->where('id', $otp->id)
                        ->whereNull('used_at')
                        ->update($dataUpdate);

                    return [
                        'status' => 'wrong_otp',
                        'remaining' => max(
                            0,
                            self::BATAS_PERCOBAAN_OTP -
                            $jumlahPercobaan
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
                $otpUpdated = DB::table('user_otps')
                    ->where('id', $otp->id)
                    ->whereNull('used_at')
                    ->update([
                        'used_at' => DB::raw('UTC_TIMESTAMP()'),
                    ]);

                if ($otpUpdated !== 1) {
                    throw new RuntimeException(
                        'Gagal menandai OTP sebagai telah digunakan.'
                    );
                }

                return [
                    'status' => 'success',
                    'user_id' => (int) $user->id,
                ];
            });

        } catch (Throwable $e) {

            Log::error('Verifikasi OTP CuacaPintar gagal.', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            SecurityLogger::record(
                $userId,
                'otp.verification_error',
                'Terjadi kesalahan sistem saat memproses verifikasi OTP.',
                $ipAddress,
                'warning'
            );

            return back()->withErrors([
                'kode_otp' =>
                    'Terjadi kesalahan sistem. Silakan coba kembali.'
            ]);
        }

        // ======================================
        // MENANGANI OTP SALAH
        // ======================================

        if ($hasil['status'] === 'wrong_otp') {

            $sisa = (int) $hasil['remaining'];

            SecurityLogger::record(
                $userId,
                'otp.failed',
                'Verifikasi OTP gagal karena kode yang dimasukkan tidak sesuai. Sisa percobaan: ' .
                    $sisa . ' kali.',
                $ipAddress,
                $sisa <= 0 ? 'critical' : 'warning'
            );

            // Lima kali percobaan telah habis
            if ($sisa <= 0) {

                SecurityLogger::record(
                    $userId,
                    'otp.max_attempts',
                    'Pengguna mencapai batas maksimal lima kali percobaan verifikasi OTP.',
                    $ipAddress,
                    'critical'
                );

                $this->clearPendingSession($request);

                return redirect('/login')->withErrors([
                    'email' =>
                        'Kode OTP salah lima kali. Silakan login kembali untuk mendapatkan OTP baru.'
                ]);
            }

            return back()->withErrors([
                'kode_otp' =>
                    'Kode OTP salah. Sisa percobaan: ' .
                    $sisa . ' kali.'
            ]);
        }

        // ======================================
        // MENANGANI HASIL VERIFIKASI LAINNYA
        // ======================================

        if ($hasil['status'] !== 'success') {

            // Menentukan catatan keamanan berdasarkan status
            $catatanKeamanan = match ($hasil['status']) {

                'user_not_found' => [
                    'event' => 'otp.user_not_found',
                    'description' => 'Verifikasi OTP ditolak karena akun pengguna tidak ditemukan.',
                    'severity' => 'warning',
                ],

                'otp_not_found' => [
                    'event' => 'otp.not_found',
                    'description' => 'Verifikasi OTP ditolak karena kode tidak ditemukan atau sudah digunakan.',
                    'severity' => 'warning',
                ],

                'max_attempts' => [
                    'event' => 'otp.max_attempts',
                    'description' => 'Verifikasi OTP ditolak karena batas maksimal percobaan telah tercapai.',
                    'severity' => 'critical',
                ],

                'expired' => [
                    'event' => 'otp.expired',
                    'description' => 'Verifikasi OTP ditolak karena kode sudah kedaluwarsa.',
                    'severity' => 'warning',
                ],

                'inactive' => [
                    'event' => 'otp.account_inactive',
                    'description' => 'Verifikasi OTP ditolak karena akun tidak aktif.',
                    'severity' => 'critical',
                ],

                default => [
                    'event' => 'otp.verification_failed',
                    'description' => 'Verifikasi OTP tidak berhasil.',
                    'severity' => 'warning',
                ],
            };

            // Akun yang sudah tidak ditemukan tidak boleh
            // diberikan user_id karena ada foreign key.
            SecurityLogger::record(
                $hasil['status'] === 'user_not_found'
                    ? null
                    : $userId,
                $catatanKeamanan['event'],
                $catatanKeamanan['description'],
                $ipAddress,
                $catatanKeamanan['severity']
            );

            // Menghapus session OTP sementara
            $this->clearPendingSession($request);

            $pesan = match ($hasil['status']) {

                'user_not_found' =>
                    'Akun pengguna tidak ditemukan.',

                'otp_not_found' =>
                    'Kode OTP tidak ditemukan atau sudah digunakan.',

                'max_attempts' =>
                    'Batas percobaan OTP telah habis.',

                'expired' =>
                    'Kode OTP sudah kedaluwarsa.',

                'inactive' =>
                    'Akun tidak aktif.',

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

            SecurityLogger::record(
                $user ? (int) $user->id : null,
                'otp.session_rejected',
                'Sesi login ditolak karena akun tidak ditemukan atau tidak aktif setelah verifikasi OTP.',
                $ipAddress,
                'critical'
            );

            $this->clearPendingSession($request);

            return redirect('/login')->withErrors([
                'email' =>
                    'Akun tidak aktif. Silakan hubungi Administrator.'
            ]);
        }

        // --------------------------------------
        // LOGIN RESMI SETELAH OTP BENAR
        // --------------------------------------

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

        // Mencatat keberhasilan verifikasi OTP
        SecurityLogger::record(
            (int) $user->id,
            'otp.verified',
            'Verifikasi OTP berhasil dan pengguna berhasil melakukan login.',
            $ipAddress,
            'info'
        );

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
