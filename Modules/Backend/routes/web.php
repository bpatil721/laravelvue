<?php

use Illuminate\Support\Facades\Route;
use Modules\Backend\Http\Controllers\BackendController;
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [BackendController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('logout', [BackendController::class, 'logout'])->name('admin.logout');
    Route::get('user', [BackendController::class, 'profile'])->name('user');
});


Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('backends', BackendController::class)->names('backend');
});
