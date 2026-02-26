<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\UserController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\RazorpayWebhookController;


// Webhook (no auth - validated via Razorpay signature)
Route::post('/webhooks/razorpay', [RazorpayWebhookController::class, 'handle']);

//Auth Routers
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/test', function (Request $request) {
    $user = \App\Models\User::first();

    $token = $user->createToken(12311);

    return ['token' => $token->plainTextToken];
});



// Cart Routes
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/products', [ProductController::class, 'getProducts']);
    Route::get('/products/{product}', [ProductController::class, 'getProduct']);
    Route::get('/categories', [ProductController::class, 'getCategories']);
    
    //dashboard get request
    Route::get('/home', [DashboardController::class, 'dashboard']);

    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/', [CartController::class, 'store']);
        Route::patch('/update/{cart}', [CartController::class, 'update']);
        Route::delete('/remove/{cart}', [CartController::class, 'remove']);
    });

    // Address Routes
    Route::get('/addresses', [AddressController::class, 'index']);
    Route::get('/addresses/{address}', [AddressController::class, 'show']);
    Route::post('/addresses', [AddressController::class, 'store']);
    Route::patch('/addresses/{address}', [AddressController::class, 'update']);

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::patch('/profile', [ProfileController::class, 'update']);
    Route::patch('/profile/password', [ProfileController::class, 'changePassword']);

    // Favorites Routes
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{product}', [FavoriteController::class, 'destroy']);

    // Order Routes
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::post('/orders/{order}/verify-payment', [OrderController::class, 'verifyPayment']);
});
