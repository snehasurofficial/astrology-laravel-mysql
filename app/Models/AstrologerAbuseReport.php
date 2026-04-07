<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AstrologerAbuseReport extends Model
{
    use HasFactory;

    public const STATUS_OPTIONS = [
        'submitted',
        'under_review',
        'resolved',
        'dismissed',
    ];

    protected $fillable = [
        'appointment_id',
        'astrologer_id',
        'customer_id',
        'appointment_status',
        'astrologer_name',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_user_code',
        'reason',
        'details',
        'status',
        'admin_notes',
        'resolved_by',
        'resolved_at',
        'reported_at',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public static function statusOptions(): array
    {
        return self::STATUS_OPTIONS;
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'appointment_id');
    }

    public function astrologer(): BelongsTo
    {
        return $this->belongsTo(Astrologer::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
