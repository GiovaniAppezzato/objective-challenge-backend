<?php

use App\Http\Controllers\TestConnectionController;
use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

Route::get('/', TestConnectionController::class);

Route::prefix('/conta')->group(function () {
    Route::get('/', [AccountController::class, 'show']);
    Route::post('/', [AccountController::class, 'store']);
});
