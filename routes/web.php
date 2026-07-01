<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Kasir\TransactionController;
use App\Http\Controllers\Kasir\ReportController as KasirReportController;

// 1. Redirect root ke login
Route::get('/', function () {
    return redirect('/login');
});

// 2. Profile (Bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// AREA ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('product', ProductController::class); 
    Route::resource('category', CategoryController::class); 
    
    // Laporan Admin
    Route::get('laporan', [AdminReportController::class, 'adminReport'])->name('laporan.index'); 
    
    // TAMBAHKAN BARIS INI:
    Route::get('laporan/{id}', [AdminReportController::class, 'show'])->name('laporan.show'); 
});

// AREA KASIR
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    // Dashboard Kasir
    Route::get('/dashboard', function () {
        return view('kasir.dashboard');
    })->name('dashboard');

    // Point of Sale (POS)
    Route::get('transaksi', [TransactionController::class, 'index'])->name('transaksi.index');
    Route::post('transaksi/add', [TransactionController::class, 'addToCart'])->name('transaksi.add');
    Route::post('transaksi/clear', [TransactionController::class, 'clearCart'])->name('transaksi.clear');
    Route::post('transaksi/bayar', [TransactionController::class, 'store'])->name('transaksi.store');

    // Riwayat Transaksi Kasir (INI YANG TADI KURANG)
    Route::get('report', [KasirReportController::class, 'index'])->name('report.index');
    
    // Struk Detail
    Route::get('report/{id}', [KasirReportController::class, 'show'])->name('report.show');
});

require __DIR__.'/auth.php';