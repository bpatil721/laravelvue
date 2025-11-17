<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\ProductController;

Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::resource('products', ProductController::class)->names('admin.product');
});