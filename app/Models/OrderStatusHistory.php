<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
     protected $fillable = [
        // Core
        'order_id',
        'old_status',
        'new_status',
        'changed_by',
        'changed_role',
        'remark',

        // Shipment
        'courier_name',
        'tracking_number',
        'shipped_at',

        // Refund
        'refund_amount',
        'refund_method',
        'refund_status',

        // Cancel
        'cancel_reason',
    ];

    /* -------------------------
     |  Relationships
     |-------------------------*/

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
