
<?php

namespace App\Http\Controllers;

use App\Services\SecurityLogger;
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
        // --------------------------------------
        // MENGAMBIL DATA ADMINISTRATOR
        // --------------------------------------

        $adminId = (int) $request->user()->getAuthIdentifier();
        $ipAddress = $request->ip();

        // --------------------------------------
        // MERAPIKAN INPUT
        // --------------------------------------

        $request->merge([
            'nama' => trim((string) $request->input('nama')),
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),
        ]);

        // --------------------------------------
        // VALIDASI DATA
        // --------------------------------------

        $validated = $request->validate(
            [
                'nama' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:150',
                    'unique:users,email',
                ],
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                ],
                'role' => ['required', 'in:admin,user'],
                'status' => [
                    'required',
                    'in:aktif,nonaktif,terkunci',
                ],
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

        // --------------------------------------
        // MENYIMPAN PENGGUNA BARU
        // --------------------------------------

        $userId = DB::transaction(function () use ($validated) {

            return DB::table('users')->insertGetId([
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
        });

        // --------------------------------------
        // MENCATAT AKTIVITAS ADMINISTRATOR
        // --------------------------------------

        SecurityLogger::record(
            $adminId,
            'admin.user_created',
            'Administrator menambahkan pengguna baru dengan ID ' .
                $userId .
                ', role ' . $validated['role'] .
                ', dan status ' . $validated['status'] . '.',
            $ipAddress,
            $validated['role'] === 'admin' ? 'warning' : 'info'
        );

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
        if (
            (int) $user->id ===
            (int) $request->user()->getAuthIdentifier()
        ) {
            abort(
                403,
                'Akun administrator yang sedang digunakan tidak dapat diedit melalui menu ini.'
            );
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
        // --------------------------------------
        // MENGAMBIL DATA ADMINISTRATOR
        // --------------------------------------

        $adminId = (int) $request->user()->getAuthIdentifier();
        $ipAddress = $request->ip();

        // --------------------------------------
        // MERAPIKAN INPUT
        // --------------------------------------

        $request->merge([
            'nama' => trim((string) $request->input('nama')),
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),
        ]);

        // --------------------------------------
        // VALIDASI DATA
        // --------------------------------------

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
                'password' => [
                    'nullable',
                    'string',
                    'min:8',
                    'confirmed',
                ],
                'role' => ['required', 'in:admin,user'],
                'status' => [
                    'required',
                    'in:aktif,nonaktif,terkunci',
                ],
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

        // --------------------------------------
        // TRANSAKSI PEMBARUAN DATA
        // --------------------------------------

        $hasil = DB::transaction(function () use (
            $id,
            $adminId,
            $validated
        ) {

            // Mengunci seluruh administrator aktif.
            // Ini membantu menjaga konsistensi ketika ada
            // beberapa administrator melakukan perubahan bersamaan.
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
                return [
                    'status' => 'not_found',
                ];
            }

            // Melindungi akun administrator yang sedang digunakan.
            if ((int) $user->id === $adminId) {
                return [
                    'status' => 'self',
                ];
            }

            // ----------------------------------
            // MEMERIKSA PERUBAHAN DATA
            // ----------------------------------

            $namaBerubah =
                $validated['nama'] !== $user->nama;

            $emailBerubah =
                $validated['email'] !== $user->email;

            $roleBerubah =
                $validated['role'] !== $user->role;

            $statusBerubah =
                $validated['status'] !== $user->status;

            $passwordBaru = $validated['password'] ?? null;

            $passwordBerubah =
                !empty($passwordBaru) &&
                !Hash::check($passwordBaru, $user->password);

            // Daftar bagian yang berubah.
            $bagianBerubah = [];

            if ($namaBerubah) {
                $bagianBerubah[] = 'nama';
            }

            if ($emailBerubah) {
                $bagianBerubah[] = 'email';
            }

            if ($roleBerubah) {
                $bagianBerubah[] = 'role';
            }

            if ($statusBerubah) {
                $bagianBerubah[] = 'status';
            }

            if ($passwordBerubah) {
                $bagianBerubah[] = 'password';
            }

            // Tidak perlu melakukan update jika tidak ada perubahan.
            if (empty($bagianBerubah)) {
                return [
                    'status' => 'unchanged',
                ];
            }

            // ----------------------------------
            // MELINDUNGI ADMINISTRATOR AKTIF TERAKHIR
            // ----------------------------------

            $menonaktifkanAdminAktif =
                $user->role === 'admin' &&
                $user->status === 'aktif' &&
                !(
                    $validated['role'] === 'admin' &&
                    $validated['status'] === 'aktif'
                );

            if (
                $menonaktifkanAdminAktif &&
                $adminAktif->count() <= 1
            ) {
                return [
                    'status' => 'last_active_admin',
                ];
            }

            // ----------------------------------
            // MENYIAPKAN DATA PEMBARUAN
            // ----------------------------------

            $dataUpdate = [
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'status' => $validated['status'],
                'updated_at' => now(),
            ];

            // Password hanya diubah jika berbeda
            // dan kolom password diisi.
            if ($passwordBerubah) {
                $dataUpdate['password'] = Hash::make(
                    $passwordBaru
                );
            }

            // Email baru harus diverifikasi kembali.
            if ($emailBerubah) {
                $dataUpdate['email_verified_at'] = null;
            }

            // ----------------------------------
            // MENCABUT SESSION LAMA
            // ----------------------------------

            $perubahanKeamanan =
                $emailBerubah ||
                $roleBerubah ||
                $statusBerubah ||
                $passwordBerubah;

            if ($perubahanKeamanan) {
                $dataUpdate['session_token_hash'] = null;
            }

            // ----------------------------------
            // MENJALANKAN UPDATE
            // ----------------------------------

            DB::table('users')
                ->where('id', $id)
                ->update($dataUpdate);

            return [
                'status' => 'updated',
                'bagian_berubah' => $bagianBerubah,
                'perubahan_keamanan' => $perubahanKeamanan,
            ];
        });

        // --------------------------------------
        // MENANGANI HASIL TRANSAKSI
        // --------------------------------------

        if ($hasil['status'] === 'not_found') {
            abort(404, 'Pengguna tidak ditemukan.');
        }

        if ($hasil['status'] === 'self') {
            abort(
                403,
                'Kamu tidak dapat mengubah akun administrator yang sedang digunakan.'
            );
        }

        if ($hasil['status'] === 'last_active_admin') {
            return back()
                ->withInput()
                ->withErrors([
                    'status' => 'Administrator aktif terakhir tidak boleh dinonaktifkan atau diturunkan role-nya.',
                ]);
        }

        if ($hasil['status'] === 'unchanged') {
            return redirect()
                ->route('admin.users.index')
                ->with('status', 'Tidak ada perubahan data pengguna.');
        }

        // --------------------------------------
        // MENCATAT AKTIVITAS PEMBARUAN
        // --------------------------------------

        $bagianBerubah = implode(
            ', ',
            $hasil['bagian_berubah']
        );

        SecurityLogger::record(
            $adminId,
            'admin.user_updated',
            'Administrator memperbarui data pengguna ID ' .
                $id .
                '. Bagian yang diubah: ' .
                $bagianBerubah . '.',
            $ipAddress,
            $hasil['perubahan_keamanan'] ? 'warning' : 'info'
        );

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Mengubah status akun pengguna.
     */
    public function updateStatus(
        Request $request,
        int $id
    ): RedirectResponse {

        // --------------------------------------
        // MENGAMBIL DATA ADMINISTRATOR
        // --------------------------------------

        $adminId = (int) $request->user()->getAuthIdentifier();
        $ipAddress = $request->ip();

        // --------------------------------------
        // VALIDASI STATUS BARU
        // --------------------------------------

        $validated = $request->validate(
            [
                'status' => [
                    'required',
                    'in:aktif,nonaktif,terkunci',
                ],
            ],
            [
                'status.required' => 'Status akun wajib dipilih.',
                'status.in' => 'Status akun tidak valid.',
            ]
        );

        $statusBaru = $validated['status'];

        // --------------------------------------
        // ADMIN TIDAK BOLEH MENGUBAH DIRI SENDIRI
        // --------------------------------------

        if ($adminId === $id) {
            return back()->withErrors([
                'status' => 'Kamu tidak dapat mengubah status akun yang sedang digunakan.',
            ]);
        }

        // ======================================
        // TRANSAKSI PERUBAHAN STATUS
        // ======================================

        $hasil = DB::transaction(function () use (
            $id,
            $statusBaru,
            $adminId
        ) {

            // Mengunci seluruh administrator aktif.
            $adminAktif = DB::table('users')
                ->where('role', 'admin')
                ->where('status', 'aktif')
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            // Mengunci pengguna tujuan.
            $user = DB::table('users')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$user) {
                return [
                    'status' => 'not_found',
                ];
            }

            if ((int) $user->id === $adminId) {
                return [
                    'status' => 'self',
                ];
            }

            // Tidak memperbarui jika status sama.
            if ($user->status === $statusBaru) {
                return [
                    'status' => 'unchanged',
                ];
            }

            // Melindungi administrator aktif terakhir.
            if (
                $user->role === 'admin' &&
                $user->status === 'aktif' &&
                $statusBaru !== 'aktif' &&
                $adminAktif->count() <= 1
            ) {
                return [
                    'status' => 'last_active_admin',
                ];
            }

            // Memperbarui status dan mencabut sesi lama.
            DB::table('users')
                ->where('id', $id)
                ->update([
                    'status' => $statusBaru,
                    'session_token_hash' => null,
                    'updated_at' => now(),
                ]);

            return [
                'status' => 'updated',
                'status_lama' => $user->status,
                'status_baru' => $statusBaru,
                'role' => $user->role,
            ];
        });

        // --------------------------------------
        // MENANGANI HASIL TRANSAKSI
        // --------------------------------------

        if ($hasil['status'] === 'not_found') {
            abort(404, 'Pengguna tidak ditemukan.');
        }

        if ($hasil['status'] === 'self') {
            return back()->withErrors([
                'status' => 'Kamu tidak dapat mengubah status akun yang sedang digunakan.',
            ]);
        }

        if ($hasil['status'] === 'last_active_admin') {
            return back()->withErrors([
                'status' => 'Administrator aktif terakhir tidak boleh dinonaktifkan atau dikunci.',
            ]);
        }

        if ($hasil['status'] === 'unchanged') {
            return back()->with(
                'status',
                'Status akun tidak mengalami perubahan.'
            );
        }

        // --------------------------------------
        // MENCATAT AKTIVITAS PERUBAHAN STATUS
        // --------------------------------------

        SecurityLogger::record(
            $adminId,
            'admin.user_status_changed',
            'Administrator mengubah status pengguna ID ' .
                $id .
                ' dari ' . $hasil['status_lama'] .
                ' menjadi ' . $hasil['status_baru'] . '.',
            $ipAddress,
            'warning'
        );

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Status akun berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(
        Request $request,
        int $id
    ): RedirectResponse {

        // --------------------------------------
        // MENGAMBIL DATA ADMINISTRATOR
        // --------------------------------------

        $adminId = (int) $request->user()->getAuthIdentifier();
        $ipAddress = $request->ip();

        // --------------------------------------
        // ADMIN TIDAK BOLEH MENGHAPUS DIRI SENDIRI
        // --------------------------------------

        if ($adminId === $id) {
            return back()->withErrors([
                'delete' => 'Kamu tidak dapat menghapus akun administrator yang sedang digunakan.',
            ]);
        }

        // ======================================
        // TRANSAKSI PENGHAPUSAN PENGGUNA
        // ======================================

        $hasil = DB::transaction(function () use ($id) {

            // Mengunci seluruh administrator aktif.
            $adminAktif = DB::table('users')
                ->where('role', 'admin')
                ->where('status', 'aktif')
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            // Mengunci akun yang akan dihapus.
            $user = DB::table('users')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$user) {
                return [
                    'status' => 'not_found',
                ];
            }

            // Melindungi administrator aktif terakhir.
            if (
                $user->role === 'admin' &&
                $user->status === 'aktif' &&
                $adminAktif->count() <= 1
            ) {
                return [
                    'status' => 'last_active_admin',
                ];
            }

            // Menyimpan informasi sebelum akun dihapus.
            $dataPengguna = [
                'id' => (int) $user->id,
                'role' => $user->role,
                'status' => $user->status,
            ];

            // Menghapus akun.
            // Data relasi mengikuti aturan foreign key database.
            DB::table('users')
                ->where('id', $id)
                ->delete();

            return [
                'status' => 'deleted',
                'user' => $dataPengguna,
            ];
        });

        // --------------------------------------
        // MENANGANI HASIL TRANSAKSI
        // --------------------------------------

        if ($hasil['status'] === 'not_found') {
            abort(404, 'Pengguna tidak ditemukan.');
        }

        if ($hasil['status'] === 'last_active_admin') {
            return back()->withErrors([
                'delete' => 'Administrator aktif terakhir tidak boleh dihapus.',
            ]);
        }

        // --------------------------------------
        // MENCATAT AKTIVITAS PENGHAPUSAN
        // --------------------------------------

        SecurityLogger::record(
            $adminId,
            'admin.user_deleted',
            'Administrator menghapus pengguna ID ' .
                $hasil['user']['id'] .
                ' dengan role ' . $hasil['user']['role'] .
                ' dan status ' . $hasil['user']['status'] . '.',
            $ipAddress,
            'warning'
        );

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Akun pengguna berhasil dihapus.');
    }
}
