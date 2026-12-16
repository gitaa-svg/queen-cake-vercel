<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KatalogController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\ProduksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

// ==================== HALAMAN PUBLIK / PELANGGAN ====================
Route::get('/', [CatalogController::class, 'index'])->name('katalog.index');
Route::post('/pesan', [CatalogController::class, 'storeOrder'])->name('katalog.pesan');
Route::get('/lacak-pesanan', [CatalogController::class, 'trackOrder'])->name('pesanan.lacak');

// ==================== AUTENTIKASI ====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==================== PANEL PEMILIK / ADMIN ====================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Katalog: Kategori, Produk, Varian
        Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
        Route::post('/katalog/kategori', [KatalogController::class, 'storeKategori'])->name('katalog.kategori.store');
        Route::post('/katalog/produk', [KatalogController::class, 'storeProduk'])->name('katalog.produk.store');
        Route::post('/katalog/varian', [KatalogController::class, 'storeVarian'])->name('katalog.varian.store');
        Route::put('/katalog/varian/{varian}', [KatalogController::class, 'updateVarian'])->name('katalog.varian.update');

        // Pesanan (PO / Ready) & Pembayaran / Pelunasan
        Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/buat', [PesananController::class, 'create'])->name('pesanan.create');
        Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
        Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
        Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.status');
        Route::post('/pesanan/{pesanan}/pembayaran', [PesananController::class, 'storePembayaran'])->name('pesanan.pembayaran');

        // Produksi Harian, Masa Simpan & Log Stok
        Route::get('/produksi', [ProduksiController::class, 'index'])->name('produksi.index');
        Route::post('/produksi', [ProduksiController::class, 'store'])->name('produksi.store');
        Route::patch('/produksi/{batch}/kulkas', [ProduksiController::class, 'pindahKulkas'])->name('produksi.kulkas');
        Route::patch('/produksi/{batch}/kedaluwarsa', [ProduksiController::class, 'kedaluwarsa'])->name('produksi.kedaluwarsa');
        Route::patch('/produksi/{batch}/sesuaikan', [ProduksiController::class, 'sesuaikanStok'])->name('produksi.sesuaikan');
        Route::post('/produksi/cek-kedaluwarsa', [ProduksiController::class, 'cekKedaluwarsaMassal'])->name('produksi.cek-kedaluwarsa');

        // Laporan Penjualan & Mutasi Stok
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });
