<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\SpkController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LaporanKeuanganController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. Public Routes (Landing Page)
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'home'])->name('home');
Route::get('/katalog-mobil', [LandingController::class, 'mobil'])->name('katalog.mobil');
Route::get('/berita', [LandingController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [LandingController::class, 'beritaShow'])->name('berita.show');
Route::get('/kontak', [LandingController::class, 'kontak'])->name('kontak');

// Formulir minat rental
Route::get('/sewa-mobil', [LandingController::class, 'formMinat'])->name('public.form-minat');
Route::post('/sewa-mobil/kirim', [LandingController::class, 'simpanMinat'])->middleware('throttle:6,1')->name('public.simpan-minat');
Route::post('/sewa-mobil/cek-penyewa', [LandingController::class, 'cekPenyewa'])->middleware('throttle:10,1')->name('public.cek-penyewa'); // BARU
Route::get('/pesanan/{kode}', [LandingController::class, 'pesanan'])->name('public.pesanan');
Route::post('/pesanan/{kode}/pelunasan', [PembayaranController::class, 'pelunasan'])->middleware('throttle:6,1')->name('pesanan.pelunasan');

// Pembayaran Midtrans (publik, tanpa login)
Route::get('/bayar/{orderId}', [PembayaranController::class, 'show'])->name('bayar.show');
Route::post('/bayar/{orderId}/sinkron', [PembayaranController::class, 'sinkron'])->middleware('throttle:30,1')->name('bayar.sinkron');
Route::post('/midtrans/notifikasi', [PembayaranController::class, 'notifikasi'])->name('midtrans.notifikasi');

/*
|--------------------------------------------------------------------------
| 2. Dashboard (Admin Only)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| 3. Internal Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/global-search', [DashboardController::class, 'globalSearch'])->name('admin.global-search');

    // A. Penyewa
    Route::resource('penyewa', PenyewaController::class);
    Route::put('/penyewa/{id}/survey', [PenyewaController::class, 'updateSurvey'])->name('penyewa.survey');
    // B. Mobil
    Route::resource('mobil', MobilController::class);

    // C. Berita
    Route::resource('admin-berita', BeritaController::class)->names([
        'index'   => 'admin.berita.index',
        'create'  => 'admin.berita.create',
        'store'   => 'admin.berita.store',
        'show'    => 'admin.berita.show',
        'edit'    => 'admin.berita.edit',
        'update'  => 'admin.berita.update',
        'destroy' => 'admin.berita.destroy',
    ]);

    // D. SPK
    Route::prefix('spk')->name('spk.')->group(function () {
        Route::get('/', [SpkController::class, 'index'])->name('index');
        Route::post('/simpan', [SpkController::class, 'store'])->name('store');
        Route::put('/{id}', [SpkController::class, 'update'])->name('update');
        Route::delete('/{id}', [SpkController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/cetak', [SpkController::class, 'cetak'])->name('cetak');
    });

    // D2. Pembayaran SPK (admin)
    Route::post('/spk/{id}/pembayaran', [PembayaranController::class, 'buat'])->name('pembayaran.buat');
    Route::post('/spk/{id}/pembayaran-manual', [PembayaranController::class, 'catat'])->name('pembayaran.catat');
    Route::post('/spk/{id}/konfirmasi', [SpkController::class, 'konfirmasi'])->name('spk.konfirmasi');

    // D3. Servis
    Route::post('/servis', [ServisController::class, 'store'])->name('servis.store');
    Route::delete('/servis/{id}', [ServisController::class, 'destroy'])->name('servis.destroy');

    // E. Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // F. Laporan keuangan
    Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])->name('laporan.index');
    Route::get('/laporan-keuangan/export', [LaporanKeuanganController::class, 'export'])->name('laporan.export');
});

require __DIR__ . '/auth.php';