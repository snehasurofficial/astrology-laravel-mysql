<?php

namespace App\Livewire\Search;

use App\Services\SearchService;
use Livewire\Component;
use Livewire\WithPagination;

class GlobalSearch extends Component
{
    use WithPagination;

    public $query = '';
    public $selectedTypes = ['products', 'courses', 'astrologers'];
    public $showResults = false;
    public $results = [];
    public $suggestions = [];

    protected $queryString = ['query'];

    protected SearchService $searchService;

    public function boot(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function mount()
    {
        if ($this->query) {
            $this->search();
        }
    }

    public function updatedQuery()
    {
        if (strlen($this->query) >= 2) {
            $this->getSuggestions();
        } else {
            $this->suggestions = [];
            $this->showResults = false;
        }
    }

    public function getSuggestions()
    {
        $this->suggestions = $this->searchService->getSuggestions($this->query);
    }

    public function search()
    {
        if (strlen($this->query) < 2) {
            session()->flash('error', 'Please enter at least 2 characters');
            return;
        }

        $this->results = $this->searchService->globalSearch(
            $this->query,
            $this->selectedTypes
        );

        $this->showResults = true;
        $this->suggestions = [];
    }

    public function clearSearch()
    {
        $this->query = '';
        $this->results = [];
        $this->showResults = false;
        $this->suggestions = [];
    }

    public function render()
    {
        return view('livewire.search.global-search');
    }
}
