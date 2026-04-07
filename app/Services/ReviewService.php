<?php

namespace App\Services;

use App\Models\Review;
use App\Models\ReviewHelpfulness;
use Illuminate\Support\Facades\DB;

class ReviewService
{
    /**
     * Create a new review
     */
    public function createReview(
        int $userId,
        string $reviewableType,
        int $reviewableId,
        int $rating,
        ?string $title = null,
        ?string $comment = null,
        bool $isVerifiedPurchase = false
    ): Review {
        // Check if user already reviewed this item
        $existing = Review::where('user_id', $userId)
            ->where('reviewable_type', $reviewableType)
            ->where('reviewable_id', $reviewableId)
            ->first();

        if ($existing) {
            throw new \Exception('You have already reviewed this item');
        }

        $review = Review::create([
            'user_id' => $userId,
            'reviewable_type' => $reviewableType,
            'reviewable_id' => $reviewableId,
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
            'is_verified_purchase' => $isVerifiedPurchase,
            'status' => 'pending', // Requires moderation
        ]);

        // Send notification to admins
        app(NotificationService::class)->sendToAdmins(
            title: 'New Review Submitted',
            message: "A new {$rating}-star review has been submitted for moderation",
            type: 'review',
            relatedId: $review->id,
            relatedType: 'App\Models\Review'
        );

        return $review;
    }

    /**
     * Update an existing review
     */
    public function updateReview(
        int $reviewId,
        int $rating,
        ?string $title = null,
        ?string $comment = null
    ): Review {
        $review = Review::findOrFail($reviewId);

        $review->update([
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
            'status' => 'pending', // Reset to pending after edit
        ]);

        return $review->fresh();
    }

    /**
     * Delete a review
     */
    public function deleteReview(int $reviewId, int $userId): bool
    {
        $review = Review::where('id', $reviewId)
            ->where('user_id', $userId)
            ->firstOrFail();

        return $review->delete();
    }

    /**
     * Moderate review (approve/reject)
     */
    public function moderateReview(
        int $reviewId,
        string $status,
        ?string $adminResponse = null
    ): Review {
        if (!in_array($status, ['approved', 'rejected'])) {
            throw new \Exception('Invalid status');
        }

        $review = Review::findOrFail($reviewId);

        $review->update([
            'status' => $status,
            'admin_response' => $adminResponse,
            'admin_response_at' => $adminResponse ? now() : null,
        ]);

        // Notify user
        app(NotificationService::class)->send(
            userId: $review->user_id,
            title: $status === 'approved' ? 'Review Approved' : 'Review Rejected',
            message: $status === 'approved'
                ? 'Your review has been approved and is now visible to others'
                : 'Your review was not approved' . ($adminResponse ? ": {$adminResponse}" : ''),
            type: 'review',
            relatedId: $review->id,
            relatedType: 'App\Models\Review'
        );

        return $review->fresh();
    }

    /**
     * Mark review as helpful/not helpful
     */
    public function markHelpfulness(
        int $reviewId,
        int $userId,
        bool $isHelpful
    ): void {
        DB::beginTransaction();

        try {
            $review = Review::findOrFail($reviewId);

            // Check if user already voted
            $existing = ReviewHelpfulness::where('review_id', $reviewId)
                ->where('user_id', $userId)
                ->first();

            if ($existing) {
                // Update existing vote
                $oldVote = $existing->is_helpful;
                $existing->update(['is_helpful' => $isHelpful]);

                // Update counts
                if ($oldVote !== $isHelpful) {
                    if ($isHelpful) {
                        $review->decrement('not_helpful_count');
                        $review->increment('helpful_count');
                    } else {
                        $review->decrement('helpful_count');
                        $review->increment('not_helpful_count');
                    }
                }
            } else {
                // Create new vote
                ReviewHelpfulness::create([
                    'review_id' => $reviewId,
                    'user_id' => $userId,
                    'is_helpful' => $isHelpful,
                ]);

                // Update counts
                if ($isHelpful) {
                    $review->increment('helpful_count');
                } else {
                    $review->increment('not_helpful_count');
                }
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get reviews for a reviewable item
     */
    public function getReviews(
        string $reviewableType,
        int $reviewableId,
        string $sortBy = 'recent',
        ?int $rating = null,
        bool $verifiedOnly = false,
        int $perPage = 10
    ) {
        $query = Review::where('reviewable_type', $reviewableType)
            ->where('reviewable_id', $reviewableId)
            ->where('status', 'approved')
            ->with('user');

        if ($rating) {
            $query->where('rating', $rating);
        }

        if ($verifiedOnly) {
            $query->where('is_verified_purchase', true);
        }

        $query = match($sortBy) {
            'helpful' => $query->orderByDesc('helpful_count'),
            'rating_high' => $query->orderByDesc('rating')->orderByDesc('created_at'),
            'rating_low' => $query->orderBy('rating')->orderByDesc('created_at'),
            default => $query->orderByDesc('created_at'),
        };

        return $query->paginate($perPage);
    }

    /**
     * Check if user can review (has purchased/booked)
     */
    public function canUserReview(
        int $userId,
        string $reviewableType,
        int $reviewableId
    ): array {
        // Check if already reviewed
        $hasReviewed = Review::where('user_id', $userId)
            ->where('reviewable_type', $reviewableType)
            ->where('reviewable_id', $reviewableId)
            ->exists();

        if ($hasReviewed) {
            return ['can_review' => false, 'reason' => 'already_reviewed'];
        }

        // Check if user has purchased/booked/enrolled
        $hasInteracted = match($reviewableType) {
            'App\Models\Product' => $this->hasUserPurchasedProduct($userId, $reviewableId),
            'App\Models\Course' => $this->hasUserEnrolledInCourse($userId, $reviewableId),
            'App\Models\Astrologer' => $this->hasUserBookedAstrologer($userId, $reviewableId),
            default => false,
        };

        return [
            'can_review' => $hasInteracted,
            'reason' => $hasInteracted ? null : 'no_purchase',
            'is_verified' => $hasInteracted,
        ];
    }

    private function hasUserPurchasedProduct(int $userId, int $productId): bool
    {
        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.user_id', $userId)
            ->where('order_items.product_id', $productId)
            ->where(function ($query) {
                $query->whereIn('orders.payment_status', ['completed', 'paid', 'success','pending'])
                    ->orWhereIn('orders.order_status', ['delivered', 'completed', 'paid', 'success','pending','confirmed','processing','shipped','delivered','cancelled','refunded','return']);
            })
            ->exists();
    }

    private function hasUserEnrolledInCourse(int $userId, int $courseId): bool
    {
        return DB::table('enrollments')
            ->where('user_id', $userId)
            ->where('course_id', $courseId)
            ->whereIn('status', ['active', 'completed'])
            ->exists();
    }

    private function hasUserBookedAstrologer(int $userId, int $astrologerId): bool
    {
        return DB::table('bookings')
            ->where('user_id', $userId)
            ->where('astrologer_id', $astrologerId)
            ->whereIn('status', ['completed', 'confirmed'])
            ->exists();
    }
}
