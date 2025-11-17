<?php

use Illuminate\Support\Facades\Route;
use Modules\Cart\Http\Controllers\CartController;

Route::resource('carts', CartController::class)->names('cart');
Route::get('carts-items', [CartController::class, 'items'])->name('cart.items');

Route::post('carts-product', [CartController::class, 'CheckProductInCart']);
