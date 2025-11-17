<?php

use Illuminate\Support\Facades\Route;
use Modules\Banner\Http\Controllers\BannerController;

Route::prefix('admin')->middleware(['admin'])->group(function () {
     Route::resource('banners', BannerController::class)->names('admin.banner');   
});
