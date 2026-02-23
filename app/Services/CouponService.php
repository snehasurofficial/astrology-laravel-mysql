<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Exception;

class CouponService
{
    /**
     * Validate and calculate coupon discount
     */
    public function calculateDiscount($couponCode, $cartItems, $subtotal)
    {
        $coupon = Coupon::where('code', $couponCode)->where('active', true)->first();
        if (!$coupon) {
            throw new Exception('Invalid or inactive coupon.');
        }
        if ($coupon->expiry_date && Carbon::now()->gt($coupon->expiry_date)) {
            throw new Exception('Coupon expired.');
        }
        if ($coupon->usage_limit && $coupon->usages >= $coupon->usage_limit) {
            throw new Exception('Coupon usage limit reached.');
        }
        if ($coupon->min_order_amount && $subtotal < $coupon->min_order_amount) {
            throw new Exception('Order does not meet minimum amount for coupon.');
        }
        // TODO: Add product/category restrictions
        $discount = 0;
        if ($coupon->type === 'percentage') {
            $discount = round($subtotal * ($coupon->value / 100), 2);
        } else {
            $discount = min($coupon->value, $subtotal);
        }
        return $discount;
    }

    /**
     * Apply coupon usage
     */
    public function applyCoupon($couponCode, $userId, $orderId)
    {
        $coupon = Coupon::where('code', $couponCode)->first();
        if ($coupon) {
            CouponUsage::create([
                'coupon_id' => $coupon->id,
                'user_id' => $userId,
                'order_id' => $orderId,
            ]);
            $coupon->increment('usages');
        }
    }
}
