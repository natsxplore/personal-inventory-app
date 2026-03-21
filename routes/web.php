<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Inventory\InventoryController;
use App\Http\Controllers\Pautang\PautangController;
use App\Http\Controllers\Reports\ReportsController;
use App\Http\Controllers\Returns\ReturnsController;
use App\Http\Controllers\Sales\SalesController;
use App\Http\Controllers\Settings\ItemController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/', 'login');
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::put('/inventory/items/{item}/stock', [InventoryController::class, 'updateStock'])->name('inventory.items.stock');
    
    // Pautang
    Route::get('/pautang', [PautangController::class, 'index'])->name('pautang.index');
    Route::get('/pautang/items/options', [PautangController::class, 'itemOptions'])->name('pautang.items.options');
    Route::post('/pautang', [PautangController::class, 'store'])->name('pautang.store');
    Route::post('/pautang/{pautang}/pay', [PautangController::class, 'pay'])->name('pautang.pay');

    // Reports
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');

    // Sales
    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [SalesController::class, 'create'])->name('sales.create');
    Route::get('/sales/items/options', [SalesController::class, 'itemOptions'])->name('sales.items.options');
    Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');

    // Sales Return
    Route::get('/returns', [ReturnsController::class, 'index'])->name('returns.index');
    Route::get('/returns/items/options', [ReturnsController::class, 'itemOptions'])->name('returns.items.options');
    Route::post('/returns', [ReturnsController::class, 'store'])->name('returns.store');

    // Settings
    Route::view('/settings', 'pages.settings.index')->name('settings.index');
    Route::get('/settings/items', [ItemController::class, 'index'])->name('settings.items');
    Route::get('/settings/items/search', [ItemController::class, 'search'])->name('settings.items.search');
    Route::get('/settings/prices', [ItemController::class, 'prices'])->name('settings.prices');
    Route::get('/settings/items/create', [ItemController::class, 'create'])->name('settings.items.create');
    Route::post('/settings/items', [ItemController::class, 'store'])->name('settings.items.store');
    Route::get('/settings/items/{item}/edit', [ItemController::class, 'edit'])->name('settings.items.edit');
    Route::put('/settings/items/{item}', [ItemController::class, 'update'])->name('settings.items.update');
    Route::delete('/settings/items/{item}', [ItemController::class, 'destroy'])->name('settings.items.destroy');
    
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
