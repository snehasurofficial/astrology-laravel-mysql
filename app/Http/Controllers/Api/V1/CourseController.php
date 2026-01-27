<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Get all courses
     */
    public function index(Request $request)
    {
        $query = Course::where('status', 'published');

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        if ($request->has('category_id')) {
            $query->where('course_category_id', $request->category_id);
        }

        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        $courses = $query->with(['instructors', 'category'])
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }

    /**
     * Get course details
     */
    public function show($id)
    {
        $course = Course::with(['instructors', 'category'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $course
        ]);
    }

    /**
     * Get user's enrolled courses
     */
    public function enrolled(Request $request)
    {
        $enrollments = Enrollment::where('user_id', $request->user()->id)
            ->with(['course.instructor'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $enrollments
        ]);
    }

    /**
     * Enroll in a course
     */
    public function enroll(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Already enrolled in this course'
            ], 422);
        }

        $enrollment = Enrollment::create([
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
            'enrollment_date' => now(),
            'status' => 'active',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Enrolled successfully',
            'data' => $enrollment->load('course')
        ], 201);
    }

    /**
     * Get enrollment details
     */
    public function enrollmentDetails(Request $request, $enrollmentId)
    {
        $enrollment = Enrollment::where('user_id', $request->user()->id)
            ->with(['course.instructor'])
            ->findOrFail($enrollmentId);

        return response()->json([
            'success' => true,
            'data' => $enrollment
        ]);
    }
}
