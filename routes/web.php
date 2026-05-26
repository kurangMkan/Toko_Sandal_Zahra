<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CashierController;

use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        if (auth()->user()->isAdmin()) {
            return redirect('/admin');
        }
        return redirect('/kasir');
    });

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
        Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
        Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
        Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
        Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
        
        Route::get('/restocks', [AdminController::class, 'restocks'])->name('admin.restocks');
        Route::post('/restocks', [AdminController::class, 'storeRestock'])->name('admin.restocks.store');
        Route::get('/restocks/{restock}/edit', [AdminController::class, 'editRestock'])->name('admin.restocks.edit');
        Route::put('/restocks/{restock}', [AdminController::class, 'updateRestock'])->name('admin.restocks.update');
        Route::delete('/restocks/{restock}', [AdminController::class, 'destroyRestock'])->name('admin.restocks.destroy');
        Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
        Route::get('/reports/print', [AdminController::class, 'printReports'])->name('admin.reports.print');
    });

    Route::prefix('kasir')->middleware('role:kasir,admin')->group(function () {
        Route::get('/', [CashierController::class, 'index'])->name('kasir.index');
        Route::post('/checkout', [CashierController::class, 'checkout'])->name('kasir.checkout');
        // Let Kasir view stock (reusing admin products view but will adapt or create a specific read-only stock view later, wait! The prompt says "mengecek stock yg tersedia dan laporan keuangan")
        Route::get('/stock', [AdminController::class, 'products'])->name('kasir.stock');
        Route::get('/reports', [AdminController::class, 'reports'])->name('kasir.reports');
        Route::get('/reports/print', [AdminController::class, 'printReports'])->name('kasir.reports.print');
    });
});
