<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponPlan extends Model
{
    use HasFactory;

    protected $table = 'coupon_plan';

    protected $fillable = [
        'coupon_id',
        'plan_id',
    ];

    /**
     * Get the coupon associated with this record.
     */
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Get the plan associated with this record.
     */
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
