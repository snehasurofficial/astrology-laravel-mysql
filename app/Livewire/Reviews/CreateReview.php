<?php

namespace App\Livewire\Reviews;

use App\Services\ReviewService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateReview extends Component
{
    public $reviewableType;
    public $reviewableId;
    public $rating = 5;
    public $title = '';
    public $comment = '';
    public $showForm = false;
    public $canReview = false;
    public $reason = '';
    public $isVerified = false;

    protected $rules = [
        'rating' => 'required|integer|min:1|max:5',
        'title' => 'nullable|string|max:255',
        'comment' => 'required|string|min:20|max:1000',
    ];

    protected array $reviewableTypeMap = [
        'product' => 'App\\Models\\Product',
        'course' => 'App\\Models\\Course',
        'astrologer' => 'App\\Models\\Astrologer',
    ];

    public function mount($reviewableType, $reviewableId)
    {
        $this->reviewableType = $this->normalizeReviewableType($reviewableType);
        $this->reviewableId = $reviewableId;

        if (Auth::check()) {
            $this->checkCanReview();
        }
    }

    protected function normalizeReviewableType(string $reviewableType): string
    {
        $normalizedType = strtolower(trim($reviewableType));

        return $this->reviewableTypeMap[$normalizedType] ?? $reviewableType;
    }

    public function checkCanReview()
    {
        $result = app(ReviewService::class)->canUserReview(
            Auth::id(),
            $this->reviewableType,
            $this->reviewableId
        );

        $this->canReview = $result['can_review'];
        $this->reason = $result['reason'] ?? '';
        $this->isVerified = $result['is_verified'] ?? false;
    }

    public function toggleForm()
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login to write a review');
            return;
        }

        $this->showForm = !$this->showForm;
    }

    public function submit()
    {
        $this->validate();

        try {
            app(ReviewService::class)->createReview(
                userId: Auth::id(),
                reviewableType: $this->reviewableType,
                reviewableId: $this->reviewableId,
                rating: $this->rating,
                title: $this->title,
                comment: $this->comment,
                isVerifiedPurchase: $this->isVerified
            );

            session()->flash('success', 'Your review has been submitted and is pending approval');

            $this->reset(['rating', 'title', 'comment', 'showForm']);
            $this->rating = 5;
            $this->canReview = false;

            $this->dispatch('review-submitted');

        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.reviews.create-review');
    }
}
