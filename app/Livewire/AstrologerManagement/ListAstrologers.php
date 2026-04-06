<?php

namespace App\Livewire\AstrologerManagement;

use App\Models\Astrologer;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ListAstrologers extends Component
{
    use WithPagination, WithSweetAlert;

    public $search = '';
    public $filterKyc = '';
    public $filterStatus = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public $showCreateModal = false;
    public $name = '';
    public $experience = '';
    public $languages = '';
    public $rate = '';
    public $kyc_status = 'pending';
    public $online_status = 'offline';
    public $deleteId = null;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'experience' => 'nullable|numeric|min:0',
            'languages' => 'nullable|string|max:255',
            'rate' => 'nullable|numeric|min:0',
            'kyc_status' => 'required|in:approved,pending,rejected',
            'online_status' => 'required|in:online,offline',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetCreateForm();
        $this->showCreateModal = true;
    }

    public function saveAstrologer(): void
    {
        $data = $this->validate();

        Astrologer::create([
            'name' => $data['name'],
            'experience' => $data['experience'] ?: 0,
            'languages' => $data['languages'] ?: null,
            'rate' => $data['rate'] ?: 0,
            'kyc_status' => $data['kyc_status'],
            'online_status' => $data['online_status'],
            'user_id' => null,
        ]);

        $this->toast('Created', 'Astrologer added successfully.', 'success');
        $this->showCreateModal = false;
        $this->resetCreateForm();
        $this->resetPage();
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
    }

    protected function resetCreateForm(): void
    {
        $this->reset(['name', 'experience', 'languages', 'rate', 'kyc_status', 'online_status']);
        $this->kyc_status = 'pending';
        $this->online_status = 'offline';
    }

    public function confirmDelete($astrologerId): void
    {
          $astrologer = Astrologer::findOrFail($astrologerId);
            $astrologer->delete();

            $this->toast('Deleted!', 'Astrologer deleted successfully.', 'success');
        // dd($astrologerId);
        // $this->deleteId = $astrologerId;

        // $this->js("
        //     Swal.fire({
        //         title: 'Are you sure?',
        //         text: 'This astrologer and all related data will be permanently deleted!',
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#d33',
        //         cancelButtonColor: '#3085d6',
        //         confirmButtonText: 'Yes, delete it!',
        //         cancelButtonText: 'Cancel'
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             \$wire.call('deleteConfirmed');
        //         }
        //     });
        // ");
    }

    // No #[On] attribute needed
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
        } catch (\Throwable $e) {
            Log::error('Failed to delete astrologer from list', [
                'astrologer_id' => $this->deleteId,
                'message' => $e->getMessage(),
            ]);

            $this->toast('Error', 'Failed to delete astrologer.', 'error');
        } finally {
            $this->deleteId = null;
        }
    }
    public function render()
    {
        $query = Astrologer::with(['languages', 'skills']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhereHas('languages', function($langQuery) {
                      $langQuery->where('name', 'like', "%{$this->search}%");
                  })
                  ->orWhereHas('skills', function($skillQuery) {
                      $skillQuery->where('name', 'like', "%{$this->search}%");
                  });
            });
        }

        if ($this->filterKyc !== '') {
            $query->where('kyc_status', $this->filterKyc);
        }

        if ($this->filterStatus !== '') {
            $query->where('online_status', $this->filterStatus);
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        return view('livewire.astrologer-management.list-astrologers', [
            'astrologers' => $query->paginate(15),
        ]);
    }
}
