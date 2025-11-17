<?php

use Illuminate\Support\Facades\Route;
use Modules\Price\Http\Controllers\PriceController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('prices', PriceController::class)->names('price');
});
