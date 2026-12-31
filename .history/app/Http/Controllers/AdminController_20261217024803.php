<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard administrator.
     */
    public function index(Request $request): View
    {
        // Mengambil data administrator yang sedang login.
        $admin = $request->user();

        // Menghitung seluruh pengguna.
        $totalUsers = DB::table('users')->count();

        // Menghitung jumlah administrator.
        $totalAdmin = DB::table('users')
            ->where('role', 'admin')
            ->count();

        // Menghitung jumlah pengguna biasa.
        $totalUser = DB::table('users')
            ->where('role', 'user')
            ->count();

        // Menghitung akun aktif.
        $totalAktif = DB::table('users')
            ->where('status', 'aktif')
            ->count();

        // Menghitung akun nonaktif.
        $totalNonaktif = DB::table('users')
            ->where('status', 'nonaktif')
            ->count();

        // Menghitung akun terkunci.
        $totalTerkunci = DB::table('users')
            ->where('status', 'terkunci')
            ->count();

        return view('admin.dashboard', compact(
            'admin',
            'totalUsers',
            'totalAdmin',
            'totalUser',
            'totalAktif',
            'totalNonaktif',
            'totalTerkunci'
        ));
    }
}
