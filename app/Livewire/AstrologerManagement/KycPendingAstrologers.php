<?php

namespace App\Livewire\AstrologerManagement;

use App\Models\Astrologer;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class KycPendingAstrologers extends Component
{
    use WithPagination, WithSweetAlert;

    public $search = '';
    public $filterStatus = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $deleteId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function confirmDelete($astrologerId): void
    {
        $this->deleteId = $astrologerId;

        $this->js("
            Swal.fire({
                title: 'Are you sure?',
                text: 'This astrologer and all related data will be permanently deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('deleteConfirmed');
                }
            });
        ");
    }

    #[On('deleteConfirmed')]
    public function deleteConfirmed(): void
    {
        if (! $this->deleteId) {
            return;
        }

        try {
            $astrologer = Astrologer::findOrFail($this->deleteId);
            $astrologer->delete();

            $this->toast('Deleted!', 'Astrologer deleted successfully.', 'success');
            $this->resetPage();
        } catch (\Throwable $exception) {
            Log::error('Failed to delete pending astrologer', [
                'astrologer_id' => $this->deleteId,
                'message' => $exception->getMessage(),
            ]);

            $this->toast('Error', 'Failed to delete astrologer.', 'error');
        } finally {
            $this->deleteId = null;
        }
    }

    public function render()
    {
        $query = Astrologer::with(['languages', 'skills'])
            ->where('kyc_status', 'pending');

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

        return view('livewire.astrologer-management.kyc-pending-astrologers', [
            'astrologers' => $query->paginate(15),
        ]);
    }
}
