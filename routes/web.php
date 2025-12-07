<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController; 

// 1. Halaman Awal & Login
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2. Rute Khusus User yang Sudah Login
Route::middleware(['auth'])->group(function () {
    
    // --- KHUSUS ADMIN ---
    
    // Dashboard & List Produk
    Route::get('/admin/dashboard', [ProductController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/products', [ProductController::class, 'products'])->name('admin.products');
    Route::get('/admin/reports/sales', [TransactionController::class, 'salesReport'])->name('admin.reports.sales');
    Route::get('/admin/reports/performance', [TransactionController::class, 'categoryPerformance'])->name('admin.reports.performance');

    // CRUD Produk (Tambah, Edit, Hapus)
    Route::post('/admin/product/store', [ProductController::class, 'store'])->name('product.store');
    Route::put('/admin/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
    
    // INI YANG TADI HILANG (Penyebab Eror):
    Route::delete('/admin/product/delete/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

    // --- ADMIN RESTOCK ---
    Route::post('/admin/restock', [ProductController::class, 'requestRestock'])->name('product.restock');


    // --- KHUSUS KASIR ---
    
    Route::get('/kasir/transaksi', [TransactionController::class, 'index'])->name('kasir.transaksi');
    Route::get('/kasir/add-to-cart/{id}', [TransactionController::class, 'addToCart'])->name('add.to.cart');
    Route::get('/kasir/remove-cart/{id}', [TransactionController::class, 'removeCart'])->name('remove.cart');
    Route::get('/kasir/clear-cart', [TransactionController::class, 'clearCart'])->name('clear.cart');
    Route::post('/kasir/checkout', [TransactionController::class, 'checkout'])->name('kasir.checkout');

    // --- KHUSUS PEMILIK ---
    Route::get('/pemilik/dashboard', [TransactionController::class, 'ownerDashboard'])->name('pemilik.dashboard');
    Route::post('/admin/product/add-stock', [ProductController::class, 'addStock'])->name('admin.product.addStock');

    Route::get('/laporan/unduh-excel', [ReportController::class, 'downloadReport'])->name('pemilik.download.excel');
    Route::get('/laporan/unduh-pdf', [ReportController::class, 'downloadReportPdf'])->name('pemilik.download.pdf');
    
    // Redirect sementara biar kalau akses /pemilik/laporan tetap aman
    Route::get('/pemilik/laporan', [TransactionController::class, 'ownerReport'])->name('pemilik.laporan');

    // --- OWNER PRODUK & APPROVAL ---
    Route::get('/pemilik/products', [ProductController::class, 'ownerProducts'])->name('pemilik.products');
    Route::put('/pemilik/product/update/{id}', [ProductController::class, 'ownerUpdate'])->name('pemilik.product.update');
    Route::post('/pemilik/restock/approve/{id}', [ProductController::class, 'approveRestock'])->name('pemilik.restock.approve');

});