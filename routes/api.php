<?php
// APi is main branch
use App\Http\Controllers\PayPalWebhookController;
use App\Http\Controllers\EmailCampaignController;
use App\Http\Controllers\Api\V1\AuthController as V1AuthController;
use App\Http\Controllers\Api\V1\ProductController as V1ProductController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\WalletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\V1\PaymentGatewayController;



// ==================== Modular API Route Includes ====================
require __DIR__.'/api/astrologer.php';
require __DIR__.'/api/ecommerce.php';
require __DIR__.'/api/lms.php';
require __DIR__.'/api/other.php';
Route::prefix('v1')->group(function () {
    Route::post('login', [V1AuthController::class, 'login']);
    Route::post('register', [V1AuthController::class, 'register']);
    Route::post('forgot-password', [V1AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [V1AuthController::class, 'resetPassword']);  

    Route::middleware('auth:sanctum')->group(function () {
        Route::put('user/profile', [V1AuthController::class, 'updateProfile']);
        // Add other protected v1 routes here
    });
});

Route::middleware('auth:api')->group(function () {
    Route::get('profile', [AuthController::class, 'profile']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);

});

