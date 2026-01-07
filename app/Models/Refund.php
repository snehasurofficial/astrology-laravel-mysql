<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Refund extends Model
{
    use HasFactory;

    protected $fillable = [
        'refund_number',
        'user_id',
        'refundable_type',
        'refundable_id',
        'refund_amount',
        'original_amount',
        'refund_method',
        'status',
        'reason',
        'user_notes',
        'admin_notes',
        'processed_by',
        'requested_at',
        'processed_at',
        'completed_at',
        'transaction_reference',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'original_amount' => 'decimal:2',
        'requested_at' => 'datetime',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    // Refund method constants
    const METHOD_WALLET = 'wallet';
    const METHOD_ORIGINAL_PAYMENT = 'original_payment';
    const METHOD_BANK_TRANSFER = 'bank_transfer';

    /**
     * Get the user who requested the refund
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin who processed the refund
     */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Get the refundable entity (Order, Booking, etc.)
     */
    public function refundable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope to get pending refunds
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope to get approved refunds
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope to get completed refunds
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope to get rejected refunds
     */
    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    /**
     * Scope to get recent refunds
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('requested_at', '>=', now()->subDays($days));
    }

    /**
     * Check if refund is pending
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if refund is approved
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Check if refund is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if refund is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_APPROVED => 'info',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_REJECTED => 'danger',
            self::STATUS_CANCELLED => 'secondary',
            default => 'primary',
        };
    }

    /**
     * Get refund method label
     */
    public function getMethodLabelAttribute(): string
    {
        return match ($this->refund_method) {
            self::METHOD_WALLET => 'Wallet',
            self::METHOD_ORIGINAL_PAYMENT => 'Original Payment Method',
            self::METHOD_BANK_TRANSFER => 'Bank Transfer',
            default => 'Unknown',
        };
    }

    /**
     * Get processing time in days
     */
    public function getProcessingDaysAttribute(): ?int
    {
        if ($this->processed_at) {
            return $this->requested_at->diffInDays($this->processed_at);
        }
        
        if ($this->isPending()) {
            return $this->requested_at->diffInDays(now());
        }

        return null;
    }

    /**
     * Generate unique refund number
     */
    public static function generateRefundNumber(): string
    {
        do {
            $number = 'RFD' . date('Ymd') . rand(1000, 9999);
        } while (self::where('refund_number', $number)->exists());

        return $number;
    }
}
