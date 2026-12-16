<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect('/login');
});

// Login, Logout, dan Reset Password
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [LoginController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [LoginController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [LoginController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [LoginController::class, 'resetPassword'])->name('password.update');

// Area Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard']);

    // Data Pemilik
    Route::get('/admin/pemilik', [PemilikController::class, 'index']);
    Route::get('/admin/pemilik/create', [PemilikController::class, 'create']);
    Route::post('/admin/pemilik', [PemilikController::class, 'store']);
    Route::get('/admin/pemilik/{id}/edit', [PemilikController::class, 'edit']);
    Route::put('/admin/pemilik/{id}', [PemilikController::class, 'update']);
    Route::delete('/admin/pemilik/{id}', [PemilikController::class, 'destroy']);

    // Data Pasien
    Route::get('/admin/pasien', [PasienController::class, 'index']);
    Route::get('/admin/pasien/create', [PasienController::class, 'create']);
    Route::post('/admin/pasien', [PasienController::class, 'store']);
    Route::post('/admin/pemilik/from-pasien', [PemilikController::class, 'storeFromPasien']);
    Route::get('/admin/pasien/{id}/edit', [PasienController::class, 'edit']);
    Route::put('/admin/pasien/{id}', [PasienController::class, 'update']);
    Route::delete('/admin/pasien/{id}', [PasienController::class, 'destroy']);

    // Data Kunjungan
    Route::get('/admin/kunjungan', [KunjunganController::class, 'index']);
    Route::get('/admin/kunjungan/create', [KunjunganController::class, 'create']);
    Route::post('/admin/kunjungan', [KunjunganController::class, 'store']);
    Route::get('/admin/kunjungan/{id}/edit', [KunjunganController::class, 'edit']);
    Route::put('/admin/kunjungan/{id}', [KunjunganController::class, 'update']);
    Route::delete('/admin/kunjungan/{id}', [KunjunganController::class, 'destroy']);

    // Invoice
    Route::get('/admin/invoice', [InvoiceController::class, 'index']);
    Route::get('/admin/invoice/{id}/create', [InvoiceController::class, 'create']);
    Route::post('/admin/invoice/{id}', [InvoiceController::class, 'store']);
    Route::get('/admin/invoice/{id}', [InvoiceController::class, 'show']);
    Route::patch('/admin/invoice/{id}/lunas', [InvoiceController::class, 'tandaiLunas']);

    // Layanan Admin
    Route::get('/admin/layanan', [LayananController::class, 'index']);
    Route::get('/admin/layanan/create', [LayananController::class, 'create']);
    Route::post('/admin/layanan', [LayananController::class, 'store']);
    Route::get('/admin/layanan/{id}/edit', [LayananController::class, 'edit']);
    Route::put('/admin/layanan/{id}', [LayananController::class, 'update']);
    Route::patch('/admin/layanan/{id}/toggle-aktif', [LayananController::class, 'toggleAktif']);
});

// Area Dokter
Route::middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/dokter', [DokterController::class, 'dashboard']);

    // Kunjungan Dokter
    Route::get('/dokter/kunjungan', [DokterController::class, 'index']);
    Route::get('/dokter/kunjungan/{id}', [DokterController::class, 'show']);

    // Rekam Medis Dokter
    Route::get('/dokter/rekam-medis', [DokterController::class, 'rekamMedis']);
    Route::get('/dokter/kunjungan/{id}/rekam-medis', [DokterController::class, 'createRekamMedis']);
    Route::post('/dokter/kunjungan/{id}/rekam-medis', [DokterController::class, 'storeRekamMedis']);
    Route::get('/dokter/kunjungan/{id}/rekam-medis/edit', [DokterController::class, 'editRekamMedis']);
    Route::put('/dokter/kunjungan/{id}/rekam-medis', [DokterController::class, 'updateRekamMedis']);
    Route::get('/dokter/pasien/{id}/riwayat-rekam-medis', [DokterController::class, 'riwayatRekamMedis']);
});

// Area Owner
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/owner', [OwnerController::class, 'dashboard']);

    Route::get('/owner/akun', [UserController::class, 'index']);
    Route::get('/owner/akun/create', [UserController::class, 'create']);
    Route::post('/owner/akun', [UserController::class, 'store']);
    Route::get('/owner/akun/{user}/edit', [UserController::class, 'edit']);
    Route::put('/owner/akun/{user}', [UserController::class, 'update']);
    Route::delete('/owner/akun/{user}', [UserController::class, 'destroy']);

    Route::get('/owner/laporan-keuangan', [LaporanKeuanganController::class, 'index']);
    Route::post('/owner/laporan-keuangan/gaji-admin', [LaporanKeuanganController::class, 'simpanGajiAdmin']);
    Route::post('/owner/laporan-keuangan/pengeluaran', [LaporanKeuanganController::class, 'simpanPengeluaran']);
    Route::delete('/owner/laporan-keuangan/pengeluaran/{id}', [LaporanKeuanganController::class, 'hapusPengeluaran']);
    Route::post('/owner/laporan-keuangan/tutup-buku', [LaporanKeuanganController::class, 'tutupBuku']);
});

// Pengaturan Akun (Semua Role)
Route::middleware('auth')->group(function () {
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('pengaturan.profil');
    Route::delete('/pengaturan/foto', [PengaturanController::class, 'hapusFoto'])->name('pengaturan.foto.destroy');
    Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
});
