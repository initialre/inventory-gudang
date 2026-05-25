<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, '__invoke'])
        ->middleware(['verified'])->name('dashboard');

    Route::get('/inventory/dashboard', \App\Http\Controllers\DashboardController::class)
        ->name('inventory.dashboard');

    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::resource('barang', \App\Http\Controllers\BarangController::class);

        Route::middleware('permission:input_stock,approve_stock')->group(function () {
            Route::resource('stock-masuks', \App\Http\Controllers\StockMasukController::class)
                ->only(['index', 'edit', 'update']);
            Route::get('stock-masuks/export', [\App\Http\Controllers\StockMasukController::class, 'export'])
                ->name('stock-masuks.export');

            Route::resource('stock-keluars', \App\Http\Controllers\StockKeluarController::class)
                ->only(['index', 'edit', 'update']);
            Route::get('stock-keluars/export', [\App\Http\Controllers\StockKeluarController::class, 'export'])
                ->name('stock-keluars.export');
        });

        Route::middleware('permission:approve_stock')->group(function () {
            Route::get('approvals/stock', [\App\Http\Controllers\ApprovalStockController::class, 'index'])
                ->name('approvals.stock');
        });

        Route::middleware('permission:input_stock')->group(function () {
            Route::resource('stock-masuks', \App\Http\Controllers\StockMasukController::class)
                ->only(['create', 'store']);

            Route::resource('stock-keluars', \App\Http\Controllers\StockKeluarController::class)
                ->only(['create', 'store']);

            Route::get('barang/{barang}/batches', [\App\Http\Controllers\BarangController::class, 'batches'])
                ->name('barang.batches');
        });

        Route::middleware('permission:view_reports')->group(function () {
            Route::get('reports/barang', [\App\Http\Controllers\ReportController::class, 'barang'])
                ->name('reports.barang');
            Route::get('reports/barang/export', [\App\Http\Controllers\ReportController::class, 'exportBarang'])
                ->name('reports.barang.export');
            Route::get('reports/daily', [\App\Http\Controllers\ReportController::class, 'daily'])
                ->name('reports.daily');
            Route::get('reports/monthly', [\App\Http\Controllers\ReportController::class, 'monthly'])
                ->name('reports.monthly');
            Route::get('reports/supplier', [\App\Http\Controllers\ReportController::class, 'supplier'])
                ->name('reports.supplier');
        });

        Route::middleware('permission:manage_users')->group(function () {
            Route::resource('users', \App\Http\Controllers\SuperUserController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
                ->names([
                    'index'   => 'superuser.users',
                    'create'  => 'superuser.users.create',
                    'store'   => 'superuser.users.store',
                    'edit'    => 'superuser.users.edit',
                    'update'  => 'superuser.users.update',
                    'destroy' => 'superuser.users.destroy',
                ]);
        });
    });
});

require __DIR__.'/auth.php';
