<?php

namespace App\Livewire\DonationManagement;

use App\Models\Donor;
use App\Traits\WithSweetAlert;
use Livewire\Component;
use Livewire\WithPagination;

class DonorsIndex extends Component
{
    use WithPagination, WithSweetAlert;

    public $search = '';
    public $name = '';
    public $email = '';
    public $phone = '';
    public $country = '';
    public $city = '';
    public $notes = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:donors,email',
            'phone' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:120',
            'city' => 'nullable|string|max:120',
            'notes' => 'nullable|string',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function saveDonor(): void
    {
        $data = $this->validate();

        Donor::create($data);

        $this->reset(['name', 'email', 'phone', 'country', 'city', 'notes']);
        $this->toast('Success', 'Donor created successfully.', 'success');
        $this->resetPage();
    }

    public function deleteDonor(int $donorId): void
    {
        $donor = Donor::find($donorId);

        if (! $donor) {
            return;
        }

        $donor->delete();
        $this->toast('Deleted', 'Donor removed.', 'success');
        $this->resetPage();
    }

    public function render()
    {
        $query = Donor::query();

        if ($this->search !== '') {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('email', 'like', $search)
                    ->orWhere('phone', 'like', $search);
            });
        }

        $donors = $query->orderBy('name')->paginate(10);

        return view('livewire.donation-management.donors-index', [
            'donors' => $donors,
        ]);
    }
}
