<?php

use App\Http\Controllers\Api\V1\AddressController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V1 Routes
|--------------------------------------------------------------------------
|
| Clean, enterprise RESTful endpoints designed for Mobile Apps and SPA/Storefronts.
| All responses strictly adhere to the standard JSON response envelope:
| { "status": true, "message": "...", "data": {...}, "errors": null }
|
*/

Route::prefix('v1')->group(function () {
    // ---------------------------------------------------------------------
    // Authentication & Email Verification Flow
    // ---------------------------------------------------------------------
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('google', [AuthController::class, 'googleAuth']);
        Route::post('verify-email', [AuthController::class, 'verifyEmail']);
        Route::post('resend-verification', [AuthController::class, 'resendVerificationOtp']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('profile', [AuthController::class, 'profile']);
            Route::post('logout', [AuthController::class, 'logout']);
        });
    });

    // ---------------------------------------------------------------------
    // Egyptian Locations & Shipping Zones (API)
    // ---------------------------------------------------------------------
    Route::get('locations/governorates', [AddressController::class, 'governorates']);
    Route::get('locations/cities', [AddressController::class, 'cities']);

    // ---------------------------------------------------------------------
    // Public Catalog Browsing
    // ---------------------------------------------------------------------
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/{slug}', [ProductController::class, 'show']);

    // ---------------------------------------------------------------------
    // Shopping Bag / Cart (Works for guests with X-Session-Id or Auth users)
    // ---------------------------------------------------------------------
    Route::get('cart', [CartController::class, 'index']);
    Route::post('cart/items', [CartController::class, 'store']);
    Route::patch('cart/items/{id}', [CartController::class, 'update']);
    Route::delete('cart/items/{id}', [CartController::class, 'destroy']);
    Route::delete('cart', [CartController::class, 'clear']);

    // ---------------------------------------------------------------------
    // Protected Customer Routes (Requires Sanctum Token)
    // ---------------------------------------------------------------------
    Route::middleware('auth:sanctum')->group(function () {
        // Address Management
        Route::prefix('user')->group(function () {
            Route::get('addresses', [AddressController::class, 'index']);
            Route::post('addresses', [AddressController::class, 'store']);
            Route::put('addresses/{address}', [AddressController::class, 'update']);
            Route::delete('addresses/{address}', [AddressController::class, 'destroy']);
        });

        // Checkout & Orders
        Route::post('checkout/preview', [CheckoutController::class, 'preview']);
        Route::post('orders/checkout', [CheckoutController::class, 'checkout']);
        Route::get('orders/history', [OrderController::class, 'history']);
        Route::get('orders/{orderNumber}', [OrderController::class, 'show']);
    });
});
