<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    /**
     * Get total reviews and average rating for a reviewable item
     */
    public function summary(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'reviewable_type' => 'required|string',
            'reviewable_id' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $reviewableType = $this->normalizeReviewableType($request->string('reviewable_type')->value());

        if (! $reviewableType || ! class_exists($reviewableType)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid reviewable type.',
            ], 422);
        }

        $reviewable = $reviewableType::find($request->integer('reviewable_id'));

        if (! $reviewable) {
            return response()->json([
                'status' => false,
                'message' => 'Review target not found.',
            ], 404);
        }

        // Use HasReviews trait if available, otherwise fallback to Review model
        if (method_exists($reviewable, 'approvedReviews')) {
            $total = $reviewable->approvedReviews()->count();
            $average = round($reviewable->approvedReviews()->avg('rating') ?? 0, 1);
        } else {
            $total = \App\Models\Review::where('reviewable_type', $reviewableType)
                ->where('reviewable_id', $reviewable->id)
                ->where('status', 'approved')
                ->count();
            $average = round(\App\Models\Review::where('reviewable_type', $reviewableType)
                ->where('reviewable_id', $reviewable->id)
                ->where('status', 'approved')
                ->avg('rating') ?? 0, 1);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'total_reviews' => $total,
                'average_rating' => $average,
            ],
        ]);
    }
    protected array $reviewableTypeMap = [
        'product' => 'App\\Models\\Product',
        'course' => 'App\\Models\\Course',
        'astrologer' => 'App\\Models\\Astrologer',
    ];

    public function store(Request $request, ReviewService $reviewService): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'reviewable_type' => 'required|string',
            'reviewable_id' => 'required|integer|min:1',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'required|string|min:20|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $reviewableType = $this->normalizeReviewableType($request->string('reviewable_type')->value());

        if (! $reviewableType || ! class_exists($reviewableType)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid reviewable type.',
            ], 422);
        }

        $reviewable = $reviewableType::find($request->integer('reviewable_id'));

        if (! $reviewable) {
            return response()->json([
                'status' => false,
                'message' => 'Review target not found.',
            ], 404);
        }

        $eligibility = $reviewService->canUserReview(
            $request->user()->id,
            $reviewableType,
            $request->integer('reviewable_id')
        );

        if (! $eligibility['can_review']) {
            return response()->json([
                'status' => false,
                'message' => $eligibility['reason'] === 'already_reviewed'
                    ? 'You have already reviewed this item.'
                    : 'You need to purchase, book, or enroll before reviewing this item.',
                'reason' => $eligibility['reason'],
            ], 422);
        }

        try {
            $review = $reviewService->createReview(
                userId: $request->user()->id,
                reviewableType: $reviewableType,
                reviewableId: $request->integer('reviewable_id'),
                rating: $request->integer('rating'),
                title: $request->input('title'),
                comment: $request->input('comment'),
                isVerifiedPurchase: $eligibility['is_verified'] ?? false,
            );

            return response()->json([
                'status' => true,
                'message' => 'Review submitted successfully and is pending approval.',
                'data' => $review->fresh(),
            ], 201);
        } catch (\Throwable $exception) {
            return response()->json([
                'status' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    protected function normalizeReviewableType(string $reviewableType): ?string
    {
        $normalizedType = strtolower(trim($reviewableType));

        return $this->reviewableTypeMap[$normalizedType] ?? $reviewableType;
    }
}
