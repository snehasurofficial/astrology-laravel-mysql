<?php

use Illuminate\Support\Facades\Route;

// LMS API routes
use App\Http\Controllers\Api\V1\CourseController;

Route::prefix('v1')->group(function () {
	// Courses
	Route::get('/courses', [CourseController::class, 'index']);
	Route::get('/courses/{id}', [CourseController::class, 'show']);
	// Enrollments (protected)
	Route::middleware('auth:sanctum')->group(function () {
		Route::get('/enrollments', [CourseController::class, 'enrolled']);
		Route::post('/courses/{id}/enroll', [CourseController::class, 'enroll']);
		Route::get('/enrollments/{id}', [CourseController::class, 'enrollmentDetails']);
	});
});
