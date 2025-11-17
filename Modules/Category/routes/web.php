<?php

use Illuminate\Support\Facades\Route;
use Modules\Category\Http\Controllers\CategoryController;

Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::resource('categories', CategoryController::class)->names('admin.category');
});
