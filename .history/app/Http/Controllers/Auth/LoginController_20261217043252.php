
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginOtpMail;
use App\Mail\LoginSecurityAlertMail;
use App\Services\SecurityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Throwable;

class LoginController extends Controller
{
    // ==========================================
    // BATAS KEAMANAN LOGIN
    // ==========================================

    private const BATAS_LOGIN_AKUN = 4;
    private const BATAS_LOGIN_IP = 10;
    private const DURASI_KUNCI_DETIK = 60;

    // ==========================================
    // MENAMPILKAN HALAMAN LOGIN
    // ==========================================

    public function showLoginForm(): View|RedirectResponse
    {
        if (session()->has('pending_otp_user_id')) {
            return redirect('/verifikasi-otp');
        }

        return view('auth.login');
    }

    // ==========================================
    // PROSES LOGIN
    // ==========================================

    public function login(Request $request): RedirectResponse
    {
        // --------------------------------------
        // VALIDASI INPUT
        // --------------------------------------

        $validator = Validator::make(
            $request->all(),
            [
                'email' => ['required', 'string', 'email', 'max:150'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Password wajib diisi.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $email = trim($request->input('email'));
        $password = $request->input('password');

        // --------------------------------------
        // MEMERIKSA ALAMAT IP
        // --------------------------------------

        $ipAddress = $request->ip();

        if (
            !is_string($ipAddress) ||
            !filter_var($ipAddress, FILTER_VALIDATE_IP)
        ) {
            Log::warning(
                'Login CuacaPintar: alamat IP tidak valid.'
            );

            return back()->withErrors([
                'email' => 'Tidak dapat memverifikasi koneksi. Silakan coba lagi.'
            ])->withInput($request->only('email'));
        }

        // OTP enam digit
        $kodeOTP = (string) random_int(100000, 999999);

        // ======================================
        // TRANSAKSI PEMERIKSAAN LOGIN
        // ======================================

        try {

            $hasil = DB::transaction(function () use (
                $email,
                $password,
                $ipAddress,
                $kodeOTP
            ) {

                // ----------------------------------
                // MEMBUAT CATATAN IP JIKA BELUM ADA
                // ----------------------------------

                DB::table('login_ip_limits')->insertOrIgnore([
                    'ip_address' => $ipAddress,
                    'attempts' => 0,
                    'locked_until' => null,
                    'updated_at' => now(),
                ]);

                // ----------------------------------
                // MENGUNCI CATATAN IP
                // ----------------------------------

                $catatanIP = DB::table('login_ip_limits')
                    ->select('attempts', 'locked_until')
                    ->selectRaw("
                        CASE
                            WHEN locked_until > UTC_TIMESTAMP()
                            THEN TIMESTAMPDIFF(
                                SECOND,
                                UTC_TIMESTAMP(),
                                locked_until
                            )
                            ELSE 0
                        END AS sisa_detik
                    ")
                    ->where('ip_address', $ipAddress)
                    ->lockForUpdate()
                    ->first();

                if (!$catatanIP) {
                    throw new RuntimeException(
                        'Catatan keamanan IP tidak ditemukan.'
                    );
                }

                // ----------------------------------
                // MEMERIKSA PENGUNCIAN IP
                // ----------------------------------

                if ((int) $catatanIP->sisa_detik > 0) {
                    return [
                        'status' => 'ip_locked',
                        'seconds' => (int) $catatanIP->sisa_detik,
                    ];
                }

                // ----------------------------------
                // MENCARI AKUN BERDASARKAN EMAIL
                // ----------------------------------

                $user = DB::table('users')
                    ->where('email', $email)
                    ->lockForUpdate()
                    ->first();

                // ----------------------------------
                // EMAIL TIDAK ADA ATAU AKUN TIDAK AKTIF
                // ----------------------------------

                if (!$user || $user->status !== 'aktif') {

                    $ipTerkunci = $this->catatPercobaanIP(
                        $ipAddress,
                        (int) $catatanIP->attempts
                    );

                    if ($ipTerkunci) {
                        return [
                            'status' => 'ip_locked',
                            'seconds' => self::DURASI_KUNCI_DETIK,
                            'user_id' => $user ? (int) $user->id : null,
                        ];
                    }

                    return [
                        'status' => 'invalid_credentials',
                        'user_id' => $user ? (int) $user->id : null,
                    ];
                }

                // ----------------------------------
                // MEMBUAT CATATAN PERCOBAAN AKUN
                // ----------------------------------

                DB::table('login_attempt_limits')->insertOrIgnore([
                    'user_id' => $user->id,
                    'attempts' => 0,
                    'locked_until' => null,
                    'updated_at' => now(),
                ]);

                // ----------------------------------
                // MENGUNCI CATATAN AKUN
                // ----------------------------------

                $catatanAkun = DB::table('login_attempt_limits')
                    ->select('attempts', 'locked_until')
                    ->selectRaw("
                        CASE
                            WHEN locked_until > UTC_TIMESTAMP()
                            THEN TIMESTAMPDIFF(
                                SECOND,
                                UTC_TIMESTAMP(),
                                locked_until
                            )
                            ELSE 0
                        END AS sisa_detik
                    ")
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->first();

                if (!$catatanAkun) {
                    throw new RuntimeException(
                        'Catatan keamanan akun tidak ditemukan.'
                    );
                }

                // ----------------------------------
                // MEMERIKSA PENGUNCIAN AKUN
                // ----------------------------------

                if ((int) $catatanAkun->sisa_detik > 0) {
                    return [
                        'status' => 'account_locked',
                        'seconds' => (int) $catatanAkun->sisa_detik,
                        'email' => $user->email,
                        'alert' => false,
                        'user_id' => (int) $user->id,
                    ];
                }

                // ----------------------------------
                // MEMERIKSA PASSWORD
                // ----------------------------------

                if (!Hash::check($password, $user->password)) {

                    // Mencatat percobaan akun
                    $akunTerkunci = $this->catatPercobaanAkun(
                        (int) $user->id,
                        (int) $catatanAkun->attempts
                    );

                    // Mencatat percobaan IP
                    $ipTerkunci = $this->catatPercobaanIP(
                        $ipAddress,
                        (int) $catatanIP->attempts
                    );

                    if ($akunTerkunci) {
                        return [
                            'status' => 'account_locked',
                            'seconds' => self::DURASI_KUNCI_DETIK,
                            'email' => $user->email,
                            'alert' => true,
                            'user_id' => (int) $user->id,
                        ];
                    }

                    if ($ipTerkunci) {
                        return [
                            'status' => 'ip_locked',
                            'seconds' => self::DURASI_KUNCI_DETIK,
                            'user_id' => (int) $user->id,
                        ];
                    }

                    return [
                        'status' => 'invalid_credentials',
                        'user_id' => (int) $user->id,
                    ];
                }

                // ==================================
                // PASSWORD BENAR
                // RESET PENGHITUNG PERCOBAAN
                // ==================================

                DB::table('login_attempt_limits')
                    ->where('user_id', $user->id)
                    ->update([
                        'attempts' => 0,
                        'locked_until' => null,
                        'updated_at' => now(),
                    ]);

                DB::table('login_ip_limits')
                    ->where('ip_address', $ipAddress)
                    ->update([
                        'attempts' => 0,
                        'locked_until' => null,
                        'updated_at' => now(),
                    ]);

                // ==================================
                // MENGHAPUS OTP LAMA
                // ==================================

                DB::table('user_otps')
                    ->where('user_id', $user->id)
                    ->delete();

                // ==================================
                // MENYIMPAN OTP BARU
                // ==================================

                $otpId = DB::table('user_otps')->insertGetId([
                    'user_id' => $user->id,
                    'otp_hash' => Hash::make($kodeOTP),
                    'expires_at' => now()->addMinutes(5),
                    'attempts' => 0,
                    'used_at' => null,
                    'created_at' => now(),
                ]);

                if (!$otpId) {
                    throw new RuntimeException(
                        'Gagal menyimpan kode OTP.'
                    );
                }

                return [
                    'status' => 'otp_ready',
                    'otp_id' => $otpId,
                    'user_id' => (int) $user->id,
                    'email' => $user->email,
                ];
            });

        } catch (Throwable $e) {

            Log::error('Login CuacaPintar gagal diproses.', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'email' => 'Terjadi kesalahan sistem. Silakan coba kembali.'
            ])->withInput($request->only('email'));
        }

        // ======================================
        // MENCATAT IP YANG TERKUNCI
        // ======================================

        if ($hasil['status'] === 'ip_locked') {

            SecurityLogger::record(
                isset($hasil['user_id'])
                    ? (int) $hasil['user_id']
                    : null,
                'login.ip_blocked',
                'Percobaan login dibatasi karena alamat IP melewati batas percobaan atau masih dalam masa penguncian.',
                $ipAddress,
                'warning'
            );

            $sisa = (int) ($hasil['seconds'] ?? 60);

            return back()->withErrors([
                'email' =>
                    'Terlalu banyak percobaan login dari jaringan Anda. ' .
                    'Silakan tunggu ' . $sisa .
                    ' detik sebelum mencoba kembali.'
            ])->withInput($request->only('email'));
        }

        // ======================================
        // MENANGANI AKUN YANG TERKUNCI
        // ======================================

        if ($hasil['status'] === 'account_locked') {

            SecurityLogger::record(
                (int) $hasil['user_id'],
                !empty($hasil['alert'])
                    ? 'account.locked'
                    : 'login.blocked_account',
                !empty($hasil['alert'])
                    ? 'Akun dikunci sementara karena terlalu banyak percobaan password yang salah.'
                    : 'Login ditolak karena akun masih dalam masa penguncian.',
                $ipAddress,
                !empty($hasil['alert']) ? 'critical' : 'warning'
            );

            $sisa = (int) ($hasil['seconds'] ?? 60);

            $pesan = 'Akun sedang dikunci sementara. Silakan tunggu ' .
                $sisa . ' detik sebelum mencoba kembali.';

            // ----------------------------------
            // MENGIRIM PERINGATAN KEAMANAN
            // HANYA SAAT PENGUNCIAN BARU
            // ----------------------------------

            if (!empty($hasil['alert'])) {

                try {

                    Mail::to($hasil['email'])->send(
                        new LoginSecurityAlertMail(
                            now()->format('d-m-Y H:i:s'),
                            $ipAddress
                        )
                    );

                    $pesan .=
                        ' Peringatan keamanan telah dikirim ke email akun Anda.';

                } catch (Throwable $e) {

                    Log::error(
                        'Gagal mengirim peringatan keamanan login.',
                        [
                            'message' => $e->getMessage(),
                            'user_id' => $hasil['user_id'],
                        ]
                    );
                }
            }

            return back()->withErrors([
                'email' => $pesan
            ])->withInput($request->only('email'));
        }

        // ======================================
        // MENANGANI LOGIN GAGAL
        // ======================================

        if ($hasil['status'] === 'invalid_credentials') {

            SecurityLogger::record(
                isset($hasil['user_id'])
                    ? (int) $hasil['user_id']
                    : null,
                'login.failed',
                'Percobaan login gagal karena email tidak ditemukan, akun tidak aktif, atau password tidak sesuai.',
                $ipAddress,
                'warning'
            );

            return back()->withErrors([
                'email' => 'Email atau password salah.'
            ])->withInput($request->only('email'));
        }

        // ======================================
        // MEMASTIKAN OTP SIAP DIKIRIM
        // ======================================

        if (
            $hasil['status'] !== 'otp_ready' ||
            empty($hasil['otp_id']) ||
            empty($hasil['user_id']) ||
            empty($hasil['email'])
        ) {
            Log::error('Status pemeriksaan login tidak dikenali.', [
                'status' => $hasil['status'] ?? null,
            ]);

            return back()->withErrors([
                'email' => 'Proses login tidak dapat dilanjutkan. Silakan coba kembali.'
            ])->withInput($request->only('email'));
        }

        // ======================================
        // MENGIRIM OTP MELALUI GMAIL
        // ======================================

        try {

            Mail::to($hasil['email'])->send(
                new LoginOtpMail($kodeOTP, 5)
            );

        } catch (Throwable $e) {

            // Hapus OTP apabila email gagal dikirim
            DB::table('user_otps')
                ->where('id', $hasil['otp_id'])
                ->where('user_id', $hasil['user_id'])
                ->delete();

            Log::error('Pengiriman OTP gagal.', [
                'message' => $e->getMessage(),
                'user_id' => $hasil['user_id'],
            ]);

            // Catat kegagalan pengiriman OTP
            SecurityLogger::record(
                (int) $hasil['user_id'],
                'otp.delivery_failed',
                'Pengiriman kode OTP gagal dilakukan.',
                $ipAddress,
                'warning'
            );

            return back()->withErrors([
                'email' =>
                    'Kode OTP gagal dikirim. Periksa konfigurasi email dan coba lagi.'
            ])->withInput($request->only('email'));
        }

        // ======================================
        // MENCATAT OTP BERHASIL DIKIRIM
        // ======================================

        SecurityLogger::record(
            (int) $hasil['user_id'],
            'otp.sent',
            'Kode OTP berhasil dikirim untuk proses verifikasi login.',
            $ipAddress,
            'info'
        );

        // ======================================
        // MENYIAPKAN SESSION SEMENTARA OTP
        // ======================================

        $request->session()->regenerate();

        $request->session()->put([
            'pending_otp_user_id' => $hasil['user_id'],
            'pending_otp_email' => $hasil['email'],
        ]);

        // Belum melakukan Auth::login().
        // Login resmi dilakukan setelah OTP benar.

        return redirect('/verifikasi-otp')->with(
            'success',
            'Kode OTP telah dikirim ke email Anda. Silakan periksa kotak masuk.'
        );
    }

    // ==========================================
    // MENCATAT KEGAGALAN BERDASARKAN IP
    // ==========================================

    private function catatPercobaanIP(
        string $ipAddress,
        int $attempts
    ): bool {

        $jumlah = $attempts + 1;

        if ($jumlah >= self::BATAS_LOGIN_IP) {

            DB::table('login_ip_limits')
                ->where('ip_address', $ipAddress)
                ->update([
                    'attempts' => 0,
                    'locked_until' => DB::raw(
                        'DATE_ADD(UTC_TIMESTAMP(), INTERVAL 1 MINUTE)'
                    ),
                    'updated_at' => now(),
                ]);

            return true;
        }

        DB::table('login_ip_limits')
            ->where('ip_address', $ipAddress)
            ->update([
                'attempts' => $jumlah,
                'locked_until' => null,
                'updated_at' => now(),
            ]);

        return false;
    }

    // ==========================================
    // MENCATAT KEGAGALAN BERDASARKAN AKUN
    // ==========================================

    private function catatPercobaanAkun(
        int $userId,
        int $attempts
    ): bool {

        $jumlah = $attempts + 1;

        if ($jumlah >= self::BATAS_LOGIN_AKUN) {

            DB::table('login_attempt_limits')
                ->where('user_id', $userId)
                ->update([
                    'attempts' => 0,
                    'locked_until' => DB::raw(
                        'DATE_ADD(UTC_TIMESTAMP(), INTERVAL 1 MINUTE)'
                    ),
                    'updated_at' => now(),
                ]);

            return true;
        }

        DB::table('login_attempt_limits')
            ->where('user_id', $userId)
            ->update([
                'attempts' => $jumlah,
                'locked_until' => null,
                'updated_at' => now(),
            ]);

        return false;
    }
}
