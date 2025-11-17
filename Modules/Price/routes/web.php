<?php

use Illuminate\Support\Facades\Route;
use Modules\Price\Http\Controllers\PriceController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('prices', PriceController::class)->names('price');
});
