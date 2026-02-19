<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        // Percentage coupon applicable to entire cart
        $globalCoupon = Coupon::updateOrCreate(
            ['coupon_code' => 'WELCOME10'],
            [
                'coupon_name' => 'Welcome 10% Off',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'maximum_discount_amount' => 500,
                'minimum_order_value' => 1000,
                'total_usage_limit' => 1000,
                'per_user_limit' => 3,
                'start_date' => now()->subDay(),
                'expiry_date' => now()->addMonth(),
                'is_active' => true,
                'note' => 'Generic welcome coupon for new users.',
                'created_by' => 1,
            ]
        );

        // Fixed discount coupon for specific category
        $category = Category::first();
        if ($category) {
            $categoryCoupon = Coupon::updateOrCreate(
                ['coupon_code' => 'CAT500'],
                [
                    'coupon_name' => 'Category Flat 500 Off',
                    'discount_type' => 'fixed',
                    'discount_value' => 500,
                    'minimum_order_value' => 2000,
                    'total_usage_limit' => 500,
                    'per_user_limit' => 2,
                    'start_date' => now()->subDay(),
                    'expiry_date' => now()->addMonths(2),
                    'is_active' => true,
                    'note' => 'Flat discount for a specific category.',
                    'created_by' => 1,
                ]
            );

            $categoryCoupon->categories()->sync([$category->id]);
        }

        // Product specific coupon
        $product = Product::first();
        if ($product) {
            $productCoupon = Coupon::updateOrCreate(
                ['coupon_code' => 'PROD15'],
                [
                    'coupon_name' => 'Product 15% Off',
                    'discount_type' => 'percentage',
                    'discount_value' => 15,
                    'maximum_discount_amount' => null,
                    'minimum_order_value' => null,
                    'total_usage_limit' => null,
                    'per_user_limit' => 5,
                    'start_date' => now()->subDay(),
                    'expiry_date' => now()->addMonths(6),
                    'is_active' => true,
                    'note' => 'Percentage discount on a single product.',
                    'created_by' => 1,
                ]
            );

            $productCoupon->products()->sync([$product->id]);
        }
    }
}
