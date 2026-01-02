<?php

namespace App\Livewire\ProductBrand;

use Livewire\Component;
use App\Models\Brand;
use App\Traits\WithSweetAlert;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class Brands extends Component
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
        Brand::findOrFail($id)->delete();
        $this->toast('Deleted!', 'Category deleted successfully.', 'success');

    }

    public function toggleStatus($id, $value, $type)
    {
        $data = Brand::find($id);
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
        $query = Brand::query();

        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%');
        }

        $brands = $query->orderBy('updated_at','desc')->paginate($this->perPage);

        return view('livewire.product-brand.index', compact('brands'));
    }
}
