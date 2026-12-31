<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Database\QueryException;

class RegistrationController extends Controller
{
    /**
     * Menampilkan halaman registrasi.
     */
    public function show(): View|RedirectResponse
    {
        if (session()->has('pending_otp_user_id')) {
            return redirect()->route('otp.form');
        }

        if (Auth::check()) {
            return $this->redirectUser();
        }

        return view('auth.register');
    }

    /**
     * Memproses pendaftaran pengguna baru.
     */
    public function store(Request $request): RedirectResponse
    {
        if (session()->has('pending_otp_user_id')) {
            return redirect()->route('otp.form');
        }

        if (Auth::check()) {
            return $this->redirectUser();
        }

        // Normalisasi input.
        $request->merge([
            'nama' => trim((string) $request->input('nama')),
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        // Validasi data pendaftaran.
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email'),
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(10)->mixedCase()->numbers(),
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',

            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        try {

            $userId = DB::transaction(function () use ($validated) {

                return DB::table('users')->insertGetId([
                    'nama' => $validated['nama'],
                    'email' => $validated['email'],

                    // Password wajib di-hash.
                    'password' => Hash::make($validated['password']),

                    // Registrasi publik hanya boleh membuat User.
                    'role' => 'user',

                    // Akun baru dapat menggunakan proses login OTP.
                    'status' => 'aktif',
                    'two_factor_enabled' => 1,

                    // Sesi hanya dibuat setelah login dan OTP berhasil.
                    'session_token_hash' => null,

                    // Verifikasi email tetap mengikuti proses autentikasi.
                    'email_verified_at' => null,

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        } catch (QueryException $e) {

            // Perlindungan tambahan jika terjadi pendaftaran
            // dengan email yang sama secara bersamaan.
            if (($e->errorInfo[1] ?? null) === 1062) {
                return back()
                    ->withErrors([
                        'email' => 'Email sudah digunakan oleh akun lain.',
                    ])
                    ->withInput($request->only('nama', 'email'));
            }

            Log::error('Proses registrasi CuacaPintar gagal.', [
                'exception' => get_class($e),
            ]);

            return back()
                ->withErrors([
                    'register' => 'Pendaftaran gagal diproses. Silakan coba kembali.',
                ])
                ->withInput($request->only('nama', 'email'));
        }

        Log::info('Pengguna baru berhasil melakukan registrasi.', [
            'user_id' => $userId,
        ]);

        return redirect()
            ->route('login')
            ->with(
                'status',
                'Pendaftaran berhasil. Silakan login menggunakan akun baru dan verifikasi OTP.'
            );
    }

    /**
     * Mengarahkan pengguna yang sudah login ke dashboard sesuai role.
     */
    private function redirectUser(): RedirectResponse
    {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }
}