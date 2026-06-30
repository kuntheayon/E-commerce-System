<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\WishlistController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\CheckoutController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\ReviewController;
use App\Http\Controllers\API\Admin\UserController as AdminUserController;
use App\Http\Controllers\API\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\API\Admin\DashboardController as ApiDashboardController;

/* Public API Endpoints */
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/products/{id}/reviews', [ReviewController::class, 'index']);

/* Authentication Gateways */
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/* Sanctum Protected Client API Routing */
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // User Profile - POST for file upload support
    Route::get('/profile', [\App\Http\Controllers\API\ProfileController::class, 'show']);
    Route::post('/profile', [\App\Http\Controllers\API\ProfileController::class, 'update']);
    Route::put('/profile/password', [\App\Http\Controllers\API\ProfileController::class, 'changePassword']);

    // Wishlist system
    Route::apiResource('wishlist', WishlistController::class)->except(['update', 'show']);

    // Cart system
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::patch('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);

    // Order Processing & History
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);

    // Reviews
    Route::post('/products/{id}/reviews', [ReviewController::class, 'store']);
});

/* Admin API Routing (requires admin role via gate) */
Route::middleware(['auth:sanctum', 'can:access-admin'])->prefix('admin')->name('admin.api.')->group(function () {
    Route::get('/dashboard', [ApiDashboardController::class, 'index']);
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('products', ProductController::class);
    Route::get('/users', [AdminUserController::class, 'index']);
    Route::post('/users/{id}', [AdminUserController::class, 'update']);
    Route::get('/orders', [AdminOrderController::class, 'index']);
    Route::get('/orders/{id}', [AdminOrderController::class, 'show']);
});