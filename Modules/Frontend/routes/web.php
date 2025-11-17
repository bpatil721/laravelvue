<?php

use Illuminate\Support\Facades\Route;
use Modules\Frontend\Http\Controllers\FrontendController;

Route::resource('frontends', FrontendController::class)->names('frontend');

Route::get('product-detail/{id}',[FrontendController::class,'getProductDetail']);

Route::get('shop',[FrontendController::class,'getShop'])->name('shop');