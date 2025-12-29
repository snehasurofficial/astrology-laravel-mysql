<?php

namespace App\Livewire\InvoiceManagement;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Livewire\Component;

class EditInvoice extends Component
{
    public $invoice;

    // Fields
    public $invoice_date;
    public $due_date;
    public $payment_term_id;

    public $recipient_name;
    public $recipient_email;
    public $recipient_address;

    public $discount_percent;
    public $tax_percent;

    public $total_amount = 0;
    public $total_discount = 0;
    public $total_tax = 0;
    public $net_payable = 0;

    public $customer_note;
    public $internal_note;

    public $items = [];

    public function mount($id)
    {
        $this->invoice = Invoice::with('items')->findOrFail($id);

        // Fill fields with existing invoice data
        $this->invoice_date = $this->invoice->invoice_date;
        $this->due_date = $this->invoice->due_date;
        $this->payment_term_id = $this->invoice->payment_term_id;

        $this->recipient_name = $this->invoice->recipient_name;
        $this->recipient_email = $this->invoice->recipient_email;
        $this->recipient_address = $this->invoice->recipient_address;

        $this->discount_percent = $this->invoice->discount_percent;
        $this->tax_percent = $this->invoice->tax_percent;

        $this->customer_note = $this->invoice->customer_note;
        $this->internal_note = $this->invoice->internal_note;

        // Load items
        $this->items = $this->invoice->items->map(function ($item) {
            return [
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total_price' => $item->total_price,
            ];
        })->toArray();

        $this->calculateTotals();
    }

    protected function rules()
    {
        return [
            'invoice_date' => 'required',
            'due_date' => 'required',
            'recipient_name' => 'required',
            'recipient_email' => 'required|email',
            'recipient_address' => 'required',

            'items.*.description' => 'required',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    // Add & Remove Items
    public function addItem()
    {
        $this->items[] = ['description' => '', 'quantity' => 1, 'unit_price' => 0, 'total_price' => 0];
        $this->calculateTotals();
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
        $this->calculateTotals();
    }

    // Auto calculate totals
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

    public function calculateTotals()
    {
        $total = 0;

        foreach ($this->items as $i => $item) {
            $qty = floatval($item['quantity']);
            $price = floatval($item['unit_price']);

            $line = round($qty * $price, 2);

            $this->items[$i]['total_price'] = $line;
            $total += $line;
        }

        $this->total_amount = round($total, 2);

        $this->total_discount = round($this->total_amount * ($this->discount_percent / 100), 2);

        $taxable = $this->total_amount - $this->total_discount;
        $this->total_tax = round($taxable * ($this->tax_percent / 100), 2);

        $this->net_payable = round($this->total_amount - $this->total_discount + $this->total_tax, 2);
    }

    // Save Invoice
    public function save()
    {
        $this->validate();
        $this->calculateTotals();

        // Update invoice
        $this->invoice->update([
            'invoice_date' => $this->invoice_date,
            'due_date' => $this->due_date,
            'payment_term_id' => $this->payment_term_id,

            'recipient_name' => $this->recipient_name,
            'recipient_email' => $this->recipient_email,
            'recipient_address' => $this->recipient_address,

            'discount_percent' => $this->discount_percent,
            'total_discount' => $this->total_discount,
            'tax_percent' => $this->tax_percent,
            'total_tax' => $this->total_tax,
            'total_amount' => $this->total_amount,
            'net_payable' => $this->net_payable,

            'customer_note' => $this->customer_note,
            'internal_note' => $this->internal_note,
        ]);

        // Remove old items
        InvoiceItem::where('invoice_id', $this->invoice->id)->delete();

        // Add updated items
        foreach ($this->items as $item) {
            InvoiceItem::create([
                'invoice_id' => $this->invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['total_price'],
            ]);
        }

        session()->flash('success', 'Invoice Updated Successfully!');
        return redirect('/invoice/list');
    }

    public function render()
    {
        return view('livewire.invoice-management.edit-invoice');
    }
}
