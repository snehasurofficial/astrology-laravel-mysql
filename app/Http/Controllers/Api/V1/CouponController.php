<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * List coupons for frontend consumption.
     */
    public function index(Request $request)
    {
        $now = now();

        $couponsQuery = Coupon::query()
            ->with(['products:id,name', 'categories:id,name'])
            ->active()
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>=', $now);
            })
            ->where(function ($query) {
                $query->whereNull('total_usage_limit')
                    ->orWhereColumn('usage_count', '<', 'total_usage_limit');
            })
            ->when($request->filled('product_id'), function ($query) use ($request) {
                $productIds = (array) $request->product_id;

                $query->whereHas('products', function ($q) use ($productIds) {
                    $q->whereIn('products.id', $productIds);
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $categoryIds = (array) $request->category_id;

                $query->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                });
            })
            ->when($request->filled('order_total'), function ($query) use ($request) {
                $total = (float) $request->order_total;

                $query
                    ->where(function ($q) use ($total) {
                        $q->whereNull('minimum_order_value')
                          ->orWhere('minimum_order_value', '<=', $total);
                    })
                    ->where(function ($q) use ($total) {
                        $q->whereNull('maximum_order_value')
                          ->orWhere('maximum_order_value', '>=', $total);
                    });
            })
            ->orderByDesc('id');

        $coupons = $couponsQuery
            ->get()
            ->map(function (Coupon $coupon) {
                return [
                    'id' => $coupon->id,
                    'name' => $coupon->coupon_name,
                    'code' => $coupon->coupon_code,
                    'discount_type' => $coupon->discount_type,
                    'discount_value' => $coupon->discount_value,
                    'maximum_discount_amount' => $coupon->maximum_discount_amount,
                    'minimum_order_value' => $coupon->minimum_order_value,
                    'maximum_order_value' => $coupon->maximum_order_value,
                    'total_usage_limit' => $coupon->total_usage_limit,
                    'per_user_limit' => $coupon->per_user_limit,
                    'usage_count' => $coupon->usage_count,
                    'start_date' => $coupon->start_date,
                    'expiry_date' => $coupon->expiry_date,
                    'note' => $coupon->note,
                    'is_active' => (bool) $coupon->is_active,
                    'products' => $coupon->products->map(fn ($p) => [
                        'id' => $p->id,
                        'name' => $p->name,
                    ])->values(),
                    'categories' => $coupon->categories->map(fn ($c) => [
                        'id' => $c->id,
                        'name' => $c->name,
                    ])->values(),
                ];
            });

        return response()->json([
            'status' => true,
            'message' => 'Coupons fetched successfully.',
            'data' => $coupons,
        ]);
    }
}
