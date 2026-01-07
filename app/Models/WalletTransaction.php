<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class WalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'transaction_type',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'reference_type',
        'reference_id',
        'payment_method',
        'payment_reference',
        'status',
        'description',
        'admin_notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    // Transaction types
    const TRANSACTION_CREDIT = 'credit';
    const TRANSACTION_DEBIT = 'debit';

    // Transaction categories
    const TYPE_RECHARGE = 'recharge';
    const TYPE_BOOKING_PAYMENT = 'booking_payment';
    const TYPE_ORDER_PAYMENT = 'order_payment';
    const TYPE_COURSE_PAYMENT = 'course_payment';
    const TYPE_REFUND = 'refund';
    const TYPE_BONUS = 'bonus';
    const TYPE_ADMIN_ADJUSTMENT = 'admin_adjustment';

    // Transaction status
    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get the user that owns the transaction
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the reference model (Order, Booking, etc.)
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope to get only credit transactions
     */
    public function scopeCredits($query)
    {
        return $query->where('transaction_type', self::TRANSACTION_CREDIT);
    }

    /**
     * Scope to get only debit transactions
     */
    public function scopeDebits($query)
    {
        return $query->where('transaction_type', self::TRANSACTION_DEBIT);
    }

    /**
     * Scope to get transactions by type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to get transactions by status
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get completed transactions
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Check if transaction is credit
     */
    public function isCredit(): bool
    {
        return $this->transaction_type === self::TRANSACTION_CREDIT;
    }

    /**
     * Check if transaction is debit
     */
    public function isDebit(): bool
    {
        return $this->transaction_type === self::TRANSACTION_DEBIT;
    }

    /**
     * Get formatted amount with sign
     */
    public function getFormattedAmountAttribute(): string
    {
        $sign = $this->isCredit() ? '+' : '-';
        return $sign . '₹' . number_format($this->amount, 2);
    }

    /**
     * Get transaction icon based on type
     */
    public function getIconAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_RECHARGE => 'credit-card',
            self::TYPE_BOOKING_PAYMENT => 'calendar',
            self::TYPE_ORDER_PAYMENT => 'shopping-bag',
            self::TYPE_COURSE_PAYMENT => 'book-open',
            self::TYPE_REFUND => 'rotate-ccw',
            self::TYPE_BONUS => 'gift',
            self::TYPE_ADMIN_ADJUSTMENT => 'settings',
            default => 'dollar-sign',
        };
    }

    /**
     * Get transaction color based on type
     */
    public function getColorAttribute(): string
    {
        if ($this->isCredit()) {
            return 'success';
        }
        
        return match ($this->type) {
            self::TYPE_BOOKING_PAYMENT, self::TYPE_ORDER_PAYMENT, self::TYPE_COURSE_PAYMENT => 'warning',
            self::TYPE_REFUND => 'info',
            default => 'danger',
        };
    }
}
