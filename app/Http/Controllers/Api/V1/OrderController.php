<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Get user's orders
     */
    public function index(Request $request)
    {
        $userId =Auth::id();
        $orders = Order::where('user_id', $userId)
            ->with(['items.product'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json([
            'status' => true,
            'data' => $orders
        ]);
    }

    /**
     * Get order details
     */
    public function show(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->with(['items.product', 'user'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    /**
     * Create a new order
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:cod,online,wallet',
        ]);

        $totalAmount = 0;
        $orderItems = [];

        foreach ($request->items as $item) {
            $product = Product::findOrFail($item['product_id']);

            if ($product->stock_quantity < $item['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient stock for {$product->name}"
                ], 422);
            }

            $subtotal = $product->price * $item['quantity'];
            $totalAmount += $subtotal;

            $orderItems[] = [
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
                'subtotal' => $subtotal,
            ];
        }

        $order = Order::create([
            'user_id' => $request->user()->id,
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'total_amount' => $totalAmount,
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'paid',
            'order_status' => 'pending',
            'shipping_address' => $request->shipping_address,
        ]);

        foreach ($orderItems as $item) {
            $order->items()->create($item);

            // Decrease stock
            Product::where('id', $item['product_id'])
                ->decrement('stock_quantity', $item['quantity']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully',
            'data' => $order->load('items.product')
        ], 201);
    }

    /**
     * Track order
     */
    public function track(Request $request, $orderNumber)
    {
        $order = Order::with(['status_history','items','items.product','items.productVariationOption'])->where('user_id', $request->user()->id)
            ->where('order_number', $orderNumber)
            ->with(['items.product'])
            ->firstOrFail();

            $order->items->transform(function ($item) {
                // Product image
                $item->product->image_url =
                    $item->product
                        ->getMedia('product_image')
                        ->firstWhere('custom_properties.is_main', true)
                        ?->getUrl()
                    ?? null;

                // Product variation
                if ($item->product_variation_options_id && $item->productVariationOption) {
                    $item->variation_name  = $item->productVariationOption->variation_name;
                    $item->variation_price = $item->productVariationOption->price;
                } else {
                    $item->variation_name  = '';
                    $item->variation_price = 0;
                }

                return $item;
            });

        return response()->json([
            'status' => true,
            'data' => [
                'order' => $order,
                'status_history' => [
                    [
                        'status' => 'pending',
                        'active' => in_array($order->order_status, ['pending', 'processing', 'shipped', 'delivered']),
                        'completed' => in_array($order->order_status, ['processing', 'shipped', 'delivered']),
                    ],
                    [
                        'status' => 'processing',
                        'active' => in_array($order->order_status, ['processing', 'shipped', 'delivered']),
                        'completed' => in_array($order->order_status, ['shipped', 'delivered']),
                    ],
                    [
                        'status' => 'shipped',
                        'active' => in_array($order->order_status, ['shipped', 'delivered']),
                        'completed' => $order->order_status === 'delivered',
                    ],
                    [
                        'status' => 'delivered',
                        'active' => $order->order_status === 'delivered',
                        'completed' => $order->order_status === 'delivered',
                    ],
                ]
            ]
        ]);
    }
}
