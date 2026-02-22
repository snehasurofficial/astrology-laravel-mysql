<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use RuntimeException;

class CouponValidationService
{
    /**
     * Validate a coupon against the current cart and user and calculate discount.
     */
    public function validateAndCalculate(
        string $code,
        $cartItems,
        ?Authenticatable $user = null
    ): array {
        \Log::info('CouponValidationService: validateAndCalculate', [
            'code' => $code,
            'cartItems' => $cartItems,
            'user' => $user,
        ]);
        $coupon = Coupon::where('coupon_code', strtoupper(trim($code)))->first();

        \Log::info('CouponValidationService: coupon lookup', [
            'coupon' => $coupon,
        ]);

        if (! $coupon) {
            \Log::warning('CouponValidationService: Coupon not found', ['code' => $code]);
            return [
                'valid' => false,
                'reason' => 'Coupon not found.',
                'discount_amount' => 0.0,
                'coupon' => null,
            ];
        }

        if (! $coupon->isCurrentlyActive()) {
            \Log::warning('CouponValidationService: Coupon not active', ['coupon' => $coupon]);
            return [
                'valid' => false,
                'reason' => 'Coupon is not active.',
                'discount_amount' => 0.0,
                'coupon' => $coupon,
            ];
        }

        $items = $cartItems instanceof Collection ? $cartItems : collect($cartItems);

        \Log::info('CouponValidationService: cart items', [
            'items' => $items,
        ]);

        if ($items->isEmpty()) {
            \Log::warning('CouponValidationService: Cart is empty');
            return [
                'valid' => false,
                'reason' => 'Your cart is empty.',
                'discount_amount' => 0.0,
                'coupon' => $coupon,
            ];
        }

        // Subtotal is derived from the stored cart line amount to keep
        // calculations consistent with cart and API responses.
        $subtotal = (float) $items->sum(function ($item) {
            return (float) ($item->amount ?? 0.0);
        });

        \Log::info('CouponValidationService: subtotal', [
            'subtotal' => $subtotal,
            'minimum_order_value' => $coupon->minimum_order_value,
            'maximum_order_value' => $coupon->maximum_order_value,
        ]);

        if ($coupon->minimum_order_value !== null && $subtotal < (float) $coupon->minimum_order_value) {
            \Log::warning('CouponValidationService: Subtotal below minimum', [
                'subtotal' => $subtotal,
                'minimum_order_value' => $coupon->minimum_order_value,
            ]);
            return [
                'valid' => false,
                'reason' => 'Order value is below minimum required for this coupon.',
                'discount_amount' => 0.0,
                'coupon' => $coupon,
            ];
        }

        if ($coupon->maximum_order_value !== null && $subtotal > (float) $coupon->maximum_order_value) {
            \Log::warning('CouponValidationService: Subtotal above maximum', [
                'subtotal' => $subtotal,
                'maximum_order_value' => $coupon->maximum_order_value,
            ]);
            return [
                'valid' => false,
                'reason' => 'Order value exceeds maximum allowed for this coupon.',
                'discount_amount' => 0.0,
                'coupon' => $coupon,
            ];
        }

        // Usage limits
        if ($coupon->total_usage_limit !== null && $coupon->usage_count >= $coupon->total_usage_limit) {
            \Log::warning('CouponValidationService: Total usage limit reached', [
                'usage_count' => $coupon->usage_count,
                'total_usage_limit' => $coupon->total_usage_limit,
            ]);
            return [
                'valid' => false,
                'reason' => 'Coupon usage limit reached.',
                'discount_amount' => 0.0,
                'coupon' => $coupon,
            ];
        }

        if ($user && $coupon->per_user_limit !== null) {
            \Log::info('CouponValidationService: Checking per user limit', [
                'user_id' => $user->getAuthIdentifier(),
                'per_user_limit' => $coupon->per_user_limit,
            ]);
            $userUsageCount = $coupon->usages()->where('user_id', $user->getAuthIdentifier())->count();
            \Log::info('CouponValidationService: User usage count', [
                'userUsageCount' => $userUsageCount,
            ]);
            if ($userUsageCount >= $coupon->per_user_limit) {
                \Log::warning('CouponValidationService: Per user limit reached', [
                    'userUsageCount' => $userUsageCount,
                    'per_user_limit' => $coupon->per_user_limit,
                ]);
                return [
                    'valid' => false,
                    'reason' => 'You have already used this coupon the maximum number of times.',
                    'discount_amount' => 0.0,
                    'coupon' => $coupon,
                ];
            }
        }

        // Product / category applicability
        if (! $this->isApplicableToCart($coupon, $items)) {
            \Log::warning('CouponValidationService: Coupon not applicable to cart', [
                'coupon_id' => $coupon->id,
                'cart_items' => $items,
            ]);
            return [
                'valid' => false,
                'reason' => 'Coupon is not applicable to the items in your cart.',
                'discount_amount' => 0.0,
                'coupon' => $coupon,
            ];
        }

        $discountAmount = $coupon->calculateDiscountAmount($subtotal);

        \Log::info('CouponValidationService: Discount calculation', [
            'discountAmount' => $discountAmount,
        ]);

        return [
            'valid' => true,
            'reason' => null,
            'discount_amount' => $discountAmount,
            'coupon' => $coupon,
            'cart_subtotal' => $subtotal,
            'new_total' => max(0, $subtotal - $discountAmount),
        ];
    }

    /**
     * Check if coupon applies to at least one cart item via product or category.
     */
    protected function isApplicableToCart(Coupon $coupon, $cartItems): bool
    {
        $items = $cartItems instanceof Collection ? $cartItems : collect($cartItems);

        $cartProductIds = $items
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->values();

        if ($cartProductIds->isEmpty()) {
            return false;
        }

        // If no specific products or categories are attached, treat as global coupon
        if (! $coupon->products()->exists() && ! $coupon->categories()->exists()) {
            return true;
        }

        // Check product-specific applicability
        $applicableProductIds = $coupon->products()->pluck('products.id');
        if ($applicableProductIds->intersect($cartProductIds)->isNotEmpty()) {
            return true;
        }

        // Check category-based applicability
        $cartCategories = Product::whereIn('id', $cartProductIds)
            ->with('categories:id')
            ->get()
            ->flatMap(fn (Product $product) => $product->categories->pluck('id'))
            ->unique();

        $applicableCategoryIds = $coupon->categories()->pluck('categories.id');

        return $applicableCategoryIds->intersect($cartCategories)->isNotEmpty();
    }

    /**
     * Safely record coupon usage after a successful order placement.
     */
    public function recordUsage(Coupon $coupon, ?Authenticatable $user = null, ?string $context = null): void
    {
        DB::transaction(function () use ($coupon, $user, $context) {
            $coupon->lockForUpdate();

            if ($coupon->total_usage_limit !== null && $coupon->usage_count >= $coupon->total_usage_limit) {
                throw new RuntimeException('Coupon usage limit reached while recording usage.');
            }

            $coupon->increment('usage_count');

            $coupon->usages()->create([
                'user_id' => $user?->getAuthIdentifier(),
                'usage_context' => $context,
            ]);
        });
    }
}
