<?php
// APi is main branch
use App\Http\Controllers\Api\V1\AuthController as V1AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;



// ==================== Modular API Route Includes ====================abc
require __DIR__.'/api/astrologer.php';
require __DIR__.'/api/skill.php';
require __DIR__.'/api/language.php';
require __DIR__.'/api/ecommerce.php';
require __DIR__.'/api/lms.php';
require __DIR__.'/api/other.php';
require __DIR__.'/api/checkout.php';
Route::prefix('v1')->group(function () {

    Route::post('login', [V1AuthController::class, 'login']);
    Route::post('login/otp/request', [V1AuthController::class, 'requestOtp']);
    Route::post('login/otp/resend', [V1AuthController::class, 'resendOtp']);
    Route::post('login/otp/verify', [V1AuthController::class, 'verifyOtp']);
    Route::post('register', [V1AuthController::class, 'register']);
    Route::post('forgot-password', [V1AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [V1AuthController::class, 'resetPassword']);
    Route::get('get-roles', [V1AuthController::class, 'get_roles']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::put('user/profile', [V1AuthController::class, 'updateProfile']);
        Route::post('logout', [V1AuthController::class, 'logout']);
        Route::get('user', [V1AuthController::class, 'user']);
        // Add other protected v1 routes here

        // Reschedule booking (user or astrologer)
        Route::post('booking/reschedule', [\App\Http\Controllers\Api\V1\BookingController::class, 'rescheduleBooking']);

    });
});




Route::middleware('auth:api')->group(function () {
    Route::get('profile', [AuthController::class, 'profile']);
    // Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);

});

