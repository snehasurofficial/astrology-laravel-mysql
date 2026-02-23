<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\CheckoutController;

Route::prefix('v1/checkout')->group(function () {
    Route::post('details', [CheckoutController::class, 'fetchCheckoutDetails']);
    Route::post('place-order', [CheckoutController::class, 'placeOrder']);
    Route::post('payment/create-razorpay-order', [CheckoutController::class, 'createRazorpayOrder']);
    Route::post('payment/verify', [CheckoutController::class, 'verifyPayment']);
    // Razorpay webhook endpoint
    Route::post('webhook/razorpay', [\App\Http\Controllers\Api\V1\RazorpayWebhookController::class, 'handle']);
});
