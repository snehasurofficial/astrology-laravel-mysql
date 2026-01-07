<?php

namespace App\Traits;

use App\Models\Review;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasReviews
{
    /**
     * Get all reviews for this model
     */
    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    /**
     * Get approved reviews only
     */
    public function approvedReviews(): MorphMany
    {
        return $this->reviews()->where('status', 'approved');
    }

    /**
     * Get average rating
     */
    public function getAverageRatingAttribute(): float
    {
        return round($this->approvedReviews()->avg('rating') ?? 0, 1);
    }

    /**
     * Get total review count
     */
    public function getReviewCountAttribute(): int
    {
        return $this->approvedReviews()->count();
    }

    /**
     * Get rating breakdown (1-5 stars with counts)
     */
    public function getRatingBreakdownAttribute(): array
    {
        $breakdown = [];
        $total = $this->review_count;

        for ($i = 5; $i >= 1; $i--) {
            $count = $this->approvedReviews()->where('rating', $i)->count();
            $breakdown[$i] = [
                'count' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 1) : 0,
            ];
        }

        return $breakdown;
    }

    /**
     * Check if user has reviewed this item
     */
    public function hasReviewFromUser(int $userId): bool
    {
        return $this->reviews()->where('user_id', $userId)->exists();
    }

    /**
     * Get user's review for this item
     */
    public function getUserReview(int $userId): ?Review
    {
        return $this->reviews()->where('user_id', $userId)->first();
    }
}
