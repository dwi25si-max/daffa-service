<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\TeknisiController;
use App\Models\Layanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Daffa Service
|--------------------------------------------------------------------------
|
| 1. Route Halaman Guest ('/')
| 2. Route Auth: Login (/login & /auth), Register, Lupa Password, Logout
| 3. Route Admin CRUD (dilindungi middleware role:admin)
| 4. Route Pelanggan (dilindungi middleware role:pelanggan)
|
*/

// ─── Halaman Publik / Guest ───────────────────────────────────────────────────
Route::get('/', function () {
    try {
        $layanan = Layanan::with('teknisi')->orderBy('id', 'asc')->get();
    } catch (\Throwable $e) {
        $layanan = collect();
    }

    try {
        $teknisi = DB::table('teknisi')
            ->join('layanan', 'teknisi.layanan_id', '=', 'layanan.id')
            ->select('teknisi.*', 'layanan.nama_layanan as spesialisasi_layanan')
            ->where('teknisi.status', 'Aktif')
            ->orderBy('teknisi.id', 'asc')
            ->get();
    } catch (\Throwable $e) {
        $teknisi = collect();
    }

    return view('index', compact('layanan', 'teknisi'));
})->name('guest.home');

// ─── Route Autentikasi ────────────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Alias /auth agar link lama tetap berfungsi
Route::get('/auth', [AuthController::class, 'showLogin'])->name('auth');
Route::post('/auth', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Lupa Password
Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.forgot');
Route::post('/lupa-password', [AuthController::class, 'resetPassword'])->name('password.reset.process');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword']);

// ─── Route Pelanggan (dilindungi middleware role:pelanggan) ───────────────────
// Ditaruh sebelum Route::resource('pelanggan') agar /pelanggan/home tidak bentrok dengan pelanggan/{pelanggan}
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pelanggan/home', [AuthController::class, 'pelangganHome'])->name('pelanggan.home');
});

// ─── Route Admin (dilindungi middleware role:admin) ───────────────────────────
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('user', UserController::class);
    Route::resource('layanan', LayananController::class);
    Route::resource('teknisi', TeknisiController::class);
});

// ─── Route Demo ──────────────────────────────────────────────────────────────
Route::get('/demo-success', function () {
    return redirect()->route('pelanggan.index')
                     ->with('success', 'Operasi Berhasil!');
});
