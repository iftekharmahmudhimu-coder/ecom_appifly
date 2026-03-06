<?php

use App\Http\Controllers\Api\V1\AccountController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CatalogController;
use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('logout-all', [AuthController::class, 'logoutAll']);
        });
    });

    Route::prefix('catalog')->group(function () {
        Route::get('products', [CatalogController::class, 'products']);
        Route::get('products/{product}', [CatalogController::class, 'productShow']);
        Route::get('categories', [CatalogController::class, 'categories']);
        Route::get('brands', [CatalogController::class, 'brands']);
    });

    // Payment gateways usually call this endpoint server-to-server.
    Route::post('payments/callback/{gateway}', [PaymentController::class, 'callback']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::prefix('account')->group(function () {
            Route::get('profile', [AccountController::class, 'profile']);
            Route::put('profile', [AccountController::class, 'updateProfile']);
            Route::get('addresses', [AccountController::class, 'addresses']);
            Route::post('addresses', [AccountController::class, 'storeAddress']);
            Route::put('addresses/{address}', [AccountController::class, 'updateAddress']);
            Route::delete('addresses/{address}', [AccountController::class, 'deleteAddress']);
        });

        Route::prefix('orders')->group(function () {
            Route::get('/', [OrderController::class, 'index']);
            Route::get('{order}', [OrderController::class, 'show']);
            Route::post('/', [OrderController::class, 'store']);
            Route::post('{order}/cancel', [OrderController::class, 'cancel']);
        });

        Route::prefix('checkout')->group(function () {
            Route::post('summary', [CheckoutController::class, 'summary']);
            Route::post('apply-promo', [CheckoutController::class, 'applyPromo']);
            Route::post('confirm', [CheckoutController::class, 'confirm']);
        });

        Route::prefix('payments')->group(function () {
            Route::post('init', [PaymentController::class, 'init']);
            Route::get('{order}/status', [PaymentController::class, 'status']);
        });
    });
});
