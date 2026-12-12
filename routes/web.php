<?php

use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\JadwalDokterController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dokter\PemeriksaanController as DokterPemeriksaanController;
use App\Http\Controllers\Pasien\JanjiTemuController as PasienJanjiTemuController;
use App\Http\Controllers\Pasien\RiwayatController as PasienRiwayatController;
use App\Http\Controllers\Resepsionis\JanjiTemuController as ResepsionisJanjiTemuController;
use App\Http\Controllers\Resepsionis\PembayaranController as ResepsionisPembayaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function (): void {
            Route::resource('users', UserController::class)->except(['show']);
            Route::resource('dokter', DokterController::class)->except(['show']);
            Route::resource('jadwal-dokter', JadwalDokterController::class)->except(['show']);
            Route::resource('obat', ObatController::class)->except(['show']);
            Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
            Route::get('/laporan/pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.pdf');
        });

    Route::middleware('role:pasien')
        ->prefix('pasien')
        ->name('pasien.')
        ->group(function (): void {
            Route::get('/jadwal', [PasienJanjiTemuController::class, 'jadwal'])->name('jadwal');
            Route::get('/janji-temu', [PasienJanjiTemuController::class, 'index'])->name('janji-temu.index');
            Route::get('/janji-temu/create', [PasienJanjiTemuController::class, 'create'])->name('janji-temu.create');
            Route::post('/janji-temu', [PasienJanjiTemuController::class, 'store'])->name('janji-temu.store');
            Route::patch('/janji-temu/{janjiTemu}/batal', [PasienJanjiTemuController::class, 'batal'])->name('janji-temu.batal');
            Route::get('/riwayat', [PasienRiwayatController::class, 'index'])->name('riwayat.index');
            Route::get('/riwayat/{janjiTemu}', [PasienRiwayatController::class, 'show'])->name('riwayat.show');
            Route::get('/riwayat/{janjiTemu}/resep-pdf', [PasienRiwayatController::class, 'cetakResep'])->name('riwayat.resep-pdf');
        });

    Route::middleware('role:dokter')
        ->prefix('dokter')
        ->name('dokter.')
        ->group(function (): void {
            Route::get('/pemeriksaan', [DokterPemeriksaanController::class, 'index'])->name('pemeriksaan.index');
            Route::get('/pemeriksaan/{janjiTemu}/periksa', [DokterPemeriksaanController::class, 'create'])->name('pemeriksaan.create');
            Route::post('/pemeriksaan/{janjiTemu}', [DokterPemeriksaanController::class, 'store'])->name('pemeriksaan.store');
            Route::get('/pemeriksaan/{janjiTemu}', [DokterPemeriksaanController::class, 'show'])->name('pemeriksaan.show');
            Route::get('/pasien/{pasien}/riwayat', [DokterPemeriksaanController::class, 'riwayatPasien'])->name('pasien.riwayat');
        });

    Route::middleware('role:resepsionis')
        ->prefix('resepsionis')
        ->name('resepsionis.')
        ->group(function (): void {
            Route::get('/janji-temu', [ResepsionisJanjiTemuController::class, 'index'])->name('janji-temu.index');
            Route::patch('/janji-temu/{janjiTemu}/konfirmasi', [ResepsionisJanjiTemuController::class, 'konfirmasi'])->name('janji-temu.konfirmasi');
            Route::patch('/janji-temu/{janjiTemu}/batal', [ResepsionisJanjiTemuController::class, 'batal'])->name('janji-temu.batal');
            Route::get('/pembayaran', [ResepsionisPembayaranController::class, 'index'])->name('pembayaran.index');
            Route::get('/pembayaran/create', [ResepsionisPembayaranController::class, 'create'])->name('pembayaran.create');
            Route::post('/pembayaran', [ResepsionisPembayaranController::class, 'store'])->name('pembayaran.store');
            Route::patch('/pembayaran/{pembayaran}/bayar', [ResepsionisPembayaranController::class, 'bayar'])->name('pembayaran.bayar');
        });
});
