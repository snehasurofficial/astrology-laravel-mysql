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

        $course = Course::with([
            'instructors',
            'category',
            'lessons',
            'liveClasses',
            // Add any other related models here as needed
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $course
        ]);
    }

    /**
     * Get user's enrolled courses
     */
    // public function enrolled(Request $request)
    // {
    //     $enrollments = Enrollment::where('user_id', $request->user()->id)
    //         ->with(['course.instructor'])
    //         ->orderByDesc('created_at')
    //         ->paginate(20);

    //     return response()->json([
    //         'success' => true,
    //         'data' => $enrollments
    //     ]);
    // }
public function enrolled(Request $request)
{
    try {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

     $enrollments = Enrollment::with([
        'course:id,title,slug,status',        // no instructor_id needed — it's a pivot
        'course.instructors:id,first_name,email',   // BelongsToMany via course_instructor pivot
        'liveClass:id,title,slug',
    ])
    ->where('user_id', $user->id)
    ->latest()
    ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $enrollments
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'line'    => $e->getLine(),
            'file'    => $e->getFile(),
        ], 500);
    }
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




     /**
     * API: Create a new enrollment
     */
    public function enroll(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'status' => 'nullable|string',
            'purchased_at' => 'nullable|date',
            'payment_method' => 'nullable|string',
        ]);

        // Check if enrollment already exists
        $existingEnrollment = \App\Models\Enrollment::where('user_id', $validated['user_id'])
            ->where('course_id', $validated['course_id'])
            ->first();

        if ($existingEnrollment) {
            return response()->json([
                'success' => false,
                'message' => 'User is already enrolled in this course.'
            ], 422);
        }

        try {
            \DB::beginTransaction();

            $course = \App\Models\Course::find($validated['course_id']);
            $coursePrice = $course->price ?? 0;

            // Handle wallet payment if selected
            $finalPaymentMethod = $validated['payment_method'] ?? null;
            if (($validated['payment_method'] ?? null) === 'wallet' && $coursePrice > 0) {
                if (method_exists($this, 'calculateWalletPayment') && method_exists($this, 'processWalletPayment') && method_exists($this, 'getPaymentMethodWithWallet')) {
                    $paymentSplit = $this->calculateWalletPayment($coursePrice);
                    if ($paymentSplit['wallet_amount'] > 0) {
                        $this->processWalletPayment(
                            userId: $validated['user_id'],
                            amount: $paymentSplit['wallet_amount'],
                            type: 'course_payment',
                            description: "Enrollment in {$course->title}",
                            relatedId: null,
                            relatedType: 'App\\Models\\Enrollment'
                        );
                    }
                    $finalPaymentMethod = $this->getPaymentMethodWithWallet(
                        $validated['payment_method'],
                        $paymentSplit['fully_paid']
                    );
                }
            }

            $enrollment = \App\Models\Enrollment::create([
                'user_id' => $validated['user_id'],
                'course_id' => $validated['course_id'],
                'status' => $validated['status'] ?? 'active',
                'purchased_at' => $validated['purchased_at'] ?? now(),
            ]);

            // Send notification
            if (class_exists('App\\Services\\NotificationService')) {
                app(\App\Services\NotificationService::class)->send(
                    userId: $validated['user_id'],
                    title: 'Course Enrollment Successful',
                    message: "You have been enrolled in {$course->title}",
                    type: 'enrollment',
                    relatedId: $enrollment->id,
                    relatedType: 'App\\Models\\Enrollment'
                );
            }

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Enrollment created successfully.',
                'data' => $enrollment
            ], 201);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create enrollment: ' . $e->getMessage()
            ], 500);
        }
    }
}
