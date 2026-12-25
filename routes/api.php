<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\StoreInformationController;
use App\Http\Controllers\Api\StoreStatusController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Store Status & Information Public Endpoints
Route::get('store-status', [StoreStatusController::class, 'index']);
Route::get('store-information', [StoreInformationController::class, 'index']);
Route::get('store-info', [StoreInformationController::class, 'index']);
Route::get('settings', [StoreInformationController::class, 'index']);

// Catalog Public Endpoints (for Website Customer & Flutter)
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{category}', [CategoryController::class, 'show']);
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{product}', [ProductController::class, 'show']);

// Order Creation & Lookup (for Website Customer & Flutter)
Route::post('orders', [OrderController::class, 'store']);
Route::get('orders/lookup/{order_number}', [OrderController::class, 'lookup']);

// Protected Admin Routes (Requires API Token)
Route::middleware('auth.api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);
    Route::put('profile', [ProfileController::class, 'update']);
    Route::put('profile/password', [ProfileController::class, 'changePassword']);

    // Admin Store Status Management
    Route::post('store-status', [StoreStatusController::class, 'update']);
    Route::put('store-status', [StoreStatusController::class, 'update']);

    // Admin Centralized Store Information Management
    Route::post('store-information', [StoreInformationController::class, 'update']);
    Route::put('store-information', [StoreInformationController::class, 'update']);
    Route::post('store-info', [StoreInformationController::class, 'update']);
    Route::put('store-info', [StoreInformationController::class, 'update']);
    Route::post('settings', [StoreInformationController::class, 'update']);
    Route::put('settings', [StoreInformationController::class, 'update']);

    // Admin Category Management
    Route::post('categories', [CategoryController::class, 'store']);
    Route::put('categories/{category}', [CategoryController::class, 'update']);
    Route::delete('categories/{category}', [CategoryController::class, 'destroy']);

    // Admin Product Management
    Route::post('products', [ProductController::class, 'store']);
    Route::put('products/{product}', [ProductController::class, 'update']);
    Route::delete('products/{product}', [ProductController::class, 'destroy']);

    // Admin Customer Management
    Route::apiResource('customers', CustomerController::class);

    // Admin Order Management
    Route::get('orders', [OrderController::class, 'index']);
    Route::get('orders/{order}', [OrderController::class, 'show']);
    Route::get('orders/{order}/receipt', [OrderController::class, 'receipt']);
    Route::put('orders/{order}', [OrderController::class, 'update']);
    Route::patch('orders/{order}', [OrderController::class, 'update']);
    Route::delete('orders/{order}', [OrderController::class, 'destroy']);
});
