<?php

namespace App\Livewire\InvoiceManagement;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Livewire\Component;

class CreateInvoice extends Component
{
    public $invoice_date;
    public $due_date;
    public $payment_term_id;

    public $recipient_name;
    public $recipient_email;
    public $recipient_address;

    public $discount_percent = 0;
    public $tax_percent = 0;

    public $total_amount = 0;
    public $total_discount = 0;
    public $total_tax = 0;
    public $net_payable = 0;

    public $customer_note;
    public $internal_note;

    public $items = [];

    // ----------------------------------------------------
    // MOUNT
    // ----------------------------------------------------
    public function mount()
    {
        $this->items = [
            ['description' => '', 'quantity' => 1, 'unit_price' => 0, 'total_price' => 0]
        ];

        $this->calculateTotals();
    }

    // ----------------------------------------------------
    // VALIDATION RULES
    // ----------------------------------------------------
    protected function rules()
    {
        return [
            'invoice_date' => 'required|date',
            'due_date' => 'required|date',
            'payment_term_id' => 'nullable',
            'recipient_name' => 'required|string',
            'recipient_email' => 'required|email',
            'recipient_address' => 'required|string',

            // Item validation
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    // ----------------------------------------------------
    // ITEM FUNCTIONS
    // ----------------------------------------------------
    public function addItem()
    {
        $this->items[] = ['description' => '', 'quantity' => 1, 'unit_price' => 0, 'total_price' => 0];
        $this->calculateTotals();
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items); // reset keys
        $this->calculateTotals();
    }

    // ----------------------------------------------------
    // LIVEWIRE UPDATE HOOKS (Livewire v3 correct versions)
    // ----------------------------------------------------
    public function updatedItems()
    {
        $this->calculateTotals();
    }

    public function updatedDiscountPercent()
    {
        $this->calculateTotals();
    }

    public function updatedTaxPercent()
    {
        $this->calculateTotals();
    }

    // ----------------------------------------------------
    // CALCULATIONS
    // ----------------------------------------------------
    public function calculateTotals()
    {
        $total = 0;

        foreach ($this->items as $i => $item) {
            $qty = floatval($item['quantity'] ?? 0);
            $price = floatval($item['unit_price'] ?? 0);

            $lineTotal = round($qty * $price, 2);
            $this->items[$i]['total_price'] = $lineTotal;

            $total += $lineTotal;
        }

        $this->total_amount = round($total, 2);

        $this->total_discount = round($this->total_amount * ($this->discount_percent / 100), 2);

        $taxable = $this->total_amount - $this->total_discount;

        $this->total_tax = round($taxable * ($this->tax_percent / 100), 2);

        $this->net_payable = round($this->total_amount - $this->total_discount + $this->total_tax, 2);
    }

    // ----------------------------------------------------
    // SAVE INVOICE
    // ----------------------------------------------------
    public function save()
    {
        $this->validate();
        $this->calculateTotals();

        $invoice = Invoice::create([
            'invoice_no' => "INV" . time(),
            'invoice_date' => $this->invoice_date,
            'due_date' => $this->due_date,
            'payment_term_id' => $this->payment_term_id,
            'recipient_name' => $this->recipient_name,
            'recipient_email' => $this->recipient_email,
            'recipient_address' => $this->recipient_address,

            'total_amount' => $this->total_amount,
            'discount_percent' => $this->discount_percent,
            'total_discount' => $this->total_discount,
            'tax_percent' => $this->tax_percent,
            'total_tax' => $this->total_tax,
            'net_payable' => $this->net_payable,

            'customer_note' => $this->customer_note,
            'internal_note' => $this->internal_note,
        ]);

        foreach ($this->items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['total_price'],
            ]);
        }

        session()->flash('success', 'Invoice Created Successfully!');
        return redirect('/invoices');
    }

    public function render()
    {
        return view('livewire.invoice-management.create-invoice');
    }
}
