<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Services\InventoryService;
use App\Services\CouponService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class OrderService
{
    protected $inventoryService;
    protected $couponService;

    public function __construct(InventoryService $inventoryService, CouponService $couponService)
    {
        $this->inventoryService = $inventoryService;
        $this->couponService = $couponService;
    }

    /**
     * Place an order
     * @param array $data
     * @return Order
     * @throws Throwable
     */
    public function placeOrder(array $data)
    {
        return DB::transaction(function () use ($data) {
            $cartItems = $data['cart_items'];
            $couponCode = $data['coupon_code'] ?? null;
            $userId = $data['user_id'] ?? null;
            $guestUserId = $data['guest_user_id'] ?? null;
            $addressId = $data['address_id'];
            $paymentMethod = $data['payment_method'];
            $orderNotes = $data['order_notes'] ?? null;

            // Validate stock
            foreach ($cartItems as $item) {
                $this->inventoryService->validateStock($item['product_id'], $item['quantity']);
            }

            // Calculate totals
            $subtotal = 0;
            foreach ($cartItems as $item) {
                $product = $this->inventoryService->getProduct($item['product_id']);
                $subtotal += $product->price * $item['quantity'];
            }
            $discount = $couponCode ? $this->couponService->calculateDiscount($couponCode, $cartItems, $subtotal) : 0;
            $tax = round(($subtotal - $discount) * 0.18, 2);
            $shipping = ($subtotal - $discount) >= 1000 ? 0 : 50;
            $total = max(0, $subtotal - $discount + $tax + $shipping);

            // Prevent duplicate order (idempotency)
            $orderHash = md5(json_encode([$userId, $guestUserId, $cartItems, $addressId, $total]));
            $existing = Order::where('order_hash', $orderHash)->first();
            if ($existing) {
                throw new \Exception('Duplicate order detected.');
            }

            // Create order
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $userId,
                'guest_user_id' => $guestUserId,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'shipping_charge' => $shipping,
                'total_amount' => $total,
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'payment_method' => $paymentMethod,
                'address_id' => $addressId,
                'order_notes' => $orderNotes,
                'order_hash' => $orderHash,
            ]);

            // Create order items & reduce stock
            foreach ($cartItems as $item) {
                $product = $this->inventoryService->getProduct($item['product_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'total_price' => $product->price * $item['quantity'],
                ]);
                $this->inventoryService->reduceStock($product->id, $item['quantity']);
            }

            // Create payment record
            Payment::create([
                'order_id' => $order->id,
                'amount' => $total,
                'status' => 'pending',
                'method' => $paymentMethod,
            ]);

            // Apply coupon usage
            if ($couponCode) {
                $this->couponService->applyCoupon($couponCode, $userId, $order->id);
            }

            // Clear cart (implement as needed)
            // ...

            return $order;
        });
    }

    protected function generateOrderNumber()
    {
        return 'ORD-' . strtoupper(Str::random(10));
    }
}
