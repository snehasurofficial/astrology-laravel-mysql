<?php

namespace App\Livewire\Search;

use App\Services\SearchService;
use App\Models\ProductCategory;
use App\Models\ProductBrand;
use Livewire\Component;
use Livewire\WithPagination;

class AdvancedProductSearch extends Component
{
    use WithPagination;

    public $search = '';
    public $category_id = '';
    public $brand_id = '';
    public $min_price = '';
    public $max_price = '';
    public $in_stock = false;
    public $sort_by = 'created_at';
    public $sort_order = 'desc';

    protected $queryString = [
        'search',
        'category_id',
        'brand_id',
        'min_price',
        'max_price',
        'in_stock',
        'sort_by',
        'sort_order'
    ];

    protected SearchService $searchService;

    public function boot(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function updated($property)
    {
        if ($property !== 'page') {
            $this->resetPage();
        }
    }

    public function resetFilters()
    {
        $this->reset([
            'search',
            'category_id',
            'brand_id',
            'min_price',
            'max_price',
            'in_stock',
            'sort_by',
            'sort_order'
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $filters = [
            'search' => $this->search,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'min_price' => $this->min_price,
            'max_price' => $this->max_price,
            'in_stock' => $this->in_stock,
            'sort_by' => $this->sort_by,
            'sort_order' => $this->sort_order,
            'per_page' => 12
        ];

        $products = $this->searchService->advancedProductSearch($filters);
        $categories = ProductCategory::all();
        $brands = ProductBrand::all();

        return view('livewire.search.advanced-product-search', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands
        ]);
    }
}
