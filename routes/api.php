<?php

use App\Http\Controllers\TestConnectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', TestConnectionController::class);
