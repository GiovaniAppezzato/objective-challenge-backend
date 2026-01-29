<?php

use App\Http\Controllers\TestConnectionController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', TestConnectionController::class);

Route::prefix('/conta')->group(function () {
    Route::post('/', [AccountController::class, 'store']);
});
