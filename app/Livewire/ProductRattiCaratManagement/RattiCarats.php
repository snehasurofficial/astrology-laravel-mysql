<?php

namespace App\Livewire\ProductRattiCaratManagement;

use Livewire\Component;
use App\Models\RattiCarat;
use App\Traits\WithSweetAlert;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class RattiCarats extends Component
{
    use WithPagination, WithSweetAlert;

    public $search = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $perPage = 15;

    protected $listeners = ['templateSaved' => '$refresh', 'delete' => 'delete'];
    protected $queryString = ['search'];

    public function updatingSearch() { $this->resetPage(); }

    public function delete($id)
    {
        RattiCarat::findOrFail($id)->delete();
        $this->toast('Deleted!', 'Category deleted successfully.', 'success');

    }

    public function toggleStatus($id, $value, $type)
    {
        $data = RattiCarat::find($id);
        if (! $data) return;
        
        switch ($type) {
            case 'is_visible':
                $data->is_visible = $value;
                break;
            case 'is_popular':
                $data->is_popular = $value;
                break;
            case 'is_special':
                $data->is_special = $value;
                break;
            case 'is_home':
                $data->is_home = $value;
                break;
            case 'is_menu':
                $data->is_menu = $value;
                break;
        }
        $data->save();

        $this->toast('Success', 'Status updated', 'success');
    }

    public function render()
    {
        $query = RattiCarat::with(['category_name', 'created_by_name', 'updated_by_name']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('ratti', 'like', '%' . $this->search . '%')
                ->orWhere('carat', 'like', '%' . $this->search . '%');
            });
        }

        $data = $query->orderBy('id', 'desc')
            ->paginate($this->perPage);

        return view('livewire.product-ratti-carat.index', compact('data'));
    }
}
