<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = \App\Models\Category::with(['products' => function($query) {
        $query->where('is_active', true);
    }])->get();
    $products = \App\Models\Product::where('is_active', true)->latest()->get();

    return view('home', compact('categories', 'products'));
})->name('home');

Route::get('/login', function () {
    return redirect()->route('auth.login');
});
Route::get('/auth/login', [\App\Http\Controllers\Auth\OtpController::class, 'showLoginForm'])->name('auth.login');
Route::post('/auth/send-otp', [\App\Http\Controllers\Auth\OtpController::class, 'send'])->name('auth.send-otp');
Route::post('/auth/verify-otp', [\App\Http\Controllers\Auth\OtpController::class, 'verify'])->name('auth.verify-otp');

// Простые маршруты для продуктов (frontend)
Route::resource('products', \App\Http\Controllers\ProductController::class)->only(['index', 'show', 'create', 'store']);

// Cart routes
Route::get('cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('cart', [\App\Http\Controllers\CartController::class, 'store'])->name('cart.store');
Route::patch('cart/{id}', [\App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('cart/{id}', [\App\Http\Controllers\CartController::class, 'destroy'])->name('cart.destroy');

// Profile route
Route::middleware('auth')->group(function () {
    Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    
    // Checkout routes
    Route::get('checkout', [\App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('checkout', [\App\Http\Controllers\CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('order/{order}/success', function (\App\Models\Order $order) {
        return view('orders.success', compact('order'));
    })->name('order.success');
    
    // Reservation routes
    Route::get('reservations/create', [\App\Http\Controllers\ReservationController::class, 'create'])->name('reservations.create');
    Route::post('reservations', [\App\Http\Controllers\ReservationController::class, 'store'])->name('reservations.store');
    
    // Logout route
    Route::post('logout', function () {
        \Illuminate\Support\Facades\Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});

// Temporary route for recipes.create
Route::get('/recipes/create', function () {
    return redirect()->route('products.create');
})->name('recipes.create');
