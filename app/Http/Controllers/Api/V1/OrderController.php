<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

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
        $orderQuery = Order::where('user_id', $request->user()->id)
            ->with([
                'items.product',
                'user',
                'addressBook.shippingState',
                'addressBook.shippingCity'
            ]);

        // Support lookup by id or order_number
        if (is_numeric($id)) {
            $order = $orderQuery->findOrFail($id);
        } else {
            $order = $orderQuery->where('order_number', $id)->firstOrFail();
        }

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
        $order = Order::with(['status_history','items','items.product','supportTickets'])->where('user_id', $request->user()->id)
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

                    $variations = $item->productVariationOption()
                    ->map(function ($v) {
                        if($v->variation_type == 'image'){
                            $v->value = $v->getMedia('variation_options_image')->first()?->getUrl();
                        }
                        return $v;
                    });

                    // If variation exists, add the variation name and price
                    $item->variation_name = $variations->pluck('variation_name')->join(', ');
                    $item->variation_price = $variations->sum('price');
                    $item->variations = $variations;
                    return $item;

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

        // Get status dates from status_history relation if available, else fallback to order timestamps
        $statusDates = [
            'pending' => $order->created_at,
            'processing' => null,
            'shipped' => null,
            'delivered' => null,
        ];
        if ($order->relationLoaded('status_history') && $order->status_history) {
            foreach ($order->status_history as $history) {
                $status = strtolower($history->status);
                if (array_key_exists($status, $statusDates)) {
                    $statusDates[$status] = $history->created_at;
                }
            }
        }

        return response()->json([
            'status' => true,
            'data' => [
                'order' => $order,
                'status_history' => [
                    [
                        'status' => 'pending',
                        'active' => in_array($order->order_status, ['pending', 'processing', 'shipped', 'delivered']),
                        'completed' => in_array($order->order_status, ['processing', 'shipped', 'delivered']),
                        'date' => $statusDates['pending'],
                    ],
                    [
                        'status' => 'processing',
                        'active' => in_array($order->order_status, ['processing', 'shipped', 'delivered']),
                        'completed' => in_array($order->order_status, ['shipped', 'delivered']),
                        'date' => $statusDates['processing'],
                    ],
                    [
                        'status' => 'shipped',
                        'active' => in_array($order->order_status, ['shipped', 'delivered']),
                        'completed' => $order->order_status === 'delivered',
                        'date' => $statusDates['shipped'],
                    ],
                    [
                        'status' => 'delivered',
                        'active' => $order->order_status === 'delivered',
                        'completed' => $order->order_status === 'delivered',
                        'date' => $statusDates['delivered'],
                    ],
                ]
            ]
        ]);
    }

    public function return_refund_submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'request_type' => 'required|in:return,refund',
            'reason'       => 'required|string|max:255',
            'description'  => 'nullable|string|max:1000',

            'products'     => 'required|array',
            'products.*.selected' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['status'  => false,'message' => 'Validation error','errors'  => $validator->errors(),], 422);
        }

        $selectedProducts = collect($request->products)->filter(fn ($p) => isset($p['selected']) && $p['selected']);
        if ($selectedProducts->isEmpty()) {
            return response()->json(['status' => false,'message' => 'Please select at least one product',], 422);
        }

        $productData = [];
        foreach ($selectedProducts as $itemId => $data) {
            $productData[$itemId] = [
                'quantity' => $data['quantity'] ?? 1
            ];
        }
        $order = Order::where('order_number', $request->orderNumber)->first();

        /** -------------------------
         * Create Ticket
         * -------------------------- */
        $ticket = SupportTicket::create([
            'user_id'    => auth()->id(),
            'model_type' => Order::class,
            'model_id'   => $order->id,
            'category'   => $request->request_type,
            'subject'    => ucfirst($request->request_type).' Request',
            'reason'     => $request->reason,
            'description'=> $request->description,
            'custom_properties' => [
                Product::class => $productData
            ],
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $ticket->addMedia($image)
                    ->usingFileName(time().'_'.$image->getClientOriginalName())
                    ->toMediaCollection('support_ticket_image');
            }
        }
        return response()->json(['status'  => true,'message' => ucfirst($request->request_type).' request submitted successfully','ticket_id' => $ticket->id,], 201);
    }
}
