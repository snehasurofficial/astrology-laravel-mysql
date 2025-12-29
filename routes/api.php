<?php

use App\Http\Controllers\PayPalWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/paypal/webhook', [PayPalWebhookController::class, 'handle']);