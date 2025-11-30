<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\TransaksiPenjualanController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\SaldoAwalController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\LaporanProductController;
use App\Http\Controllers\LaporanPelangganController;
use App\Http\Controllers\LaporanSalesController;
use App\Http\Controllers\LaporanSupplierController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\LaporanPembelianController;
use App\Http\Controllers\KasMasukController;
use App\Http\Controllers\LaporanKasMasukController;
use App\Http\Controllers\KasKeluarController;
use App\Http\Controllers\LaporanKasKeluarController;
use App\Http\Controllers\LaporanLabaRugiController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\SaldoAkhirController;
use App\Http\Controllers\DashboardAdminController; 
use App\Http\Controllers\DashboardUserController; 
  use App\Http\Controllers\LaporanSaldoAwalController;
  use App\Http\Controllers\UserController;



// Auth publik
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    Route::get('/generate-kode-product', [ProductController::class, 'generateKode']);
});




// Butuh login
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', fn (Request $request) => $request->user());


  Route::middleware('role:admin')->group(function() {
        Route::get('/users', [UserController::class,'index']);
        Route::patch('/users/{id}/status', [UserController::class,'setStatus']);
        Route::post('/users', [UserController::class,'store']);
        Route::put('/users/{id}', [UserController::class,'update']);
        Route::delete('/users/{id}', [UserController::class,'destroy']);
    });

// USER & ADMIN BOLEH LIHAT PRODUK
Route::get('/products', [ProductController::class, 'index']);

    Route::apiResource('pelanggans', PelangganController::class);
    Route::get('/generate-kode-pelanggan', [PelangganController::class, 'generateKode']);
    Route::apiResource('suppliers', SupplierController::class);
    Route::get('/generate-kode-supplier', [SupplierController::class, 'generateKode']);
    Route::apiResource('sales', SalesController::class);
    Route::get('/generate-kode-sales', [SalesController::class, 'generateKode']);

    // transaksi
    Route::apiResource('penjualans', PenjualanController::class)->only(['index', 'destroy']);
        Route::post('/transaksi_penjualans/create-draft', [TransaksiPenjualanController::class, 'createDraft']);

      Route::post('/transaksi_penjualans/{id}/add-item-draft', [TransaksiPenjualanController::class, 'addItemDraft']);
      Route::get('/generate-kode-penjualans', [TransaksiPenjualanController::class, 'generateKode']);
    Route::apiResource('transaksi_penjualans', TransaksiPenjualanController::class);
    // Route::get('/generate-kode-pembelian', [PembelianController::class, 'generateKode']);
    // Generate nomor otomatis

    Route::get('/generate-kode-pembelian', [PembelianController::class, 'generateKode']);
    Route::post('/pembelians/create-draft', [PembelianController::class, 'createDraft']);

      Route::post('/pembelians/{id}/add-item-draft', [PembelianController::class, 'addItemDraft']);
    Route::apiResource('pembelians', PembelianController::class);

    // akutansi
    Route::apiResource('saldo_awals', SaldoAwalController::class);
    Route::apiResource('saldo_akhirs', SaldoAkhirController::class);
    Route::apiResource('kas_masuks', KasMasukController::class);
    Route::apiResource('kas_keluars', KasKeluarController::class);

    // laporan
    Route::get('/laporan-product', [LaporanProductController::class, 'index']);
    Route::get('/laporan-product/excel', [LaporanProductController::class, 'exportExcel']);
    Route::get('/laporan-pelanggan', [LaporanPelangganController::class, 'index']);
    Route::get('/laporan-pelanggan/excel', [LaporanPelangganController::class, 'exportExcel']);
    Route::get('/laporan-supplier', [LaporanSupplierController::class, 'index']);
    Route::get('/laporan-supplier/excel', [LaporanSupplierController::class, 'exportExcel']);
    Route::get('/laporan-sales', [LaporanSalesController::class, 'index']);
    Route::get('/laporan-sales/excel', [LaporanSalesController::class, 'exportExcel']);
    Route::get('/laporan-penjualan', [LaporanPenjualanController::class, 'index']);
    Route::get('/laporan-penjualan/excel', [LaporanPenjualanController::class, 'exportExcel']);
    Route::get('/laporan-pembelian', [LaporanPembelianController::class, 'index']);
    Route::get('/laporan-pembelian/excel', [LaporanPembelianController::class, 'exportExcel']);
    Route::get('/laporan-kasmasuk', [LaporanKasMasukController::class, 'index']);
    Route::get('/laporan-kasmasuk/excel', [LaporanKasMasukController::class, 'exportExcel']);
    Route::get('/laporan-kaskeluar', [LaporanKasKeluarController::class, 'index']);
    Route::get('/laporan-kaskeluar/excel', [LaporanKasKeluarController::class, 'exportExcel']);
    Route::get('/laporan-laba-rugi', [LaporanLabaRugiController::class, 'index']);
    Route::get('/laporan-laba-rugi/excel', [LaporanLabaRugiController::class, 'exportExcel']);
    Route::get('/laporan-stok', [LaporanStokController::class, 'index']);
    Route::get('/laporan-stok/excel', [LaporanStokController::class, 'exportExcel']);

Route::get('/laporan-saldo-awal', [LaporanSaldoAwalController::class, 'index']);
Route::get('/laporan-saldo-awal/excel', [LaporanSaldoAwalController::class, 'exportExcel']);
    
    // dashboard
    Route::get('/admin/dashboard/summary', [DashboardAdminController::class, 'summary']);
    Route::get('/admin/dashboard/top-products', [DashboardAdminController::class, 'topProducts']);
    Route::get('/admin/dashboard/stock-percentage', [DashboardAdminController::class, 'stockPercentage']);
    Route::get('/admin/dashboard/sales-trend', [DashboardAdminController::class, 'salesTrend']);

    // dashboard
    Route::get('/user/dashboard/summary', [DashboardUserController::class, 'summary']);
    Route::get('/user/dashboard/top-products', [DashboardUserController::class, 'topProducts']);
    Route::get('/user/dashboard/stock-percentage', [DashboardUserController::class, 'stockPercentage']);
    Route::get('/user/dashboard/sales-trend', [DashboardUserController::class, 'salesTrend']);

});

Route::get('/transaksi/struk/{id}', [TransaksiPenjualanController::class, 'struk']);
