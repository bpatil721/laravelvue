<?php

use Illuminate\Support\Facades\Route;
use Modules\Frontend\Http\Controllers\FrontendController;
use Modules\Backend\Http\Controllers\BackendController;


Route::get('/', [FrontendController::class, 'index']);
Route::group(['prefix'=>'backend'],function(){
    Route::get('/dashboard', [BackendController::class, 'dashboard'])->name('backend.dashboard');
});

Route::get('/test', function(){
    return view('test_demo');
});
require __DIR__ . '/auth.php';