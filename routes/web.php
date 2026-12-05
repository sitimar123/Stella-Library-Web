
<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

// Katalog Utama
Route::get('/', [BukuController::class, 'index'])->name('katalog');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Sinopsis buku
Route::get('/buku/{id_buku}/sinopsis', [BukuController::class, 'sinopsis'])
    ->name('buku.sinopsis');

// Fitur yang mewajibkan login
Route::middleware('auth')->group(function () {

    // Baca dan pinjam buku
    Route::get('/buku/{id_buku}/baca', [BukuController::class, 'baca'])
        ->name('buku.baca');

    Route::post('/buku/{id_buku}/pinjam', [BukuController::class, 'pinjam'])
        ->name('buku.pinjam');

    // Dashboard Anggota
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    Route::post('/user/peminjaman/{id_pinjam}/batal', [UserDashboardController::class, 'batal'])
        ->name('user.pinjam.batal');

    // Pembayaran Denda Simulasi
    Route::get('/user/denda/{id_pinjam}', [UserDashboardController::class, 'halamanBayarDenda'])
        ->name('user.denda.bayar');

    Route::post('/user/denda/{id_pinjam}/simulasi', [UserDashboardController::class, 'simulasiBayarDenda'])
        ->name('user.denda.simulasi');

    // Dashboard Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::post('/admin/buku', [AdminDashboardController::class, 'storeBuku'])
        ->name('admin.buku.store');

    Route::get('/admin/buku/{id_buku}/edit', [AdminDashboardController::class, 'editBuku'])
        ->name('admin.buku.edit');

    Route::put('/admin/buku/{id_buku}', [AdminDashboardController::class, 'updateBuku'])
        ->name('admin.buku.update');

    Route::delete('/admin/buku/{id_buku}', [AdminDashboardController::class, 'destroyBuku'])
        ->name('admin.buku.destroy');

    Route::post('/admin/peminjaman/{id_pinjam}/setujui', [AdminDashboardController::class, 'setujuiPinjam'])
        ->name('admin.pinjam.setujui');

    Route::post('/admin/peminjaman/{id_pinjam}/tolak', [AdminDashboardController::class, 'tolakPinjam'])
        ->name('admin.pinjam.tolak');

    Route::post('/admin/peminjaman/{id_pinjam}/kembali', [AdminDashboardController::class, 'kembalikanBuku'])
        ->name('admin.pinjam.kembali');

    Route::post('/admin/pengaturan-denda', [AdminDashboardController::class, 'updateDenda'])
        ->name('admin.denda.update');
});
