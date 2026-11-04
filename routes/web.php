<?php

use App\Http\Controllers\Web\StorefrontController;
use App\Http\Controllers\Web\WebAuthController;
use App\Http\Controllers\Web\WebCartController;
use App\Http\Controllers\Web\WebCheckoutController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Storefront & Customer Journeys
|--------------------------------------------------------------------------
*/

// Language Switcher
Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }

    return back();
})->name('language.switch');

// Public Catalog
Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/shop', [StorefrontController::class, 'shop'])->name('shop');
Route::get('/products/{slug}', [StorefrontController::class, 'product'])->name('product.show');

// Shopping Bag
Route::get('/cart', [WebCartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [WebCartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [WebCartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [WebCartController::class, 'remove'])->name('cart.remove');

// Authentication & Socialite
Route::middleware('guest')->group(function () {
    Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register'])->name('register.submit');
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->name('login.submit');

    // Password Reset (OTP Flow)
    Route::get('/forgot-password', [WebAuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [WebAuthController::class, 'sendResetOtp'])->name('password.email');
    Route::get('/reset-password', [WebAuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [WebAuthController::class, 'resetPassword'])->name('password.update');

    // Google OAuth 2.0
    Route::get('/auth/google', [WebAuthController::class, 'googleRedirect'])->name('auth.google');
    Route::get('/auth/google/callback', [WebAuthController::class, 'googleCallback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

    // MustVerifyEmail OTP Flow
    Route::get('/verify-email', [WebAuthController::class, 'showVerifyEmail'])->name('verification.notice');
    Route::post('/verify-email', [WebAuthController::class, 'verifyEmail'])->name('verification.verify');
    Route::post('/verify-email/resend', [WebAuthController::class, 'resendOtp'])->name('verification.resend');

    // Checkout & Order Placement
    Route::get('/checkout', [WebCheckoutController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout/coupon', [WebCheckoutController::class, 'applyCoupon'])->name('checkout.coupon');
    Route::post('/checkout/coupon/remove', [WebCheckoutController::class, 'removeCoupon'])->name('checkout.coupon.remove');
    Route::post('/checkout/process', [WebCheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/orders/confirmation/{orderNumber}', [WebCheckoutController::class, 'confirmation'])->name('checkout.confirmation');

    // Account & Order History
    Route::get('/account/orders', [WebAuthController::class, 'orders'])->name('account.orders');
});

// Printable Packing Slip / Thermal Receipt (Admin or Owner)
Route::get('/orders/{order}/packing-slip', [WebAuthController::class, 'packingSlip'])
    ->middleware('auth')
    ->name('orders.packing-slip');
