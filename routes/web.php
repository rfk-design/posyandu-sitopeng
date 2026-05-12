<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\IbuController;
use App\Http\Controllers\PelayananKbController;
use App\Http\Controllers\IbuNifasPeriksaanController;
use App\Http\Controllers\PusWusController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\BarangGiziController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\LaporanF1Controller;
use App\Http\Controllers\PengaturanController;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $pengumumans = Pengumuman::orderBy('tanggal_kegiatan', 'desc')->take(3)->get();
    return view('welcome', compact('pengumumans'));
});

// Warga (Public & Auth) Routes
Route::get('/warga/login', [App\Http\Controllers\WargaAuthController::class, 'showLoginForm'])->name('warga.login'); 
Route::post('/warga/login', [App\Http\Controllers\WargaAuthController::class, 'login'])->name('warga.login.submit');
Route::post('/warga/logout', [App\Http\Controllers\WargaAuthController::class, 'logout'])->name('warga.logout');

Route::get('/warga/dashboard', [App\Http\Controllers\WargaController::class, 'dashboard'])->name('warga.dashboard');
Route::get('/warga/cetak-pdf/{id}', [PemeriksaanController::class, 'cetakPdf'])->name('warga.cetakPdf');

Route::get('/warga/balita', [WargaController::class, 'show'])->name('warga.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('admin')->group(function () {
        Route::get('/admin/audit-trail', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('admin.audit-trail');
        Route::post('/admin/audit-trail/clear', [\App\Http\Controllers\ActivityLogController::class, 'clearOldLogs'])->name('admin.audit-trail.clear');
        
        // Arsip & Tutup Buku
        Route::get('/admin/arsip', [\App\Http\Controllers\ArsipController::class, 'index'])->name('admin.arsip.index');
        Route::post('/admin/arsip/tutup-buku', [\App\Http\Controllers\ArsipController::class, 'tutupBuku'])->name('admin.arsip.tutup-buku');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Route Master & Pelayanan
    Route::get('/balita/cetak-pdf', [BalitaController::class, 'cetakPdf'])->name('balita.cetakPdf');
    Route::post('/balita/{id}/reset-pin', [BalitaController::class, 'resetPin'])->name('balita.reset_pin');
    Route::resource('balita', BalitaController::class)->parameters(['balita' => 'balita']);

    Route::get('/pemeriksaan/cetak-pdf', [PemeriksaanController::class, 'cetakLaporan'])->name('pemeriksaan.cetakPdf');
    Route::resource('pemeriksaan', PemeriksaanController::class);

    Route::get('/ibu/cetak-pdf', [IbuController::class, 'cetakPdf'])->name('ibu.cetakPdf');
    Route::resource('ibu', IbuController::class);

    Route::get('/pelayanan-kb/cetak-pdf', [PelayananKbController::class, 'cetakPdf'])->name('pelayanan-kb.cetakPdf');
    Route::resource('pelayanan-kb', PelayananKbController::class);

    Route::get('/ibu-nifas/cetak-pdf', [IbuNifasPeriksaanController::class, 'cetakPdf'])->name('ibu-nifas.cetakPdf');
    Route::resource('ibu-nifas', IbuNifasPeriksaanController::class);

    Route::get('/pus-wus/cetak-pdf', [PusWusController::class, 'cetakPdf'])->name('pus-wus.cetakPdf');
    Route::resource('pus-wus', PusWusController::class);

    Route::resource('pengumuman', PengumumanController::class);
    Route::get('/barang-gizi/cetak-pdf', [BarangGiziController::class, 'cetakPdf'])->name('barang-gizi.cetakPdf');
    Route::resource('barang-gizi', BarangGiziController::class);
    
    // Laporan
    Route::get('/laporan/cetak-f1', [LaporanF1Controller::class, 'cetak'])->name('laporan.cetakF1');
    
    // Pengaturan
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

    // Buku Administrasi
    Route::get('/buku-administrasi/cetak', [\App\Http\Controllers\BukuAdministrasiController::class, 'cetakLaporan'])->name('buku-administrasi.cetak');
    Route::resource('buku-administrasi', \App\Http\Controllers\BukuAdministrasiController::class);
});

require __DIR__.'/auth.php';
