<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UbahStringController;

Route::get('/', [UbahStringController::class, 'index']);
Route::get('/', [UbahStringController::class, 'store']);