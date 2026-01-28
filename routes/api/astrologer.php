<?php

use Illuminate\Support\Facades\Route;

// Astrologer/Consultant API routes

use App\Http\Controllers\Api\V1\AstrologerApiController;
use App\Http\Controllers\Api\V1\BookingController;

Route::prefix('v1')->group(function () {
	// Astrologers
	Route::get('/astrologers', [BookingController::class, 'astrologers']);
	Route::get('/astrologers/{id}', [BookingController::class, 'astrologerDetails']);
	Route::get('/astrologers/{id}/session-duration', [BookingController::class, 'sessionDuration']);
	// Get available slots
	Route::get('/available-slots', [BookingController::class, 'availableSlots']);

	// API: Create Astrologer
	Route::post('/astrologers', [AstrologerApiController::class, 'store']);

	Route::middleware('auth:sanctum')->group(function () {
		Route::get('/booking-by-id/{id}', [BookingController::class, 'getBookingById']);
		// Route::patch('/bookings/{id}/astrologer-note', [BookingController::class, 'updateAstrologerNote']);
		Route::patch('/booking-by-id/{id}', [BookingController::class, 'updateBookingById']);
		Route::get('/bookings', [BookingController::class, 'index']);
        Route::post('/bookings', [BookingController::class, 'store']);
		Route::get('/bookings/{id}', [BookingController::class, 'show']);
		Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel']);
        Route::get('astrologer/{id}/bookings', [BookingController::class, 'bookingsByAstrologer']);
	});
});
