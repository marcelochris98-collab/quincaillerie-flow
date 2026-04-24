<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\CaisseController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\SaleReturnController;
use App\Http\Controllers\InventoryController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

    // ── Commun à tous les rôles ────────────────────────────────
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profil.destroy');

    // ══════════════════════════════════════════════════════════
    // ADMIN — accès total
    // ══════════════════════════════════════════════════════════
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);
        Route::resource('suppliers', SupplierController::class)->except(['create', 'edit', 'show']);
        Route::resource('products', ProductController::class)->except(['create', 'edit', 'show']);
        Route::get('stock-movements', [StockMovementController::class, 'index'])->name('stock_movements.index');
        Route::post('stock-movements', [StockMovementController::class, 'store'])->name('stock_movements.store');
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('reports/ventes', [ReportController::class, 'exportVentes'])->name('reports.ventes');
        Route::get('reports/stock', [ReportController::class, 'exportStock'])->name('reports.stock');
        Route::resource('users', UserController::class)->except(['create', 'edit', 'show']);
        Route::get('password', [UserController::class, 'editPassword'])->name('password.edit');
        Route::post('password', [UserController::class, 'updatePassword'])->name('password.update');
        Route::resource('orders', OrderController::class)->except(['edit', 'update']);
        Route::post('orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
        Route::post('orders/{order}/receive', [OrderController::class, 'receive'])->name('orders.receive');
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity_logs.index');
        Route::get('sale-returns', [SaleReturnController::class, 'index'])->name('sale_returns.index');
        Route::get('sales/{sale}/return', [SaleReturnController::class, 'create'])->name('sale_returns.create');
        Route::post('sales/{sale}/return', [SaleReturnController::class, 'store'])->name('sale_returns.store');
        Route::get('inventories', [InventoryController::class, 'index'])->name('inventories.index');
        Route::get('inventories/create', [InventoryController::class, 'create'])->name('inventories.create');
        Route::post('inventories', [InventoryController::class, 'store'])->name('inventories.store');
        Route::get('inventories/{inventory}', [InventoryController::class, 'show'])->name('inventories.show');
        Route::post('inventories/{inventory}/validate', [InventoryController::class, 'validate'])->name('inventories.validate');
        Route::delete('inventories/{inventory}', [InventoryController::class, 'destroy'])->name('inventories.destroy');
    });

    // ══════════════════════════════════════════════════════════
    // CAISSIER — ventes, clients, caisse, retours
    // ══════════════════════════════════════════════════════════
    Route::middleware(['role:admin,caissier'])->group(function () {
        Route::resource('clients', ClientController::class)->except(['create', 'edit', 'show']);
        Route::resource('sales', SaleController::class)->except(['edit', 'update']);
        Route::get('sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
        Route::get('caisse', [CaisseController::class, 'index'])->name('caisse.index');
    });

    // ══════════════════════════════════════════════════════════
    // MAGASINIER — stock, commandes, fournisseurs, inventaire
    // ══════════════════════════════════════════════════════════
    Route::middleware(['role:admin,magasinier'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('products', [ProductController::class, 'index'])->name('products.index');
        Route::get('stock-movements', [StockMovementController::class, 'index'])->name('stock_movements.index');
        Route::post('stock-movements', [StockMovementController::class, 'store'])->name('stock_movements.store');
        Route::resource('orders', OrderController::class)->except(['edit', 'update']);
        Route::post('orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
        Route::post('orders/{order}/receive', [OrderController::class, 'receive'])->name('orders.receive');
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::resource('suppliers', SupplierController::class)->except(['create', 'edit', 'show']);
        Route::get('inventories', [InventoryController::class, 'index'])->name('inventories.index');
        Route::get('inventories/create', [InventoryController::class, 'create'])->name('inventories.create');
        Route::post('inventories', [InventoryController::class, 'store'])->name('inventories.store');
        Route::get('inventories/{inventory}', [InventoryController::class, 'show'])->name('inventories.show');
        Route::post('inventories/{inventory}/validate', [InventoryController::class, 'validate'])->name('inventories.validate');
        Route::delete('inventories/{inventory}', [InventoryController::class, 'destroy'])->name('inventories.destroy');
    });

    // ══════════════════════════════════════════════════════════
    // COMPTABLE — lecture ventes + modules financiers (à venir)
    // ══════════════════════════════════════════════════════════
    Route::middleware(['role:admin,comptable'])->group(function () {
        Route::get('sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    });

});

require __DIR__.'/auth.php';