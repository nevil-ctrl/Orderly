<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::post('/auth/send-otp', [\App\Http\Controllers\Auth\OtpController::class, 'send']);
Route::post('/auth/verify-otp', [\App\Http\Controllers\Auth\OtpController::class, 'verify']);

// Простые маршруты для продуктов (frontend)
Route::resource('products', \App\Http\Controllers\ProductController::class)->only(['index', 'show', 'create', 'store']);
