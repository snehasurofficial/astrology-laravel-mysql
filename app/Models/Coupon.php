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
        'discount',
        'valid_from',
        'valid_to',
        'usage_limit',
        'note',
        'status',
        'created_by',
    ];

    public function plans()
    {
        return $this->belongsToMany(Plan::class, 'coupon_plan');
    }

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

}
