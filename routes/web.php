<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/orders');
Route::get('/dashboard', DashboardController::class)->name('dashboard');
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

Route::controller(OrderController::class)->prefix('orders')->name('orders.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/cancelled', 'cancelled')->name('cancelled');
    Route::get('/to-ship', 'toShip')->name('to-ship');
    Route::get('/priority', 'priority')->name('priority');
    Route::get('/{order}', 'show')->name('show');
    Route::post('/{order}/cancel', 'cancel')->name('cancel');
    Route::post('/{order}/ship', 'ship')->name('ship');
});
