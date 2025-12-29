<?php

namespace App\Livewire\InvoiceManagement;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceList extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $from_date = '';
    public $to_date = '';

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingFromDate()
    {
        $this->resetPage();
    }

    public function updatingToDate()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Invoice::query();

        // search
        if ($this->search) {
            $query->where(fn($q) =>
                $q->where('invoice_no', 'like', "%{$this->search}%")
                  ->orWhere('recipient_name', 'like', "%{$this->search}%")
                  ->orWhere('recipient_email', 'like', "%{$this->search}%")
            );
        }

        // status filter
        if ($this->status) {
            $query->where('status', $this->status);
        }

        // date range
        if ($this->from_date) {
            $query->whereDate('invoice_date', '>=', $this->from_date);
        }
        if ($this->to_date) {
            $query->whereDate('invoice_date', '<=', $this->to_date);
        }

        $invoices = $query->latest()->paginate(10);

        return view('livewire.invoice-management.invoice-list', [
            'invoices' => $invoices
        ]);
    }
}
