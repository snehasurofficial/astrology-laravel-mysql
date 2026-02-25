<?php

namespace App\Livewire\ProductPriceMasterManagement;

use App\Models\ProductPriceMaster;
use App\Models\Category;
use App\Models\ProductGrade;
use Livewire\Component;
use Livewire\WithPagination;
use App\Traits\WithSweetAlert;

class Index extends Component
{
    use WithPagination, WithSweetAlert;

    public $category_id;
    public $product_grade_id;
    public $ratti_price;
    public $carat_price;
    public $editId = null;
    public $categories = [];
    public $grades = [];
    public $search = '';
    public $perPage = 10;
    private $lastUpdated = null;

    protected $rules = [
        'category_id' => 'required|exists:categories,id',
        'product_grade_id' => 'required|exists:product_grades,id',
        'ratti_price' => 'nullable|numeric|min:0',
        'carat_price' => 'nullable|numeric|min:0',
    ];
    public function updatedRattiPrice($value)
    {
        if ($this->lastUpdated !== 'ratti_price') {
            $this->lastUpdated = 'ratti_price';
            $this->carat_price = $value > 0 ? round($value * 0.2, 2) : null; // 1 ratti = 0.2 carat
            $this->lastUpdated = null;
        }
    }

    public function updatedCaratPrice($value)
    {
        if ($this->lastUpdated !== 'carat_price') {
            $this->lastUpdated = 'carat_price';
            $this->ratti_price = $value > 0 ? round($value / 0.2, 2) : null; // 1 carat = 5 ratti
            $this->lastUpdated = null;
        }
    }

    public function mount()
    {
        // Show all categories, indented by level, as array of ['id','name','indent']
        $this->categories = $this->getIndentedCategoriesArray();
        $this->grades = ProductGrade::pluck('name', 'id');
    }

    private function getIndentedCategoriesArray($parentId = null, $prefix = '')
    {
        $result = [];
        // Only show Gemstone and its subcategories
        static $gemstoneRootId = null;
        if ($gemstoneRootId === null) {
            $gemstoneRootId = Category::where('name', 'Gemstone')->value('id');
        }
        if ($parentId === null) {
            // Only start from Gemstone root
            if ($gemstoneRootId) {
                $categories = Category::where('id', $gemstoneRootId)->get();
            } else {
                $categories = collect();
            }
        } else {
            $categories = Category::where('parent_id', $parentId)->orderBy('name')->get();
        }
        foreach ($categories as $category) {
            $result[] = [
                'id' => $category->id,
                'name' => $category->name,
                'indent' => $prefix,
            ];
            $result = array_merge($result, $this->getIndentedCategoriesArray($category->id, $prefix . '&nbsp;&nbsp;'));
        }
        return $result;
    }

    public function render()
    {
        $query = ProductPriceMaster::with(['category', 'productGrade'])
            ->when($this->search, function ($q) {
                $q->whereHas('category', function ($q2) {
                    $q2->where('name', 'like', "%{$this->search}%");
                })->orWhereHas('productGrade', function ($q2) {
                    $q2->where('name', 'like', "%{$this->search}%");
                });
            });

        return view('livewire.product-price-master.index', [
            'priceMasters' => $query->paginate($this->perPage),
        ]);
    }

    public function save()
    {
        $this->validate();
        // Only one price is required
        if (!$this->ratti_price && !$this->carat_price) {
            $this->addError('ratti_price', 'Enter either Ratti or Carat price.');
            $this->addError('carat_price', 'Enter either Ratti or Carat price.');
            return;
        }
        // Always store ratti_price in DB
        $rattiPrice = $this->ratti_price ?: ($this->carat_price ? round($this->carat_price / 0.2, 2) : null);
        try {
            if ($this->editId) {
                $ppm = ProductPriceMaster::findOrFail($this->editId);
                $ppm->update([
                    'category_id' => $this->category_id,
                    'product_grade_id' => $this->product_grade_id,
                    'ratti_price' => $rattiPrice,
                ]);
                $this->toast('Updated successfully!');
            } else {
                ProductPriceMaster::create([
                    'category_id' => $this->category_id,
                    'product_grade_id' => $this->product_grade_id,
                    'ratti_price' => $rattiPrice,
                ]);
                $this->toast('Created successfully!');
            }
            $this->resetForm();
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000 && str_contains($e->getMessage(), 'product_price_masters_category_id_product_grade_id_unique')) {
                $this->toast('Duplicate Entry', 'A price for this category and grade already exists.', 'error');
            } else {
                throw $e;
            }
        }
    }

    public function edit($id)
    {
        $ppm = ProductPriceMaster::findOrFail($id);
        $this->editId = $id;
        $this->category_id = $ppm->category_id;
        $this->product_grade_id = $ppm->product_grade_id;
        $this->ratti_price = $ppm->ratti_price;
        $this->carat_price = $ppm->ratti_price > 0 ? round($ppm->ratti_price * 0.2, 2) : null;
    }

    public function confirmDelete($id)
    {
        $this->js("Swal.fire({title: 'Delete?', text: 'Are you sure?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Yes, delete it!'}).then((result) => { if (result.isConfirmed) { Livewire.dispatch('deleteConfirmed', { id: $id }); } })");
    }

    #[\Livewire\Attributes\On('deleteConfirmed')]
    public function deleteConfirmed($id)
    {
        ProductPriceMaster::findOrFail($id)->delete();
        $this->toast('Deleted successfully!');
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->category_id = null;
        $this->product_grade_id = null;
        $this->ratti_price = null;
        $this->carat_price = null;
        $this->resetValidation();
    }
}
