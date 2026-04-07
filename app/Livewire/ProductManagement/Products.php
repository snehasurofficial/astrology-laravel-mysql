<?php

namespace App\Livewire\ProductManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\DB;

class Products extends Component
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

    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public $selected = [];
    public $selectAll = false;

    // Delete
    public $confirmingDeleteId = null;

    protected $queryString = [
        'search'        => ['except' => ''],
        'sortField'     => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'perPage'       => ['except' => 10],
    ];

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        $this->confirmingDeleteId = null;
        $this->toast('Success', 'Product deleted successfully!', 'success');
        $this->resetSelection();
    }


    /* -------------------------
     |  Query Builder
     |-------------------------*/
    protected function query()
    {
        $q = Product::query()->with('originCountry');

        if ($this->search) {
            $q->where('name', 'like', '%'.$this->search.'%');
        }
        if ($this->filterStatus !== 'all') {
            $q->where('is_visible', $this->filterStatus === 'Y' ? 1 : 0);
        }

        if ($this->filterNew) {
            $q->where('created_at', '>=', now()->subDays(30));
        }

        // 🔃 Sorting (safe fields)
        $allowedSorts = [
            'name',
            'price',
            'stock',
            'created_at',
        ];

        if (!in_array($this->sortField, $allowedSorts)) {
            $this->sortField = 'created_at';
        }

        $q->orderBy($this->sortField, $this->sortDirection);

        return $q;
    }

    /* -------------------------
     |  Sorting
     |-------------------------*/
    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    /* -------------------------
     |  Toggle Status (generic)
     |-------------------------*/
    public function toggleStatus($productId, $value, $column)
    {
        if (!in_array($column, ['is_visible', 'is_featured', 'is_home'])) {
            return;
        }

        $product = Product::find($productId);
        if (!$product) return;

        $product->$column = $value;
        $product->save();

        $this->toast('Success', 'Status updated', 'success');
    }

    /* -------------------------
     |  Select All
     |-------------------------*/
    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selected = $this->query()
                ->pluck('id')
                ->map(fn($id) => (string) $id)
                ->toArray();
        } else {
            $this->selected = [];
        }
    }

    protected function resetSelection()
    {
        $this->selected = [];
        $this->selectAll = false;
    }

    /* -------------------------
     |  Render
     |-------------------------*/
    public function render()
    {
        return view('livewire.product-management.index', [
            'products' => $this->query()->paginate($this->perPage),
        ]);
    }
}
