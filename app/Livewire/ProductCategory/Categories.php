<?php

namespace App\Livewire\ProductCategory;

use Livewire\Component;
use App\Models\Category;
use App\Traits\WithSweetAlert;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class Categories extends Component
{
    use WithPagination, WithSweetAlert;
    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;
    public $filterNew = false;
    public $filterStatus = 'all';

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFilterNew() { $this->resetPage(); }
    public function updatingFilterStatus() { $this->resetPage(); }
    public function updatingPerPage() { $this->resetPage(); }

    protected $listeners = ['templateSaved' => '$refresh', 'delete' => 'delete'];
    protected $queryString = ['search'];


    public function delete($id)
    {
        if (!auth()->user()->can('Delete Category')) {
            $this->toast('Unauthorized', 'You do not have permission to delete category.', 'error');
            return;
        }
        Category::findOrFail($id)->delete();
        $this->toast('Deleted!', 'Category deleted successfully.', 'success');

    }

    public function toggleStatus($id, $value, $type)
    {
        $data = Category::find($id);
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
        $query = Category::query();

        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%');
        }
        if ($this->filterStatus !== 'all') {
            $query->where('is_visible', $this->filterStatus === 'Y' ? 1 : 0);
        }

        if ($this->filterNew) {
            $query->where('created_at', '>=', now()->subDays(30));
        }

        // Use created_at as primary sort for stable ordering, updated_at as secondary
        $categories = $query->orderBy('created_at', 'desc')->orderBy('updated_at', 'desc')->paginate($this->perPage);

        return view('livewire.product-category.index', compact('categories'));
    }
}
