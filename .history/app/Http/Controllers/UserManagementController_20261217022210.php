<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Menampilkan daftar pengguna.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:admin,user'],
            'status' => ['nullable', 'in:aktif,nonaktif,terkunci'],
        ]);

        $search = trim($validated['search'] ?? '');
        $role = $validated['role'] ?? '';
        $status = $validated['status'] ?? '';

        $query = DB::table('users')
            ->select([
                'id',
                'nama',
                'email',
                'role',
                'status',
                'created_at',
            ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($role !== '') {
            $query->where('role', $role);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $users = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalUsers = DB::table('users')->count();

        $totalAdmin = DB::table('users')
            ->where('role', 'admin')
            ->count();

        $totalUser = DB::table('users')
            ->where('role', 'user')
            ->count();

        $totalAktif = DB::table('users')
            ->where('status', 'aktif')
            ->count();

        return view('admin.users.index', compact(
            'users',
            'search',
            'role',
            'status',
            'totalUsers',
            'totalAdmin',
            'totalUser',
            'totalAktif'
        ));
    }

    /**
     * Menampilkan formulir tambah pengguna.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request): RedirectResponse
    {
        // Merapikan input sebelum validasi.
        $request->merge([
            'nama' => trim((string) $request->input('nama')),
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate(
            [
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'role' => ['required', 'in:admin,user'],
                'status' => ['required', 'in:aktif,nonaktif,terkunci'],
            ],
            [
                'nama.required' => 'Nama pengguna wajib diisi.',
                'nama.max' => 'Nama maksimal 100 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email tersebut sudah terdaftar.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
                'role.required' => 'Role pengguna wajib dipilih.',
                'status.required' => 'Status akun wajib dipilih.',
            ]
        );

        // Menyimpan akun baru.
        DB::table('users')->insert([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $validated['status'],
            'two_factor_enabled' => 1,
            'email_verified_at' => null,
            'session_token_hash' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna baru berhasil ditambahkan.');
    }


    /**
     * Menampilkan formulir edit pengguna.
     */
    public function edit(Request $request, int $id): View
    {
        $user = DB::table('users')
            ->select([
                'id',
                'nama',
                'email',
                'role',
                'status',
                'created_at',
            ])
            ->where('id', $id)
            ->first();

        abort_unless($user, 404, 'Pengguna tidak ditemukan.');

        // Administrator tidak boleh mengedit akunnya sendiri.
        if ((int) $user->id === (int) $request->user()->getAuthIdentifier()) {
            abort(403, 'Akun administrator yang sedang digunakan tidak dapat diedit melalui menu ini.');
        }

        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $user = DB::table('users')
            ->where('id', $id)
            ->first();

        abort_unless($user, 404, 'Pengguna tidak ditemukan.');

        // Melindungi akun administrator yang sedang digunakan.
        if ((int) $user->id === (int) $request->user()->getAuthIdentifier()) {
            abort(403, 'Kamu tidak dapat mengubah akun administrator yang sedang digunakan.');
        }

        // Merapikan input.
        $request->merge([
            'nama' => trim((string) $request->input('nama')),
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        // Validasi data.
        $validated = $request->validate(
            [
                'nama' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:150',
                    Rule::unique('users', 'email')->ignore($id, 'id'),
                ],
                'password' => ['nullable', 'string', 'min:8', 'confirmed'],
                'role' => ['required', 'in:admin,user'],
                'status' => ['required', 'in:aktif,nonaktif,terkunci'],
            ],
            [
                'nama.required' => 'Nama pengguna wajib diisi.',
                'nama.max' => 'Nama maksimal 100 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email tersebut sudah digunakan.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
                'role.required' => 'Role wajib dipilih.',
                'status.required' => 'Status akun wajib dipilih.',
            ]
        );

        // Memastikan administrator aktif terakhir tidak dinonaktifkan.
        $menonaktifkanAdminAktif =
            $user->role === 'admin' &&
            $user->status === 'aktif' &&
            !(
                $validated['role'] === 'admin' &&
                $validated['status'] === 'aktif'
            );

        if ($menonaktifkanAdminAktif) {

            $jumlahAdminAktif = DB::table('users')
                ->where('role', 'admin')
                ->where('status', 'aktif')
                ->count();

            if ($jumlahAdminAktif <= 1) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'status' => 'Administrator aktif terakhir tidak boleh dinonaktifkan atau diturunkan role-nya.',
                    ]);
            }
        }

        // Memeriksa perubahan data penting.
        $emailBerubah = $validated['email'] !== $user->email;

        $roleBerubah = $validated['role'] !== $user->role;

        $statusBerubah = $validated['status'] !== $user->status;

        $passwordBerubah = !empty($validated['password']);

        $perubahanKeamanan =
            $emailBerubah ||
            $roleBerubah ||
            $statusBerubah ||
            $passwordBerubah;

        // Menyiapkan data yang diperbarui.
        $dataUpdate = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
            'updated_at' => now(),
        ];

        // Password hanya diubah jika kolom diisi.
        if ($passwordBerubah) {
            $dataUpdate['password'] = Hash::make(
                $validated['password']
            );
        }

        // Email baru harus diverifikasi kembali.
        if ($emailBerubah) {
            $dataUpdate['email_verified_at'] = null;
        }

        // Mencabut sesi lama jika ada perubahan keamanan.
        if ($perubahanKeamanan) {
            $dataUpdate['session_token_hash'] = null;
        }

        DB::transaction(function () use ($id, $dataUpdate) {
            DB::table('users')
                ->where('id', $id)
                ->update($dataUpdate);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Data pengguna berhasil diperbarui.');
    }


        /**
     * Mengubah status akun pengguna.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        // Validasi status baru.
        $validated = $request->validate(
            [
                'status' => ['required', 'in:aktif,nonaktif,terkunci'],
            ],
            [
                'status.required' => 'Status akun wajib dipilih.',
                'status.in' => 'Status akun tidak valid.',
            ]
        );

        $adminId = (int) $request->user()->getAuthIdentifier();
        $statusBaru = $validated['status'];

        // Admin tidak boleh mengubah status akunnya sendiri.
        if ($adminId === $id) {
            return back()->withErrors([
                'status' => 'Kamu tidak dapat mengubah status akun yang sedang digunakan.',
            ]);
        }

        // Transaksi untuk menjaga konsistensi data.
        $hasil = DB::transaction(function () use ($id, $statusBaru) {

            // Mengunci baris administrator aktif.
            $adminAktif = DB::table('users')
                ->where('role', 'admin')
                ->where('status', 'aktif')
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            // Mengambil dan mengunci pengguna tujuan.
            $user = DB::table('users')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$user) {
                abort(404, 'Pengguna tidak ditemukan.');
            }

            // Tidak perlu memperbarui apabila status sama.
            if ($user->status === $statusBaru) {
                return 'unchanged';
            }

            // Melindungi administrator aktif terakhir.
            if (
                $user->role === 'admin' &&
                $user->status === 'aktif' &&
                $statusBaru !== 'aktif' &&
                $adminAktif->count() <= 1
            ) {
                return 'last_active_admin';
            }

            // Memperbarui status sekaligus mencabut sesi lama.
            DB::table('users')
                ->where('id', $id)
                ->update([
                    'status' => $statusBaru,
                    'session_token_hash' => null,
                    'updated_at' => now(),
                ]);

            return 'updated';
        });

        if ($hasil === 'last_active_admin') {
            return back()->withErrors([
                'status' => 'Administrator aktif terakhir tidak boleh dinonaktifkan atau dikunci.',
            ]);
        }

        if ($hasil === 'unchanged') {
            return back()->with(
                'status',
                'Status akun tidak mengalami perubahan.'
            );
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Status akun berhasil diperbarui.');
    }



    /**
     * Menghapus akun pengguna.
     */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        $adminId = (int) $request->user()->getAuthIdentifier();

        // Administrator tidak boleh menghapus akunnya sendiri.
        if ($adminId === $id) {
            return back()->withErrors([
                'delete' => 'Kamu tidak dapat menghapus akun administrator yang sedang digunakan.',
            ]);
        }

        // Transaksi untuk menjaga keamanan relasi database.
        $hasil = DB::transaction(function () use ($id) {

            // Mengunci daftar administrator aktif.
            $adminAktif = DB::table('users')
                ->where('role', 'admin')
                ->where('status', 'aktif')
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            // Mengambil dan mengunci akun yang akan dihapus.
            $user = DB::table('users')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$user) {
                return 'not_found';
            }

            // Melindungi administrator aktif terakhir.
            if (
                $user->role === 'admin' &&
                $user->status === 'aktif' &&
                $adminAktif->count() <= 1
            ) {
                return 'last_active_admin';
            }

            // Menghapus akun.
            // Data terkait akan mengikuti aturan foreign key.
            DB::table('users')
                ->where('id', $id)
                ->delete();

            return 'deleted';
        });

        // Menangani hasil penghapusan.
        if ($hasil === 'not_found') {
            abort(404, 'Pengguna tidak ditemukan.');
        }

        if ($hasil === 'last_active_admin') {
            return back()->withErrors([
                'delete' => 'Administrator aktif terakhir tidak boleh dihapus.',
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Akun pengguna berhasil dihapus.');
    }


}