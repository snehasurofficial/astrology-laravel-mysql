<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    /**
     * Get approved reviews for a reviewable item
     */
    public function index(Request $request, ReviewService $reviewService): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'reviewable_type' => 'required|string',
            'reviewable_id' => 'required|integer|min:1',
            'sort_by' => 'nullable|in:recent,helpful,rating_high,rating_low',
            'rating' => 'nullable|integer|min:1|max:5',
            'verified_only' => 'nullable|boolean',
            'per_page' => 'nullable|integer|min:1|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first() ?: 'Please check the submitted review filters.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $reviewableType = $this->normalizeReviewableType($request->string('reviewable_type')->value());

        if (! $reviewableType || ! class_exists($reviewableType)) {
            return response()->json([
                'status' => false,
                'message' => 'The selected item type cannot be reviewed.',
            ], 422);
        }

        $reviewable = $reviewableType::find($request->integer('reviewable_id'));

        if (! $reviewable) {
            return response()->json([
                'status' => false,
                'message' => 'The item you are trying to review could not be found.',
            ], 404);
        }

        $reviews = $reviewService->getReviews(
            reviewableType: $reviewableType,
            reviewableId: $request->integer('reviewable_id'),
            sortBy: $request->input('sort_by', 'recent'),
            rating: $request->filled('rating') ? $request->integer('rating') : null,
            verifiedOnly: $request->boolean('verified_only'),
            perPage: $request->integer('per_page', 10),
        )->through(function ($review) {
            return [
                'id' => $review->id,
                'rating' => $review->rating,
                'title' => $review->title,
                'comment' => $review->comment,
                'is_verified_purchase' => $review->is_verified_purchase,
                'helpful_count' => $review->helpful_count,
                'not_helpful_count' => $review->not_helpful_count,
                'helpfulness_score' => $review->helpfulness_score,
                'created_at' => optional($review->created_at)?->toISOString(),
                'user' => [
                    'id' => $review->user?->id,
                    'name' => $review->user?->first_name . ' ' . $review->user?->middle_name . ' ' . $review->user?->last_name,
                ],
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Reviews fetched successfully.',
            'data' => $reviews->items(),
            'meta' => [
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'per_page' => $reviews->perPage(),
                'total' => $reviews->total(),
            ],
            'filters' => [
                'reviewable_type' => $request->input('reviewable_type'),
                'reviewable_id' => $request->integer('reviewable_id'),
                'sort_by' => $request->input('sort_by', 'recent'),
                'rating' => $request->filled('rating') ? $request->integer('rating') : null,
                'verified_only' => $request->boolean('verified_only'),
            ],
        ]);
    }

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
                'message' => $validator->errors()->first() ?: 'Please check the submitted review details.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $reviewableType = $this->normalizeReviewableType($request->string('reviewable_type')->value());

        if (! $reviewableType || ! class_exists($reviewableType)) {
            return response()->json([
                'status' => false,
                'message' => 'The selected item type cannot be reviewed.',
            ], 422);
        }

        $reviewable = $reviewableType::find($request->integer('reviewable_id'));

        if (! $reviewable) {
            return response()->json([
                'status' => false,
                'message' => 'The item you are trying to review could not be found.',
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
                'message' => $validator->errors()->first() ?: 'Please check the submitted review details.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $reviewableType = $this->normalizeReviewableType($request->string('reviewable_type')->value());

        if (! $reviewableType || ! class_exists($reviewableType)) {
            return response()->json([
                'status' => false,
                'message' => 'The selected item type cannot be reviewed.',
            ], 422);
        }

        $reviewable = $reviewableType::find($request->integer('reviewable_id'));

        if (! $reviewable) {
            return response()->json([
                'status' => false,
                'message' => 'The item you are trying to review could not be found.',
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
                'message' => $this->humanReadableStoreErrorMessage($exception),
            ], $this->storeErrorStatusCode($exception));
        }
    }

    protected function humanReadableStoreErrorMessage(\Throwable $exception): string
    {
        $message = strtolower(trim($exception->getMessage()));

        return match (true) {
            str_contains($message, 'already reviewed') => 'You have already reviewed this item.',
            default => 'We could not submit your review right now. Please try again in a moment.',
        };
    }

    protected function storeErrorStatusCode(\Throwable $exception): int
    {
        $message = strtolower(trim($exception->getMessage()));

        if (str_contains($message, 'already reviewed')) {
            return 422;
        }

        Log::error('Review submission failed.', [
            'exception' => $exception,
        ]);

        return 500;
    }

    protected function normalizeReviewableType(string $reviewableType): ?string
    {
        $normalizedType = strtolower(trim($reviewableType));

        return $this->reviewableTypeMap[$normalizedType] ?? $reviewableType;
    }
}
