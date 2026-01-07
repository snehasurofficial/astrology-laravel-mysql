<?php

namespace App\Livewire\Reviews;

use App\Services\ReviewService;
use Livewire\Component;
use Livewire\WithPagination;

class ReviewList extends Component
{
    use WithPagination;

    public $reviewableType;
    public $reviewableId;
    public $sortBy = 'recent';
    public $filterRating = null;
    public $verifiedOnly = false;

    protected $queryString = ['sortBy', 'filterRating', 'verifiedOnly'];

    public function mount($reviewableType, $reviewableId)
    {
        $this->reviewableType = $reviewableType;
        $this->reviewableId = $reviewableId;
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    public function updatedFilterRating()
    {
        $this->resetPage();
    }

    public function updatedVerifiedOnly()
    {
        $this->resetPage();
    }

    public function markHelpful($reviewId)
    {
        if (!auth()->check()) {
            session()->flash('error', 'Please login to mark reviews as helpful');
            return;
        }

        try {
            app(ReviewService::class)->markHelpfulness($reviewId, auth()->id(), true);
            $this->dispatch('review-updated');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to mark as helpful');
        }
    }

    public function markNotHelpful($reviewId)
    {
        if (!auth()->check()) {
            session()->flash('error', 'Please login to vote on reviews');
            return;
        }

        try {
            app(ReviewService::class)->markHelpfulness($reviewId, auth()->id(), false);
            $this->dispatch('review-updated');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to mark as not helpful');
        }
    }

    public function render()
    {
        $reviews = app(ReviewService::class)->getReviews(
            reviewableType: $this->reviewableType,
            reviewableId: $this->reviewableId,
            sortBy: $this->sortBy,
            rating: $this->filterRating,
            verifiedOnly: $this->verifiedOnly
        );

        return view('livewire.reviews.review-list', [
            'reviews' => $reviews,
        ]);
    }
}
