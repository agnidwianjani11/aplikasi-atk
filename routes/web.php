<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanProductController;
use App\Http\Controllers\LaporanPelangganController;
use App\Http\Controllers\LaporanSupplierController;
use App\Http\Controllers\LaporanSalesController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\LaporanPembelianController;
use App\Http\Controllers\LaporanKasMasukController;
use App\Http\Controllers\LaporanKasKeluarController;
use App\Http\Controllers\LaporanLabaRugiController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\TransaksiPenjualanController;
use App\Http\Controllers\LaporanSaldoAwalController;
use App\Http\Controllers\PembelianController;



Route::get('/laporan-product/pdf', [LaporanProductController::class, 'exportPdf']);
Route::get('/laporan-pelanggan/pdf', [LaporanPelangganController::class, 'exportPdf']);
Route::get('/laporan-supplier/pdf', [LaporanSupplierController::class, 'exportPdf']);
Route::get('/laporan-sales/pdf', [LaporanSalesController::class, 'exportPdf']);
Route::get('/laporan-penjualan/pdf', [LaporanPenjualanController::class, 'exportPdf']);
Route::get('/laporan-pembelian/pdf', [LaporanPembelianController::class, 'exportPdf']);
Route::get('/laporan-kasmasuk/pdf', [LaporanKasMasukController::class, 'exportPdf']);
Route::get('/laporan-kaskeluar/pdf', [LaporanKasKeluarController::class, 'exportPdf']);
Route::get('/laporan-laba-rugi/pdf', [LaporanLabaRugiController::class, 'exportPDF']);
Route::get('/laporan-stok/pdf', [LaporanStokController::class, 'exportPDF']);
Route::get('/laporan-saldo-awal/pdf', [LaporanSaldoAwalController::class, 'exportPDF']);

// CETAK PENJUALAN - WAJIB DI WEB ROUTE
Route::get('/penjualan/{id}/cetak', [TransaksiPenjualanController::class, 'cetak'])
     ->name('penjualan.cetak');

Route::get('/pembelian/{id}/cetak', [PembelianController::class, 'cetak'])
     ->name('pembelian.cetak');

     Route::get('/pembelian/struk/{id}', [PembelianController::class, 'struk']);

Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');

// Route::get('/laporan-penjualan/excel', [LaporanPenjualanController::class, 'exportExcel'])->name('laporan.excel');
