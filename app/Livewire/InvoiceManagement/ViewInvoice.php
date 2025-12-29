<?php

namespace App\Livewire\InvoiceManagement;

use App\Models\Invoice;
use Livewire\Component;

class ViewInvoice extends Component
{
    public $invoice;

    public function mount($id)
    {
        $this->invoice = Invoice::with('items', 'paymentTerm')->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.invoice-management.view-invoice');
    }
}
