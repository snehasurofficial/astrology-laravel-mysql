<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_no',
        'invoice_date',
        'due_date',
        'payment_term_id',
        'recipient_name',
        'recipient_email',
        'recipient_address',
        'total_amount',
        'discount_percent',
        'total_discount',
        'tax_percent',
        'total_tax',
        'net_payable',
        'customer_note',
        'internal_note',
    ];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function paymentTerm()
    {
        return $this->belongsTo(PaymentTerm::class);
    }



}
