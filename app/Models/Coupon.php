<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'coupon_name',
        'coupon_code',
        'discount', // legacy
        'valid_from', // legacy
        'valid_to', // legacy
        'usage_limit', // legacy
        'note',
        'status', // legacy
        'minimum_order_value',
        'maximum_order_value',
        'discount_type',
        'discount_value',
        'maximum_discount_amount',
        'total_usage_limit',
        'per_user_limit',
        'usage_count',
        'start_date',
        'expiry_date',
        'is_active',
        'created_by',
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'coupon_products');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'coupon_categories');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isCurrentlyActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();

        if ($this->start_date && $now->lt($this->start_date)) {
            return false;
        }

        if ($this->expiry_date && $now->gt($this->expiry_date)) {
            return false;
        }

        return true;
    }

    public function calculateDiscountAmount(float $cartSubtotal): float
    {
        if ($cartSubtotal <= 0 || $this->discount_value <= 0) {
            return 0.0;
        }

        $discount = 0.0;

        if ($this->discount_type === 'percentage') {
            $discount = ($cartSubtotal * ($this->discount_value / 100));

            if ($this->maximum_discount_amount !== null) {
                $discount = min($discount, (float) $this->maximum_discount_amount);
            }
        } else {
            $discount = (float) $this->discount_value;
        }

        return (float) min($discount, $cartSubtotal);
    }

}
