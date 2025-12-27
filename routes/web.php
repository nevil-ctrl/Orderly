<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = \App\Models\Category::withCount('products')->get();
    $products = \App\Models\Product::where('is_active', true)->latest()->get();

    return view('home', compact('categories', 'products'));
});

Route::post('/auth/send-otp', [\App\Http\Controllers\Auth\OtpController::class, 'send']);
Route::post('/auth/verify-otp', [\App\Http\Controllers\Auth\OtpController::class, 'verify']);

// Простые маршруты для продуктов (frontend)
Route::resource('products', \App\Http\Controllers\ProductController::class)->only(['index', 'show', 'create', 'store']);

// Cart routes
Route::get('cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('cart', [\App\Http\Controllers\CartController::class, 'store'])->name('cart.store');
Route::patch('cart/{id}', [\App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('cart/{id}', [\App\Http\Controllers\CartController::class, 'destroy'])->name('cart.destroy');
