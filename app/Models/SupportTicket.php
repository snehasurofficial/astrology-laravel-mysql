<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SupportTicket extends Model implements HasMedia
{
    use InteractsWithMedia;

    public const CATEGORY_OPTIONS = [
        'return',
        'refund',
        'cancellation',
        'payment_issue',
        'delivery_issue',
        'consultation',
        'account',
        'payments',
        'technical',
        'other',
    ];

    protected $casts = [
        'custom_properties' => 'array',
        'approved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];


    protected $fillable = [
        'user_id',
        'model_type',
        'model_id',
        'custom_properties',
        'category',
        'subject',
        'description',
        'reason',
        'status',
        'assigned_to',
        'approved_at',
        'closed_at',
    ];

    public static function categoryOptions(): array
    {
        return self::CATEGORY_OPTIONS;
    }

    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    public function related(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'model_type', 'model_id');
    }

    /**
    * Order shortcut (only when ticket is for order)
    */
    public function order()
    {
        return $this->belongsTo(Order::class, 'model_id');
    }


    /**
    * Selected order items for return/refund
    */
    public function orderItems()
    {
        $productSelections = $this->custom_properties[Product::class] ?? [];

        return OrderItems::query()
            ->where('order_id', $this->model_id)
            ->whereIn('id', array_keys($productSelections));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function assignedAdmin()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
