<?php

namespace App\Livewire\Reviews;

use App\Models\Review;
use App\Services\ReviewService;
use Livewire\Component;
use Livewire\WithPagination;

class ManageReviews extends Component
{
    use WithPagination;

    public $statusFilter = 'pending';
    public $search = '';
    public $selectedReview = null;
    public $adminResponse = '';
    public $showModal = false;

    protected $queryString = ['statusFilter', 'search'];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function selectReview($reviewId)
    {
        $this->selectedReview = Review::with(['user', 'reviewable'])->find($reviewId);
        $this->adminResponse = $this->selectedReview->admin_response ?? '';
        $this->showModal = true;
    }

    public function approve()
    {
        if (!$this->selectedReview) return;

        try {
            app(ReviewService::class)->moderateReview(
                reviewId: $this->selectedReview->id,
                status: 'approved',
                adminResponse: $this->adminResponse
            );

            session()->flash('success', 'Review approved successfully');
            $this->closeModal();
            
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to approve review: ' . $e->getMessage());
        }
    }

    public function reject()
    {
        if (!$this->selectedReview) return;

        $this->validate([
            'adminResponse' => 'required|string|min:10|max:500',
        ]);

        try {
            app(ReviewService::class)->moderateReview(
                reviewId: $this->selectedReview->id,
                status: 'rejected',
                adminResponse: $this->adminResponse
            );

            session()->flash('success', 'Review rejected');
            $this->closeModal();
            
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to reject review: ' . $e->getMessage());
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedReview = null;
        $this->adminResponse = '';
    }

    public function render()
    {
        $reviews = Review::with(['user', 'reviewable'])
            ->when($this->statusFilter !== 'all', fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->search, function($q) {
                $q->where(function($query) {
                    $query->where('title', 'like', "%{$this->search}%")
                          ->orWhere('comment', 'like', "%{$this->search}%")
                          ->orWhereHas('user', function($q) {
                              $q->where('first_name', 'like', "%{$this->search}%")
                                ->orWhere('last_name', 'like', "%{$this->search}%");
                          });
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15);

        $stats = [
            'pending' => Review::where('status', 'pending')->count(),
            'approved' => Review::where('status', 'approved')->count(),
            'rejected' => Review::where('status', 'rejected')->count(),
        ];

        return view('livewire.reviews.manage-reviews', [
            'reviews' => $reviews,
            'stats' => $stats,
        ]);
    }
}
