<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\SecurityLogController;
use App\Http\Controllers\CuacaController;
use App\Http\Controllers\Auth\RegistrationController;


// Halaman utama
Route::get('/', function () {
    return redirect('/login');
});

// Autentikasi login
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.proses');

    // ==========================================
// REGISTRASI PENGGUNA BARU
// ==========================================

Route::get('/register', [
    RegistrationController::class,
    'show'
])
    ->middleware('throttle:20,1')
    ->name('register');

Route::post('/register', [
    RegistrationController::class,
    'store'
])
    ->middleware('throttle:5,1')
    ->name('register.store');

// Verifikasi OTP
Route::get('/verifikasi-otp', [OtpController::class, 'show'])
    ->name('otp.form');

Route::post('/verifikasi-otp', [OtpController::class, 'verify'])
    ->name('otp.verify');



// ==========================================
// DASHBOARD DAN PERLINDUNGAN AKSES
// ==========================================

Route::middleware([
    'auth',
    'active',
    'single.session',
    'idle.timeout',
])->group(function () {


    // ==========================================
    // CATATAN KEAMANAN
    // ==========================================

    Route::get('/admin/keamanan', [
        SecurityLogController::class,
        'index'
    ])
        ->middleware('role:admin')
        ->name('admin.security.index');


    // ==========================================
    // HAPUS PENGGUNA
    // ==========================================

    Route::delete('/admin/users/{id}', [
        UserManagementController::class,
        'destroy'
    ])
        ->middleware('role:admin')
        ->name('admin.users.destroy');


    // ==========================================
    // PENGELOLAAN STATUS AKUN
    // ==========================================

    Route::patch('/admin/users/{id}/status', [
        UserManagementController::class,
        'updateStatus'
    ])
        ->middleware('role:admin')
        ->name('admin.users.status');

    // Dashboard khusus administrator
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    // Manajemen pengguna khusus administrator
    Route::get('/admin/users', [UserManagementController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.users.index');

    // Dashboard khusus pengguna biasa
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:user')
        ->name('dashboard');

    // ==========================================
    // FITUR PREDIKSI CUACA PENGGUNA
    // ==========================================

    // Menampilkan halaman pencarian cuaca
    Route::get('/prediksi-cuaca', [
        CuacaController::class,
        'index'
    ])
        ->middleware('role:user')
        ->name('cuaca.prediksi');

    // Memproses lokasi yang dipilih pengguna
    Route::post('/prediksi-cuaca/pilih', [
        CuacaController::class,
        'pilihLokasi'
    ])
        ->middleware('role:user')
        ->name('cuaca.pilih-lokasi');

    // ==========================================
    // TAMBAH PENGGUNA
    // ==========================================

    // Menampilkan formulir tambah pengguna
    Route::get('/admin/users/create', [
        UserManagementController::class,
        'create'
    ])
        ->middleware('role:admin')
        ->name('admin.users.create');

    // Menyimpan pengguna baru
    Route::post('/admin/users', [
        UserManagementController::class,
        'store'
    ])
        ->middleware('role:admin')
        ->name('admin.users.store');

    // ==========================================
    // EDIT DAN UPDATE PENGGUNA
    // ==========================================

    // Menampilkan formulir edit pengguna
    Route::get('/admin/users/{id}/edit', [
        UserManagementController::class,
        'edit'
    ])
        ->middleware('role:admin')
        ->name('admin.users.edit');

    // Menyimpan perubahan pengguna
    Route::put('/admin/users/{id}', [
        UserManagementController::class,
        'update'
    ])
        ->middleware('role:admin')
        ->name('admin.users.update');
});

// ==========================================
// LOGOUT PENGGUNA
// ==========================================

Route::post('/logout', [LogoutController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
