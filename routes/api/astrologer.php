<?php

use Illuminate\Support\Facades\Route;

// Astrologer/Consultant API routes

use App\Http\Controllers\Api\V1\AstrologerApiController;
use App\Http\Controllers\Api\V1\AstrologerAbuseReportController;
use App\Http\Controllers\Api\V1\BookingController;


use App\Http\Controllers\Api\V1\SkillApiController;



Route::prefix('v1')->group(function () {
	 Route::get('/skills', [SkillApiController::class, 'index']);
	// Astrologers
	Route::get('/astrologers', [BookingController::class, 'astrologers']);
	Route::get('/astrologers/filter', [AstrologerApiController::class, 'filter']);
	Route::get('/astrologers/{idOrSlug}', [BookingController::class, 'astrologerDetails']);
	Route::get('/astrologers/{id}/session-duration', [BookingController::class, 'sessionDuration']);
	// Get available slots
	Route::get('/available-slots', [BookingController::class, 'availableSlots']);

	// API: Create Astrologer
	Route::post('/astrologers', [AstrologerApiController::class, 'store']);

	Route::middleware('auth:sanctum')->group(function () {
		Route::get('/astrologer/profile', [AstrologerApiController::class, 'showProfile']);
		Route::match(['put', 'patch'], '/astrologer/profile', [AstrologerApiController::class, 'updateProfile']);
		Route::get('/booking-by-id/{id}', [BookingController::class, 'getBookingById']);
		Route::get('/astrologer-abuse-reports', [AstrologerAbuseReportController::class, 'index']);
		Route::post('/astrologer-abuse-reports', [AstrologerAbuseReportController::class, 'store']);
		Route::patch('/bookings/{id}/astrologer-note', [BookingController::class, 'updateAstrologerNote']);
		Route::patch('/bookings/{id}/astrologer-note-status', [BookingController::class, 'updateAstrologerNoteStatus']);
		Route::patch('/booking-by-id/{id}', [BookingController::class, 'updateBookingById']);
		Route::get('/bookings', [BookingController::class, 'index']);
        Route::post('/bookings', [BookingController::class, 'store']);
		Route::get('/bookings/{id}', [BookingController::class, 'show']);
		Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel']);
		// Named route for appointment cancel
		// Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('astrologer.appointment.cancel');
        Route::get('astrologer/{id}/bookings', [BookingController::class, 'bookingsByAstrologer']);
		// Razorpay: Create booking after successful payment
		Route::post('/razorpay/booking', [\App\Http\Controllers\Api\V1\RazorpayBookingController::class, 'createBookingAfterPayment']);
		// Razorpay: Create order and verify payment
		Route::post('/razorpay/order', [\App\Http\Controllers\Api\V1\RazorpayBookingController::class, 'createRazorpayOrder']);
		Route::post('/razorpay/verify', [\App\Http\Controllers\Api\V1\RazorpayBookingController::class, 'verifyRazorpayPayment']);
	});
});
