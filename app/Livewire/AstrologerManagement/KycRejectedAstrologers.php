<?php

namespace App\Livewire\AstrologerManagement;

use App\Models\Astrologer;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithPagination;

class KycRejectedAstrologers extends Component
{
    use WithPagination, WithSweetAlert;

    public $search = '';
    public $filterStatus = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function deleteConfirmed(int $id): void
    {
        if ($id <= 0) {
            return;
        }

        try {
            $astrologer = Astrologer::findOrFail($id);
            $astrologer->delete();

            $this->toast('Deleted!', 'Astrologer deleted successfully.', 'success');
            $this->resetPage();
        } catch (\Throwable $exception) {
            Log::error('Failed to delete rejected astrologer', [
                'astrologer_id' => $id,
                'message' => $exception->getMessage(),
            ]);

            $this->toast('Error', 'Failed to delete astrologer.', 'error');
        }
    }

    public function render()
    {
        $query = Astrologer::with(['languages', 'skills'])
            ->where('kyc_status', 'rejected');

        if ($this->search) {
            $query->where(function ($builder) {
                $builder->where('name', 'like', "%{$this->search}%")
                    ->orWhereHas('languages', function ($languageQuery) {
                        $languageQuery->where('name', 'like', "%{$this->search}%");
                    })
                    ->orWhereHas('skills', function ($skillQuery) {
                        $skillQuery->where('name', 'like', "%{$this->search}%");
                    });
            });
        }

        if ($this->filterStatus !== '') {
            $query->where('online_status', $this->filterStatus);
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        return view('livewire.astrologer-management.kyc-rejected-astrologers', [
            'astrologers' => $query->paginate(15),
        ]);
    }
}
