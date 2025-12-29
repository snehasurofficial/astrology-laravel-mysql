<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_name',
        'plan_hour',
        'plan_amount',
        'plan_discount',
        'plan_sale_price',
        'plan_validity',
        'extra_hour_charges',
        'plan_description',
        'status',
        'paypal_plan_id',
        'paypal_plan_id_sandbox',
    ];


    public function coupons()
    {
        return $this->belongsToMany(Coupon::class, 'coupon_plan');
    }

}
