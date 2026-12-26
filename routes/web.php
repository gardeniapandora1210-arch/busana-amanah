<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CustomOrderController as AdminCustomOrderController;

Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/katalog', [StoreController::class, 'catalog'])->name('catalog');
Route::get('/produk/{product:slug}', [StoreController::class, 'show'])->name('products.show');
Route::get('/tentang-kami', [StoreController::class, 'about'])->name('about');
Route::get('/kontak', [StoreController::class, 'contact'])->name('contact');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{key}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
Route::get('/pesanan/cek', [OrderController::class, 'trackForm'])->name('orders.track');
Route::post('/pesanan/cek', [OrderController::class, 'track'])->name('orders.track.result');

Route::get('/pesanan-jahit', [CustomOrderController::class, 'create'])->name('custom.create');
Route::post('/pesanan-jahit', [CustomOrderController::class, 'store'])->name('custom.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::get('/orders-export/csv', [AdminOrderController::class, 'export'])->name('orders.export');
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/custom-orders', [AdminCustomOrderController::class, 'index'])->name('custom-orders.index');
        Route::patch('/custom-orders/{customOrder}', [AdminCustomOrderController::class, 'update'])->name('custom-orders.update');
    });
});
