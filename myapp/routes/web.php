<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterBarangController;
use App\Http\Controllers\MasterSupplierController;
use App\Http\Controllers\MasterPelangganController;
use App\Http\Controllers\NotaPembelianController;
use App\Http\Controllers\NotaPenjualanController;
use App\Http\Controllers\ReturPembelianController;
use App\Http\Controllers\ReturPenjualanController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\LaporanPembelianController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\LaporanKasController;
use App\Http\Controllers\KartuStockController;
use App\Http\Controllers\MutasiKeuanganController;
use App\Http\Controllers\DompetController;
use App\Http\Controllers\AdjustmentController;
use App\Http\Controllers\ProfileController;

// 1. PUBLIC ROUTES
Route::get('/', [AuthController::class, 'showLogin']); 
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- RESET PASSWORD FLOW ---
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('login.forgot');
Route::post('/verify-reset-code', [AuthController::class, 'verifyResetCode'])->name('login.verify_code');

// 2. PROTECTED ROUTES
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Master Barang
    Route::get('/master_barang', [MasterBarangController::class, 'index'])->name('master.barang');
    Route::post('/master_barang', [MasterBarangController::class, 'storeBarang'])->name('master.barang.store');
    Route::put('/master_barang/{id}', [MasterBarangController::class, 'updateBarang'])->name('master.barang.update');
    Route::delete('/master_barang/{id}', [MasterBarangController::class, 'destroyBarang'])->name('master.barang.destroy');
    Route::get('/master_barang/restore/{id}', [MasterBarangController::class, 'restore'])->name('master.barang.restore'); 
    
    // Master Kategori
    Route::post('/master_kategori', [MasterBarangController::class, 'storeKategori'])->name('master.kategori.store');
    Route::put('/master_kategori/{id}', [MasterBarangController::class, 'updateKategori'])->name('master.kategori.update');
    Route::delete('/master_kategori/{id}', [MasterBarangController::class, 'destroyKategori'])->name('master.kategori.destroy');
    Route::get('/master_kategori/restore/{id}', [MasterBarangController::class, 'restoreKategori'])->name('master.kategori.restore'); 

    // Master Supplier
    Route::get('/master_supplier', [MasterSupplierController::class, 'index'])->name('master.supplier');
    Route::post('/master_supplier', [MasterSupplierController::class, 'store'])->name('master.supplier.store');
    Route::put('/master_supplier/{id}', [MasterSupplierController::class, 'update'])->name('master.supplier.update');
    Route::delete('/master_supplier/{id}', [MasterSupplierController::class, 'destroy'])->name('master.supplier.destroy');
    Route::get('/master_supplier/restore/{id}', [MasterSupplierController::class, 'restore'])->name('master.supplier.restore'); 

    // Master Pelanggan
    Route::get('/master_pelanggan', [MasterPelangganController::class, 'index'])->name('master.pelanggan');
    Route::post('/master_pelanggan', [MasterPelangganController::class, 'store'])->name('master.pelanggan.store');
    Route::put('/master_pelanggan/{id}', [MasterPelangganController::class, 'update'])->name('master.pelanggan.update');
    Route::delete('/master_pelanggan/{id}', [MasterPelangganController::class, 'destroy'])->name('master.pelanggan.destroy');
    Route::get('/master_pelanggan/restore/{id}', [MasterPelangganController::class, 'restore'])->name('master.pelanggan.restore'); 

    // Transaksi
    Route::get('/nota_penjualan', [NotaPenjualanController::class, 'index'])->name('nota.penjualan');
    Route::post('/nota_penjualan', [NotaPenjualanController::class, 'store'])->name('nota.penjualan.store');
    Route::get('/retur_penjualan', [ReturPenjualanController::class, 'index'])->name('retur.penjualan');
    Route::post('/retur_penjualan', [ReturPenjualanController::class, 'store'])->name('retur.penjualan.store');
    Route::get('/kartu_stock/print', [KartuStockController::class, 'print'])->name('kartu.stock.print');
    Route::get('/kartu_stock', [KartuStockController::class, 'index'])->name('kartu.stock');
    Route::get('/kartu_stock/detail', [KartuStockController::class, 'getDetail'])->name('kartu.stock.detail');

    // Laporan
    Route::get('/laporan_penjualan', [LaporanPenjualanController::class, 'index'])->name('laporan.penjualan');
    Route::get('/laporan_penjualan/detail', [LaporanPenjualanController::class, 'getDetailPenjualan'])->name('laporan.penjualan.detail');
    Route::get('/laporan_penjualan/detail_retur', [LaporanPenjualanController::class, 'getDetailReturPenjualan']);
    Route::get('/laporan_pembelian', [LaporanPembelianController::class, 'index'])->name('laporan.pembelian');
    Route::get('/laporan_pembelian/detail', [LaporanPembelianController::class, 'getDetailPembelian'])->name('laporan.pembelian.detail');
    Route::get('/laporan_pembelian/detail_retur', [LaporanPembelianController::class, 'getDetailReturPembelian']);

    Route::get('/laporan_penjualan/print_retur/{no_retur}', [LaporanPenjualanController::class, 'printReturPenjualan'])->name('laporan.penjualan.print_retur');
    Route::get('/laporan_pembelian/print_retur/{no_retur}', [LaporanPembelianController::class, 'printReturPembelian'])->name('laporan.pembelian.print_retur');
    Route::get('/penjualan/print/{id}', [NotaPenjualanController::class, 'print'])->name('nota.penjualan.print');
    Route::get('/pembelian/print/{id}', [NotaPembelianController::class, 'print'])->name('nota.pembelian.print');
    Route::get('/penjualan/print_retur/{no_retur}', [LaporanPenjualanController::class, 'printReturPenjualan'])->name('penjualan.print_retur');
    Route::get('/pembelian/print_retur/{no_retur}', [LaporanPembelianController::class, 'printReturPembelian'])->name('pembelian.print_retur');

    // Owner Only
    Route::middleware('can:is-owner')->group(function () {
        Route::post('/staff', [AuthController::class, 'storeStaff'])->name('staff.store');
        Route::delete('/staff/{id}', [AuthController::class, 'destroyStaff'])->name('staff.destroy');
        Route::get('/staff/restore/{id}', [AuthController::class, 'restoreStaff'])->name('staff.restore');
        Route::post('/staff/grant/{id}', [AuthController::class, 'grantAccess'])->name('staff.grant');
        Route::get('/staff/revoke/{id}', [AuthController::class, 'revokeAccess'])->name('staff.revoke');
        Route::get('/adjustment', [AdjustmentController::class, 'index'])->name('adjustment.index');
        Route::post('/adjustment/pemusnahan', [AdjustmentController::class, 'storePemusnahan'])->name('adjustment.storePemusnahan');
        Route::post('/adjustment/transfer', [AdjustmentController::class, 'storeTransfer'])->name('adjustment.storeTransfer');
        Route::get('/nota_pembelian', [NotaPembelianController::class, 'index'])->name('nota.pembelian');
        Route::post('/nota_pembelian', [NotaPembelianController::class, 'store'])->name('nota.pembelian.store');
        Route::post('/nota-pembelian/print', [NotaPembelianController::class, 'printPreview'])->name('nota.pembelian.print');
        Route::get('/retur_pembelian', [ReturPembelianController::class, 'index'])->name('retur.pembelian');
        Route::post('/retur_pembelian', [ReturPembelianController::class, 'store'])->name('retur.pembelian.store');
        Route::get('/kas_pemasukan', [KasController::class, 'indexPemasukan'])->name('kas.pemasukan');
        Route::post('/kas_pemasukan', [KasController::class, 'storePemasukan'])->name('kas.pemasukan.store');
        Route::get('/kas_pengeluaran', [KasController::class, 'indexPengeluaran'])->name('kas.pengeluaran');
        Route::post('/kas_pengeluaran', [KasController::class, 'storePengeluaran'])->name('kas.pengeluaran.store');
        Route::get('/dompet', [DompetController::class, 'index'])->name('dompet');
        Route::get('/mutasi_keuangan', [MutasiKeuanganController::class, 'index'])->name('mutasi.keuangan');
        Route::get('/mutasi_keuangan/print', [MutasiKeuanganController::class, 'print'])->name('mutasi.print');
        Route::get('/laporan_kas/print', [LaporanKasController::class, 'printReport'])->name('laporan.kas.print');
        Route::get('/laporan_kas/print/{id}', [LaporanKasController::class, 'printDetail'])->name('laporan.kas.print_detail');
        Route::get('/laporan_kas', [LaporanKasController::class, 'index'])->name('laporan.kas');
        Route::post('/laporan_penjualan/update_status', [LaporanPenjualanController::class, 'updateStatusRetur']);
        Route::post('/laporan_pembelian/update_status', [LaporanPembelianController::class, 'updateStatusRetur']);
        Route::get('/nota_pembelian/print/{id}', [NotaPembelianController::class, 'print'])->name('nota.pembelian.reprint');
    });
});