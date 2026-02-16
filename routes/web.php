<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\OrderController as AdminOrder;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\ProductController as UserProduct;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\OrderController as UserOrder;

// Landing Page
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');

// Auth Routes Manual
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Middleware Auth
Route::middleware(['auth'])->group(function () {
    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::resource('/products', AdminProduct::class);
        Route::resource('/categories', AdminCategory::class);
        Route::get('/orders', [AdminOrder::class, 'index'])->name('orders.index');
        Route::put('/orders/{order}/deliver', [AdminOrder::class, 'deliver'])->name('orders.deliver');
    });

    // User Routes
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');
        Route::get('/products', [UserProduct::class, 'index'])->name('products.index');
        Route::get('/products/{product}', [UserProduct::class, 'show'])->name('products.show');
        
        // Cart Routes - FIXED
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
        Route::post('/cart/{cart}/update', [CartController::class, 'update'])->name('cart.update');
        Route::post('/cart/{cart}/remove', [CartController::class, 'destroy'])->name('cart.destroy');
        
        // Order Routes
        Route::get('/orders', [UserOrder::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [UserOrder::class, 'show'])->name('orders.show');
        Route::get('/checkout', [UserOrder::class, 'checkout'])->name('orders.checkout');
        Route::post('/checkout', [UserOrder::class, 'processCheckout'])->name('orders.checkout.process');
        Route::post('/orders/{order}/rate', [UserOrder::class, 'rate'])->name('orders.rate');
    });
});