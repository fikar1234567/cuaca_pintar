
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    /**
     * Menampilkan daftar pengguna.
     */
    public function index(Request $request): View
    {
        // Validasi filter pencarian
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:admin,user'],
            'status' => ['nullable', 'in:aktif,nonaktif,terkunci'],
        ]);

        $search = trim($validated['search'] ?? '');

        $role = $validated['role'] ?? '';

        $status = $validated['status'] ?? '';

        // Mengambil data pengguna
        $query = DB::table('users')
            ->select([
                'id',
                'nama',
                'email',
                'role',
                'status',
                'created_at',
            ]);

        // Pencarian berdasarkan nama atau email
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filter berdasarkan role
        if ($role !== '') {
            $query->where('role', $role);
        }

        // Filter berdasarkan status
        if ($status !== '') {
            $query->where('status', $status);
        }

        // Mengambil data dengan pagination
        $users = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Statistik pengguna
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
}
