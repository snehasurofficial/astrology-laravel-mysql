<?php

namespace App\Livewire\Search;

use App\Services\SearchService;
use App\Models\CourseCategory;
use App\Models\Instructor;
use Livewire\Component;
use Livewire\WithPagination;

class AdvancedCourseSearch extends Component
{
    use WithPagination;

    public $search = '';
    public $category_id = '';
    public $instructor_id = '';
    public $level = '';
    public $min_price = '';
    public $max_price = '';
    public $sort_by = 'created_at';
    public $sort_order = 'desc';

    protected $queryString = [
        'search',
        'category_id',
        'instructor_id',
        'level',
        'min_price',
        'max_price',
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
            'instructor_id',
            'level',
            'min_price',
            'max_price',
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
            'instructor_id' => $this->instructor_id,
            'level' => $this->level,
            'min_price' => $this->min_price,
            'max_price' => $this->max_price,
            'sort_by' => $this->sort_by,
            'sort_order' => $this->sort_order,
            'per_page' => 12
        ];

        $courses = $this->searchService->advancedCourseSearch($filters);
        $categories = CourseCategory::all();
        $instructors = Instructor::all();

        return view('livewire.search.advanced-course-search', [
            'courses' => $courses,
            'categories' => $categories,
            'instructors' => $instructors
        ]);
    }
}
