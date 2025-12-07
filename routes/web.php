<?php

use App\Http\Controllers\BahanBaku\StockBersihController;
use App\Http\Controllers\BahanBaku\StockKotorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Laporan\LaporanSisaStockController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanMovementController;
use App\Http\Controllers\LaporanPengirimanLeafController;
use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\Master\GradeController;
use App\Http\Controllers\Master\JenisVarietasController;
use App\Http\Controllers\Master\KelompokController;
use App\Http\Controllers\Master\SatuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/api/kelompok-by-varietas/{id}', [KelompokController::class, 'getKelompok']);
Route::middleware(['auth'])->group(function () {
    Route::get('/',[DashboardController::class,'index'])->name('dashboard');
    Route::prefix('dashboard')->group(function () {
        // Dashboard
        Route::get('/',[DashboardController::class,'index'])->name('dashboard');
        // Master
        Route::prefix('master')->group(function () {
            // master satuan
            Route::get('satuan-data',[SatuanController::class,'data'])->name('satuan.data');
            Route::resource('satuan', SatuanController::class);
            // master grade
            Route::get('grade-data',[GradeController::class,'data'])->name('grade.data');
            Route::resource('grade',GradeController::class);
            // jenis varietas
            Route::get('jenis-varietas-data',[JenisVarietasController::class,'data'])->name('jenisVarietas.data');
            Route::resource('jenis-varietas',JenisVarietasController::class);
            // Kelompok
            Route::get('kelompok-data',[KelompokController::class,'data'])->name('kelompok.data');
            Route::resource('kelompok',KelompokController::class);
        });
        // bahan baku
        Route::prefix('bahan-baku')->group(function () {
            // stock kotor sotir
            Route::get('stock-kotor/sortir/form/{id}', [StockKotorController::class,'sortir'])->name('stock-kotor.sortir.form');
            Route::post('stock-kotor/sortir/store/{id}', [StockKotorController::class,'sortirStore'])->name('stock-kotor.sortir.store');
            // stock kotor proses
            Route::get('/stock-kotor/{id}/tambah', [StockKotorController::class, 'tambahForm'])->name('stock-kotor.tambah.form');
            Route::post('/stock-kotor/{id}/tambah', [StockKotorController::class, 'tambahStore'])->name('stock-kotor.tambah.store');
            Route::resource('stock-kotor', StockKotorController::class);
            // stock bersih
             // stock kotor proses
            Route::get('/stock-bersih/{id}/tambah', [StockBersihController::class, 'tambahForm'])->name('stock-bersih.tambah.form');
            Route::post('/stock-bersih/{id}/tambah', [StockBersihController::class, 'tambahStore'])->name('stock-bersih.tambah.store');

            Route::get('/stock-bersih/{id}/tambah-bersih', [StockBersihController::class, 'tambahFormBersih'])->name('stock-bersih.tambah-bersih.form');
            Route::post('/stock-bersih/{id}/tambah-bersih', [StockBersihController::class, 'tambahStoreBersih'])->name('stock-bersih.tambah-bersih.store');

            Route::get('/stock-bersih/{id}/download-qr', [StockBersihController::class, 'downloadQr'])->name('stock-bersih.download-qr');
            Route::post('/{id}/download-qr/process', [StockBersihController::class, 'processDownloadQr'])->name('stock-bersih.download-qr.process');
            Route::post('/{id}/download-qr/direct', [StockBersihController::class, 'downloadQrDirect'])->name('stock-bersih.download-qr.direct');

            Route::get('/stock-bersih/{id}/download-qr/done', [StockBersihController::class, 'downloadQrDone'])->name('stock-bersih.download-qr.done');
            Route::get('stock-bersih/qrcode/{id}',[StockBersihController::class,'qrcode'])->name('stock-bersih.qrcode');

            Route::get('stock-bersih-sortasi', [StockBersihController::class,'sortasi'])->name('stock-bersih.sortasi');
            Route::get('stock-bersih/sortir/form/{id}', [StockBersihController::class,'sortir'])->name('stock-bersih.sortir.form');
            Route::post('stock-bersih/sortir/store/{id}', [StockBersihController::class,'sortirStore'])->name('stock-bersih.sortir.store');
            Route::get('/stock-bersih/sortir/success/{id}', [StockBersihController::class, 'success'])
                ->name('stock-bersih.sortir.success');

            Route::post('stock-bersih/store-stock',[StockBersihController::class,'storeStock'])->name('stock-bersih.storetock');
            Route::get('stock-bersih/create-stock',[StockBersihController::class,'createStock'])->name('stock-bersih.createstock');
            Route::resource('stock-bersih', StockBersihController::class);
            // laporan pengiriman
            Route::get('laporan-penerimaan',[LaporanPengirimanLeafController::class,'penerimaan'])->name('laporan-penerimaan.index');
            Route::get('laporan-pengiriman',[LaporanPengirimanLeafController::class,'index'])->name('laporan-pengiriman.index');
        });
        // Laporan
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/kotor', [LaporanController::class, 'kotor'])->name('kotor');
            Route::get('/sortir', [LaporanController::class, 'sortir'])->name('sortir');
            Route::get('/sortasi', [LaporanController::class, 'sortasi'])->name('sortasi');
            Route::get('/penerimaan', [LaporanController::class, 'penerimaan'])->name('penerimaan');
            Route::get('/penggunaan', [LaporanController::class, 'penggunaan'])->name('penggunaan');
            Route::get('/pengembalian', [LaporanController::class, 'pengembalian'])->name('pengembalian');

            // Download PDF
            Route::get('/{jenis}/pdf', [LaporanController::class, 'downloadPdf'])->name('pdf');
            // laporan movement
            Route::get('movement-pdf',[LaporanMovementController::class,'downloadPdf'])->name('movement.pdf');
            Route::get('movement',[LaporanMovementController::class,'index'])->name('movement');
            // sisa stock
            Route::get('sisa-pdf',[LaporanSisaStockController::class,'downloadPdf'])->name('sisa.pdf');
            Route::get('sisa',[LaporanSisaStockController::class,'index'])->name('sisa');
        });
        // user
        Route::post('user/update-status', [UserController::class,'updateStatus'])->name('user.update-status');
        Route::resource('user', UserController::class);
        // log activity
        Route::get('/log-activity', [LogActivityController::class, 'index'])->name('log-activity.index');
        Route::get('/log-activity/{id}', [LogActivityController::class, 'show'])->name('log-activity.show');
        Route::get('/log-activity/statistics', [LogActivityController::class, 'statistics'])->name('log-activity.statistics');
        Route::delete('/log-activity/clean', [LogActivityController::class, 'cleanOldLogs'])->name('log-activity.clean');
    });
    // scan
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan/find', [ScanController::class, 'find'])->name('scan.find');
    // receive
    Route::post('/scan/receive/{id}', [ScanController::class, 'receive'])->name('scan.receive');
    Route::post('/scan/use/{id}', [ScanController::class, 'use'])->name('scan.use');
    Route::post('/scan/return/{id}', [ScanController::class, 'return'])->name('scan.return');
    // Profile`
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
