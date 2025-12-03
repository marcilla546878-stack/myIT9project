<?php

use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;

// User Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShopController;


// ---------------------------------------------
// ADMIN ROUTES
// ---------------------------------------------
Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {

    // Dashboard (home for admin)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Show single order (admin panel)
    Route::get('/orders/{id}', [DashboardController::class, 'showOrder'])
        ->name('admin.orders.show');

    // List all orders for admin
    Route::get('/orders', [DashboardController::class, 'orders'])
        ->name('admin.orders');

    // Products CRUD (admin only)
    Route::resource('products', ProductController::class)
        ->names('admin.products');
});


// ---------------------------------------------
// USER / GUEST ROUTES
// ---------------------------------------------

// Shop
Route::get('/shop', [ShopController::class, 'index'])->name('shop');

// Home (for users)
Route::get('/', function () {
    return view('home');
})->name('home');


// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Profile
Route::get('/profile', function () {
    return view('profile');
})->middleware('auth')->name('profile');


// Checkout & Orders (User)
Route::middleware('auth')->group(function () {

    Route::post('/checkout', [OrderController::class,'checkout'])->name('checkout');

    // User viewing their own order
    Route::get('/order/{id}', [OrderController::class,'show'])->name('orders.show');

    Route::post('/orders', [OrderController::class,'store'])->name('orders.store');
});
