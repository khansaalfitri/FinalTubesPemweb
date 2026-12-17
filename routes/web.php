<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChangeRequestController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'login')->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Data Barang: semua role boleh melihat
    Route::get('/barang', [ProductController::class, 'index']);
    Route::middleware('role:pemilik')->group(function () {
        Route::post('/barang', [ProductController::class, 'store']);
        Route::put('/barang/{product}', [ProductController::class, 'update']);
        Route::delete('/barang/{product}', [ProductController::class, 'destroy']);
    });

    // Manajemen Stok: admin gudang hanya membuka form pengajuan
    Route::get('/stok', [StockController::class, 'index'])
        ->middleware('role:pemilik,admin_gudang');
    Route::middleware('role:pemilik')->group(function () {
        Route::post('/stok', [StockController::class, 'store']);
        Route::put('/stok/{log}', [StockController::class, 'update']);
        Route::delete('/stok/{log}', [StockController::class, 'destroy']);
    });

    // Pengajuan Perubahan
    Route::get('/pengajuan', [ChangeRequestController::class, 'index'])
        ->middleware('role:pemilik,admin_gudang');
    Route::post('/pengajuan', [ChangeRequestController::class, 'store'])
        ->middleware('role:admin_gudang');
    Route::middleware('role:pemilik')->group(function () {
        Route::post('/pengajuan/{pengajuan}/setujui', [ChangeRequestController::class, 'setujui']);
        Route::post('/pengajuan/{pengajuan}/tolak', [ChangeRequestController::class, 'tolak']);
    });

    // halaman yang belum dibuat
    Route::middleware('role:kasir')->group(function () {
        Route::get('/kasir', [KasirController::class, 'index']);
        Route::post('/kasir', [KasirController::class, 'store']);
    });
    Route::middleware('role:pemilik,kasir')->group(function () {
        Route::get('/transaksi', [TransactionController::class, 'index']);
        Route::get('/transaksi/{transaction}', [TransactionController::class, 'show']);
    });
    Route::middleware('role:pemilik')->group(function () {
        Route::get('/laporan', [ReportController::class, 'index']);
        Route::get('/laporan/ekspor', [ReportController::class, 'ekspor']);
    });
});