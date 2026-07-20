<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CakeOrderController;

Route::get('/', [CakeOrderController::class, 'create'])->name('orders.create');

Route::post('/orders/calculate', [CakeOrderController::class, 'calculateLivePrice'])->name('orders.calculate');

Route::post('/orders', [CakeOrderController::class, 'store'])->name('orders.store');

?>