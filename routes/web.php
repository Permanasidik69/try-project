<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\POSController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
Route::get('/pos/fullscreen', [POSController::class, 'fullscreen'])->name('pos.fullscreen');
Route::post('/pos', [POSController::class, 'storeOrder'])->name('pos.store');
Route::post('/pos/checkout', [MidtransController::class, 'checkout'])->name('midtrans.checkout');
Route::get('/orders', [POSController::class, 'orders'])->name('orders.index');
Route::post('/orders/picking-list', [POSController::class, 'printPickingList'])->name('orders.pickingList');
Route::get('/orders/{order}/print-label', [POSController::class, 'printLabel'])->name('orders.printLabel');
Route::post('/orders/{order}/arrange-shipment', [POSController::class, 'arrangeShipment'])->name('orders.arrangeShipment');
Route::post('/orders/{order}/status', [POSController::class, 'updateStatus'])->name('orders.updateStatus');

Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
Route::get('/inventory/{inventory}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
Route::put('/inventory/{inventory}', [InventoryController::class, 'update'])->name('inventory.update');
Route::delete('/inventory/{inventory}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

Route::post('/midtrans/notification', [MidtransController::class, 'notification'])->name('midtrans.notification');
