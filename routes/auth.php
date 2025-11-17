<?php

use Illuminate\Support\Facades\Route;
use Modules\Frontend\Http\Controllers\FrontendController;
use Modules\Backend\Http\Controllers\BackendController;

Route::group(['prefix'=>'admin'],function(){
    Route::get('login',[BackendController::class,'index'])->name('admin.login');
    Route::post('post-login',[BackendController::class,'postLogin'])->name('post-login');
});

?>