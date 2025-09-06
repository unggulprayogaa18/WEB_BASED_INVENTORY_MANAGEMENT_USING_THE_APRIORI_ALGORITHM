<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\KomponenController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\AprioriController;
use App\Models\Komponen;
use App\Models\Pembelian;
use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('index'); // Mengarahkan ke index.blade.php
});

// Authentication Routes
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup');
// TAMBAHKAN ROUTE INI
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Admin & Pengelola Dashboards
Route::get('/admin/dashboard', function () {
    // Data untuk kartu statistik (tetap sama)
    $jumlahPenjualan = Penjualan::count();
    $jumlahPembelian = Pembelian::count();
    $jumlahKomponen = Komponen::count();

    // Data BARU untuk grafik penjualan per bulan (6 bulan terakhir)
    $penjualanPerBulan = Penjualan::select(
        DB::raw('YEAR(tanggaltransaksi) as year'),
        DB::raw('MONTHNAME(tanggaltransaksi) as month'),
        DB::raw('count(*) as count')
    )
        ->where('tanggaltransaksi', '>', now()->subMonths(6))
        ->groupBy('year', 'month')
        ->orderBy('year', 'asc')
        ->orderBy(DB::raw('MONTH(tanggaltransaksi)'), 'asc')
        ->get();

    // Data BARU untuk tabel transaksi terbaru
    $transaksiTerbaru = Penjualan::with('komponen') // Eager load relasi komponen
        ->latest('tanggaltransaksi') // Urutkan dari yang terbaru
        ->take(5) // Ambil 5 data teratas
        ->get();

    return view('admin.dashboard', compact(
        'jumlahPenjualan',
        'jumlahPembelian',
        'jumlahKomponen',
        'penjualanPerBulan', // <-- Kirim data baru ke view
        'transaksiTerbaru'   // <-- Kirim data baru ke view
    ));

})->name('admin.dashboard');

Route::get('/pengelola/dashboard', function () {
    return view('pengelola.dashboard'); // Mengarahkan ke views/pengelola/dashboard.blade.php
})->name('pengelola.dashboard');


## Komponen (Components) Routes - **Order Matters!**

// 1. Most specific Komponen route: Your AJAX filter!
// This MUST come BEFORE any generic /komponen/{id} or Route::resource('komponen')
Route::get('/komponen/filter-by-category', [PenjualanController::class, 'filterKomponenByCategory'])->name('komponen.filterByCategory');

// 2. If you have a separate filter for Pembelian, ensure it's also unique
Route::get('/get-komponen-by-category', [PembelianController::class, 'filterKomponenByCategory'])->name('pembelian.filterKomponenByCategory');

// 3. Resource routes for Komponen (if you want all CRUD operations)
// If you use Route::resource, remove the individual Komponen routes below it.
Route::resource('komponen', KomponenController::class);

// If you DO NOT want all resource routes, then use ONLY the specific ones you need,
// but ensure they are after the filter-by-category route.
/*
// Example if not using Route::resource for Komponen:

// Add other KomponenController routes (show, edit, update, delete) if needed here,
// for example: Route::get('/komponen/{id}', [KomponenController::class, 'show'])->name('komponen.show');
*/
// routes/web.php or routes/admin.php
Route::get('/admin/komponen/input', [KomponenController::class, 'create'])->name('admin.input_komponen');
// Or if it's a POST request for storing data
Route::post('/admin/komponen/store', [KomponenController::class, 'store'])->name('admin.store_komponen');


## Pembelian (Purchases) Routes

Route::get('/pembelian/create', [PembelianController::class, 'create'])->name('pembelian.create');
Route::post('/pembelian/store', [PembelianController::class, 'store'])->name('pembelian.store');
Route::get('/pembelian/{id?}', [PembelianController::class, 'inputPembelian'])->name('pembelian.input');// Consider renaming to 'pembelian.index' if it lists all
Route::put('/pembelian/{id}', [PembelianController::class, 'update'])->name('pembelian.update');

Route::delete('/pembelian/{id}', [PembelianController::class, 'destroy'])->name('pembelian.destroy');

Route::get('/admin/input-pembelian', [PembelianController::class, 'inputPembelian'])->name('admin.input_pembelian'); // Redundant? points to same method as 'pembelian.input'
Route::delete('/apriori/clear', [AprioriController::class, 'clearData'])->name('apriori.clear');

Route::get('/laporanPenjualan', [LaporanController::class, 'laporanPenjualan'])->name('laporanPenjualan');
Route::get('/laporanPembelian', [LaporanController::class, 'laporanPembelian'])->name('laporanPembelian');
Route::get('/laporanKomponen', [LaporanController::class, 'laporanKomponen'])->name('laporanKomponen');
Route::get('/laporanApriori', [LaporanController::class, 'laporanApriori'])->name('laporanApriori');
## Penjualan (Sales) Routes
// [PERBAIKAN 2] Tambahkan route baru ini
Route::get('/komponen/filter-stok-habis', [KomponenController::class, 'filterStokHabis'])->name('komponen.filterStokHabis');
// Tampilkan form + tabel (tambah mode)
Route::get('/penjualan', [PenjualanController::class, 'form'])->name('penjualan.form');

// Tampilkan form edit + tabel
Route::get('/penjualan/{id}/edit', [PenjualanController::class, 'edit'])->name('penjualan.edit');
// Menampilkan form tambah dan form edit. {id?} menandakan parameter opsional.
Route::get('/penjualan/form/{id?}', [PenjualanController::class, 'form'])->name('penjualan.form');

// Menyimpan data penjualan baru
// Memperbarui data penjualan yang ada
Route::put('/penjualan/{id}', [PenjualanController::class, 'update'])->name('penjualan.update');

// Menghapus data penjualan
Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');

// Rute untuk AJAX filter komponen
Route::get('/komponen/filter-by-category', [PenjualanController::class, 'filterKomponenByCategory'])->name('komponen.filterByCategory');
// ------------------------------------------------------------------------------------------

// Simpan data baru
Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');

// Update data existing
Route::put('/penjualan/{id}', [PenjualanController::class, 'update'])->name('penjualan.update');

// Hapus data
Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');


## Apriori Routes
Route::get('/apriori/create', [AprioriController::class, 'create'])->name('apriori.create');
Route::post('/apriori', [AprioriController::class, 'store'])->name('apriori.store');
Route::get('/apriori', [AprioriController::class, 'index'])->name('apriori.index');




// ## Laporan Routes
// use App\Http\Controllers\LaporanController;

// Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
// Route::get('/laporan/penjualan', [LaporanController::class, 'laporanPenjualan'])->name('laporan.penjualan');
// Route::get('/laporan/pembelian', [LaporanController::class, 'laporanPembelian'])->name('laporan.pembelian');
// Route::get('/laporan/apriori', [LaporanController::class, 'laporanApriori'])->name('laporan.apriori');
// Route::get('/laporan/komponen', [LaporanController::class, 'laporanKomponen'])->name('laporan.komponen');

// // Jika ingin download/export PDF
// Route::get('/laporan/export/penjualan', [LaporanController::class, 'exportPenjualan'])->name('laporan.penjualan.export');
// Route::get('/laporan/export/pembelian', [LaporanController::class, 'exportPembelian'])->name('laporan.pembelian.export');
// Route::get('/laporan/export/apriori', [LaporanController::class, 'exportApriori'])->name('laporan.apriori.export');
