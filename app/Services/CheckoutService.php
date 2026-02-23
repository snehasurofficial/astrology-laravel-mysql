<?php

namespace App\Services;

use App\Services\CouponService;
use App\Services\InventoryService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class CheckoutService
{
    protected $couponService;
    protected $inventoryService;

    public function __construct(CouponService $couponService, InventoryService $inventoryService)
    {
        $this->couponService = $couponService;
        $this->inventoryService = $inventoryService;
    }

    /**
     * Calculate checkout details (subtotal, discount, tax, shipping, total)
     * @param array $data
     * @return array
     */
    public function getCheckoutDetails(array $data): array
    {
        $cartItems = $data['cart_items'] ?? [];
        $couponCode = $data['coupon_code'] ?? null;
        $subtotal = 0;
        $discount = 0;
        $tax = 0;
        $shipping = 0;
        $total = 0;
        $cartBreakdown = [];

        foreach ($cartItems as $item) {
            $product = $this->inventoryService->getProduct($item['product_id']);
            $lineTotal = $product->price * $item['quantity'];
            $subtotal += $lineTotal;
            $cartBreakdown[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'quantity' => $item['quantity'],
                'unit_price' => $product->price,
                'line_total' => $lineTotal,
            ];
        }

        if ($couponCode) {
            $discount = $this->couponService->calculateDiscount($couponCode, $cartItems, $subtotal);
        }

        $tax = $this->calculateTax($subtotal - $discount);
        $shipping = $this->calculateShipping($cartItems, $subtotal - $discount);
        $total = max(0, $subtotal - $discount + $tax + $shipping);

        return [
            'cart' => $cartBreakdown,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $total,
        ];
    }

    protected function calculateTax($amount)
    {
        // Example: 18% GST
        return round($amount * 0.18, 2);
    }

    protected function calculateShipping($cartItems, $amount)
    {
        // Example: Free shipping over 1000 INR
        return $amount >= 1000 ? 0 : 50;
    }
}
