<?php

use Illuminate\Support\Facades\Route;

// LMS API routes
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\LiveClassController;
use App\Http\Controllers\Api\V1\LiveClassRoomController;

Route::prefix('v1')->group(function () {
	// Courses
	Route::get('/courses', [CourseController::class, 'index']);
	Route::get('/courses/{id}', [CourseController::class, 'show']);

	// Public API endpoint for enrollment (for frontend server)
	Route::post('/courses/enroll', [CourseController::class, 'enroll']);

	// Enrollments (protected)
	Route::middleware('auth:sanctum')->group(function () {
		Route::get('/enrollments', [CourseController::class, 'enrolled']);
		Route::post('/courses/{id}/enroll', [CourseController::class, 'enroll']);
		Route::get('/enrollments/{id}', [CourseController::class, 'enrollmentDetails']);

		Route::middleware('role:Instructor|instructor|Admin|admin|Super Admin')->group(function () {
			Route::post('/live-classes', [LiveClassController::class, 'store']);
			Route::get('/live-classes', [LiveClassController::class, 'index']);
			Route::get('/live-classes/{liveClass}', [LiveClassController::class, 'show']);
			Route::put('/live-classes/{liveClass}', [LiveClassController::class, 'update']);
			Route::delete('/live-classes/{liveClass}', [LiveClassController::class, 'destroy']);
			Route::post('/live-classes/{liveClass}/start', [LiveClassController::class, 'start']);
			Route::post('/live-classes/{liveClass}/sync-recording', [LiveClassController::class, 'syncRecording']);
		});

		Route::middleware('role:Student|student|Admin|admin|Super Admin|Instructor|instructor')->group(function () {
			Route::get('/my-live-classes', [LiveClassController::class, 'myLiveClasses']);
			Route::post('/live-classes/{liveClass}/enroll', [LiveClassController::class, 'enroll']);
			Route::get('/live-classes/{liveClass}/participants/join', [LiveClassController::class, 'join'])->middleware('check.enrollment:liveClass');
			Route::get('/live-classes/{liveClass}/join', [LiveClassController::class, 'join'])->middleware('check.enrollment:liveClass');
			Route::get('/live-classes/{liveClass}/recording', [LiveClassController::class, 'recording'])->middleware('check.enrollment:liveClass');

			// Live Class Room endpoints
			Route::get('/live-classes/{liveClass}/room', [LiveClassRoomController::class, 'show'])->middleware('check.enrollment:liveClass');
			Route::post('/live-classes/{liveClass}/end', [LiveClassRoomController::class, 'end']);
			Route::get('/live-classes/{liveClass}/room/recording', [LiveClassRoomController::class, 'recording'])->middleware('check.enrollment:liveClass');
		});
	});
});
