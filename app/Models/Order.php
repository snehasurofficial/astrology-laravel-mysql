<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'order_status',
        'payment_status',
        'total_amount',
        'address_book_id',
        'coupone_code',
        'coupone_discount',
        'price_subtotal',
        'price_gst',
        'price_shipping',
        'discounted_price',
        'payment_method',
        'transaction_id',
        'payment_date',
        'order_notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'user_id', 'user_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItems::class);
    }

    public function addressBook()
    {
        return $this->belongsTo(AddressBook::class);
    }

    public function status_history()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function supportTickets()
    {
        return $this->morphMany(SupportTicket::class, 'model');
    }
}
