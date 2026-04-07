<?php

namespace App\Livewire\AstrologerAbuseReports;

use App\Models\AstrologerAbuseReport;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'reported_at';
    public $sortDirection = 'desc';
    public $filterStatus = 'all';
    public $filterReason = 'all';

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'reported_at'],
        'sortDirection' => ['except' => 'desc'],
        'filterStatus' => ['except' => 'all'],
        'filterReason' => ['except' => 'all'],
        'perPage' => ['except' => 10],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterReason()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    protected function query()
    {
        $query = AstrologerAbuseReport::query()->with(['appointment', 'astrologer.user', 'customer']);

        if ($this->search) {
            $query->where(function ($subQuery) {
                $search = "%{$this->search}%";

                $subQuery->where('id', 'like', $search)
                    ->orWhere('appointment_id', 'like', $search)
                    ->orWhere('astrologer_name', 'like', $search)
                    ->orWhere('customer_name', 'like', $search)
                    ->orWhere('customer_email', 'like', $search)
                    ->orWhere('customer_phone', 'like', $search)
                    ->orWhere('customer_user_code', 'like', $search)
                    ->orWhere('reason', 'like', $search)
                    ->orWhere('details', 'like', $search)
                    ->orWhere('status', 'like', $search);
            });
        }

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterReason !== 'all') {
            $query->where('reason', $this->filterReason);
        }

        $allowedSorts = ['id', 'appointment_id', 'reason', 'status', 'reported_at', 'updated_at'];

        if (! in_array($this->sortField, $allowedSorts, true)) {
            $this->sortField = 'reported_at';
        }

        return $query->orderBy($this->sortField, $this->sortDirection);
    }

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

    public function render()
    {
        return view('livewire.astrologer-abuse-reports.index', [
            'reports' => $this->query()->paginate($this->perPage),
            'statusOptions' => AstrologerAbuseReport::statusOptions(),
            'reasonOptions' => AstrologerAbuseReport::query()
                ->select('reason')
                ->distinct()
                ->orderBy('reason')
                ->pluck('reason'),
        ]);
    }
}
