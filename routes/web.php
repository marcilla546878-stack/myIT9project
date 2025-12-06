<?php

use Illuminate\Support\Facades\Route;


// Admin Controller
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\CategoryController;


// User Controller
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\User\ShopController;
use App\Http\Controllers\UserController;



// Auth
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'register'])->middleware('guest');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Home 
Route::get('/', function () {
    return view('home');
})->name('home');
Route::get('/shop', [ShopController::class, 'shop'])->name('user.shop');


// Admin

Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);

    Route::get('orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{id}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('delivery', [App\Http\Controllers\Admin\DeliveryController::class, 'index'])->name('delivery.index');
    Route::get('delivery/create', [App\Http\Controllers\Admin\DeliveryController::class, 'create'])->name('delivery.create');
    Route::post('delivery', [App\Http\Controllers\Admin\DeliveryController::class, 'store'])->name('delivery.store');
    Route::put('delivery/{id}', [App\Http\Controllers\Admin\DeliveryController::class, 'update'])->name('delivery.update');

    Route::get('payments', [App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{id}', [App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('payments.show');
});



// Update profile
Route::post('/profile', [UserController::class, 'updateProfile'])->middleware('auth')->name('profile.update');


// USER SHOP ROUTES
Route::get('/shop', [ShopController::class, 'shop'])->name('shop');
Route::get('/product/{id}', [ShopController::class, 'productDetails'])->name('product.details');
Route::post('/order-now/{id}', [ShopController::class, 'orderNow'])->name('order.now');

Route::get('/orders', [ShopController::class, 'orders'])->name('user.orders');
Route::get('/delivery', [ShopController::class, 'delivery'])->name('delivery');
Route::get('/payment', [ShopController::class, 'payment'])->name('payment');
