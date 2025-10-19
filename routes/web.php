<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;

// Route default
Route::get('/', function () {
    return view('welcome');
});

// Route untuk kalkulator, bisa handle GET dan POST
Route::match(['get','post'], '/calculator', [CalculatorController::class, 'index']);
