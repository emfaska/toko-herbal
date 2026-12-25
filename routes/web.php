<?php

use App\Http\Controllers\Customer\CustomerCartController;
use App\Http\Controllers\Customer\CustomerCheckoutController;
use App\Http\Controllers\Customer\CustomerHomeController;
use App\Http\Controllers\Customer\CustomerOrderTrackingController;
use App\Http\Controllers\Customer\CustomerProductController;
use Illuminate\Support\Facades\Route;

// Customer Website Routes
Route::get('/', [CustomerHomeController::class, 'index'])->name('customer.home');
Route::get('/products', [CustomerProductController::class, 'index'])->name('customer.products.index');
Route::get('/products/{product:slug}', [CustomerProductController::class, 'show'])->name('customer.products.show');

// Cart Routes
Route::get('/cart', [CustomerCartController::class, 'index'])->name('customer.cart.index');
Route::post('/cart/add', [CustomerCartController::class, 'add'])->name('customer.cart.add');
Route::patch('/cart/{product}', [CustomerCartController::class, 'update'])->name('customer.cart.update');
Route::delete('/cart/{product}', [CustomerCartController::class, 'remove'])->name('customer.cart.remove');

// Checkout & Order Routes
Route::get('/checkout', [CustomerCheckoutController::class, 'index'])->name('customer.checkout.index');
Route::post('/checkout', [CustomerCheckoutController::class, 'store'])->name('customer.checkout.store');
Route::get('/order-success/{order_number}', [CustomerCheckoutController::class, 'success'])->name('customer.order.success');
Route::get('/track-order', [CustomerOrderTrackingController::class, 'index'])->name('customer.order.track');
