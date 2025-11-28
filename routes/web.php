<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArithmeticController;

Route::get('/', function () {
    return view('welcome');
});

// Arithmetic Calculator Routes
Route::get('/calculator', [ArithmeticController::class, 'index'])->name('calculator.index');
Route::post('/calculator/calculate', [ArithmeticController::class, 'calculate'])->name('calculator.calculate');
