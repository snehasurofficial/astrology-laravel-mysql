<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItems;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use App\Models\City;
use App\Models\Coupon;
use App\Models\AddressBook;
use App\Models\CouponUsage;
use App\Models\Product;
use App\Models\ProductVariationOption;
use App\Models\MlmSetting;
use App\Models\Transaction;
use App\Services\PaymentGatewayService;
use Razorpay\Api\Api;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Throwable;
use Illuminate\Support\Facades\Log;


if (!function_exists('safeCollect')) {
    function safeCollect($value) {
        if (is_iterable($value)) return collect($value);
        if (is_object($value)) return collect([$value]);
        return collect();
    }
}

class CheckoutController extends Controller
{
    private function normalizeVariationIds($variationIds): array
    {
        if ($variationIds === null || $variationIds === '') {
            return [];
        }

        if (! is_array($variationIds)) {
            return [$variationIds];
        }

        return array_values(array_filter($variationIds, fn ($value) => $value !== null && $value !== ''));
    }

    private function calculateCheckoutItemUnitPrice($item): float
    {
        $product = $item->product ?? null;
        $quantity = max(1, (int) ($item->quantity ?? 1));
        $lineAmount = (float) ($item->amount ?? 0);

        if ($lineAmount > 0) {
            return round($lineAmount / $quantity, 2);
        }

        if (! $product) {
            return 0.0;
        }

        $variationIds = $this->normalizeVariationIds($item->product_variation_options_id ?? []);

        if (($product->product_type ?? null) === 'attribute' && ! empty($variationIds)) {
            $variationTotal = 0.0;
            foreach ($variationIds as $variationId) {
                $option = ProductVariationOption::find($variationId);
                if ($option) {
                    $variationTotal += (float) $option->price;
                }
            }

            return $variationTotal;
        }

        if (($product->product_type ?? null) === 'gems') {
            $selectedCarat = (float) ($item->carat ?? 0);
            $totalCarat = (float) ($product->carat ?? 0);
            $totalPrice = (float) ($product->total_price ?? $product->price ?? 0);

            if ($selectedCarat > 0 && $totalCarat > 0) {
                return round(($totalPrice / $totalCarat) * $selectedCarat, 2);
            }
        }

        return (float) ($product->total_price ?? $product->price ?? 0);
    }

    private function resolveCheckoutCartItems(Request $request, $userId, $guestUserId = null)
    {
        $payloadItems = $request->input('cart_items', []);

        if (is_array($payloadItems) && ! empty($payloadItems)) {
            return collect($payloadItems)->map(function ($item) {
                $itemData = is_array($item) ? $item : (array) $item;
                $productId = $itemData['product_id'] ?? data_get($itemData, 'product.id');
                $product = $productId ? Product::find($productId) : null;

                return (object) [
                    'product_id' => $productId,
                    'product_variation_options_id' => $this->normalizeVariationIds($itemData['product_variation_options_id'] ?? $itemData['variation_id'] ?? []),
                    'carat' => $itemData['carat'] ?? null,
                    'quantity' => (int) ($itemData['quantity'] ?? 1),
                    'amount' => (float) ($itemData['amount'] ?? 0),
                    'product' => $product,
                ];
            })->filter(fn ($item) => $item->product_id && $item->product);
        }

        return Cart::with('product')
            ->where(function ($query) use ($userId, $guestUserId) {
                $query->where('user_id', $userId);

                if ($guestUserId !== null && $guestUserId !== '' && $guestUserId != $userId) {
                    $query->orWhere('user_id', $guestUserId);
                }
            })
            ->get();
    }

        // Robust user ID resolver for checkout/order flows
    private function resolveUserId(Request $request)
    {
        // Prefer authenticated user via Sanctum/API token
        if (auth('sanctum')->check()) {
            return auth('sanctum')->id();
        }

        // Fallback to the default guard (e.g. web) if present
        if (Auth::check()) {
            return Auth::id();
        }

        // Resolve guest/cart user id from multiple possible locations
        $guestId = $request->input('guest_user_id')
            ?? $request->input('cart_user_id')
            ?? $request->header('X-Guest-User-Id')
            ?? $request->header('X-Cart-User-Id')
            ?? $request->cookie('guest_user_id');

        return ($guestId !== null && $guestId !== '') ? $guestId : null;
    }
    // Fetch checkout details (for Route::post('details'))
    public function fetchCheckoutDetails(Request $request)
    {
        return $this->index($request);
    }

    // Place order (for Route::post('place-order'))
    public function placeOrder(Request $request)
    {
        return $this->process_checkout($request);
    }

    // Create Razorpay order (for Route::post('payment/create-razorpay-order'))


    public function createRazorpayOrder(Request $request)
    {
        Log::info('createRazorpayOrder called', ['request' => $request->all()]);
        $amount = $request->input('amount');
        $notes = $request->input('notes', []);
        $gatewayService = new \App\Services\PaymentGatewayService();
        $credentials = $gatewayService->getCredentials('razorpay');
        if (!$credentials) {
            return response()->json(['status' => false, 'message' => 'Razorpay credentials not found.'], 500);
        }
        $service = new \App\Services\RazorpayService($credentials);
        $order = $service->createOrder($amount, 'INR', $notes);
        return response()->json(['status' => true, 'order' => $order]);
    }

    // Verify payment (for Route::post('payment/verify'))

    public function verifyPayment(Request $request)
    {
        //dd($request->all());
        Log::info('verifyPayment called', ['request' => $request->all()]);
        $gatewayService = new \App\Services\PaymentGatewayService();
        $credentials = $gatewayService->getCredentials('razorpay');
        if (!$credentials) {
            Log::error('Razorpay credentials not found');
            return response()->json(['status' => false, 'message' => 'Razorpay credentials not found.'], 500);
        }
        $service = new \App\Services\RazorpayService($credentials);
        $result = $service->handleCallback($request->razorpay_payment_id);
            Log::info('Razorpay handleCallback result', ['result' => $result]);
        if ($result['status']) {
            // Place order after successful payment
            Log::info('Payment verified, creating order', [
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'request_payload' => $request->all()
            ]);
            // Call place_order directly for Razorpay
            return $this->place_order(
                'razorpay',
                $request->razorpay_payment_id,
                $request->guest_user_id,
                $request->coupon_code
            );
        } else {
            Log::error('Payment verification failed', [
                'error' => $result['error'],
                'payment' => $result['payment'],
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'request_payload' => $request->all()
            ]);
            // Return more detailed error info for debugging
            return response()->json([
                'status' => false,
                'message' => 'Payment verification failed',
                'error' => $result['error'],
                'payment' => $result['payment'],
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'request_payload' => $request->all()
            ], 400);
        }
    }
    // Helper to safely collect any value (handles void, null, array, object)
    private function safeCollect($value)
    {
        if (is_iterable($value)) return collect($value);
        if (is_object($value)) return collect([$value]);
        return collect();
    }

    public function index(Request $request)
    {
        $userId = Auth::check() ? Auth::id() : $request->guest_user_id;
        $safeCollect = function($value) {
            if (is_iterable($value)) return collect($value);
            if (is_object($value)) return collect([$value]);
            return collect();
        };

        $cart_items = Cart::with('product')
            ->where('user_id', $userId)
            ->orWhere('user_id', $request->guest_user_id)
            ->get()
            ->map(function ($item) use ($safeCollect) {
                $item->product->image_url = $item->product->getMedia('product_image')
                    ->firstWhere('custom_properties.is_main', true)?->getUrl();

                $variationsRaw = (is_object($item) && !($item instanceof \stdClass) && method_exists($item, 'productVariationOption'))
                    ? $item->productVariationOption()
                    : null;
                if ($variationsRaw && (is_iterable($variationsRaw) || is_object($variationsRaw))) {
                    $variations = $safeCollect($variationsRaw)->map(function ($v) {
                        if ($v && isset($v->variation_type) && $v->variation_type == 'image') {
                            $v->value = $v->getMedia('variation_options_image')->first()?->getUrl();
                        }
                        return $v;
                    });
                    $item->variation_name = $variations->pluck('variation_name')->join(', ');
                    $item->variation_price = $variations->sum('price');
                    $item->variations = $variations;
                } else {
                    $item->variation_name = '';
                    $item->variation_price = 0;
                    $item->variations = collect();
                }
                return $item;
            });
        if($cart_items->isNotEmpty()){
            $countrys = Country::where('is_visible',1)->get();
            $address = AddressBook::with(['shippingCountry','shippingState','shippingCity'])->where('user_id',Auth::id())->get();
            return response()->json([
                'status'=>true,
                'message'=>'data fetched successfully',
                'countrys' =>$countrys,
                'address' => $address,
                'cart_items' => $cart_items
            ]);
        }else{
            return response()->json(['status'=>false, 'message'=> 'Your Cart is empty']);
        }
    }

    public function process_checkout(Request $request)
    {
        // Use payload from request
        $payload = $request->only([
            'user_id', 'guest_user_id', 'address_id', 'payment_method', 'coupon_code', 'order_notes', 'cart_items'
        ]);

        Log::info('process_checkout: received payload', $payload);

        // Validate required fields
        if (!isset($payload['address_id']) || !isset($payload['payment_method']) || !isset($payload['cart_items'])) {
            Log::warning('process_checkout: missing required fields', $payload);
            return response()->json([
                'status' => false,
                'message' => 'Missing required fields.'
            ], 422);
        }

        // If address_id is for new address, handle accordingly (optional, depends on frontend logic)
        // If you want to support 'fornewaddr', add logic here

        if ($payload['payment_method'] === 'razorpay') {
                        // Debug logging for cart/amount issues
                        Log::info('CheckoutController: process_checkout payload', ['payload' => $payload]);
                        // Move debug log after $finalAmount is defined
                        Log::info('CheckoutController: coupon validation result', [
                            'cart_subtotal' => $result['cart_subtotal'] ?? null,
                            'discount_amount' => $result['discount_amount'] ?? null,
                            'new_total' => $result['new_total'] ?? null,
                            'finalAmount' => isset($finalAmount) ? $finalAmount : null,
                            'amount' => isset($amount) ? $amount : null,
                        ]);
            $gatewayService = new PaymentGatewayService();
            $gateway = $gatewayService->getActiveGateway($payload['payment_method']);
            if (!$gateway) {
                return response()->json([
                    'status' => false,
                    'message' => 'Payment gateway not available'
                ]);
            }

            try {
                $credentials = $gateway->credentials;
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'The payment gateway credentials are invalid or corrupted. Please re-enter and save them again.'
                ], 500);
            }
            $userId = $payload['user_id'] ?? Auth::id();
            Log::info('process_checkout: resolved userId', ['userId' => $userId]);
            // Prefer cart_items from payload if present and valid
            $cartItems = null;
            if (!empty($payload['cart_items']) && is_array($payload['cart_items'])) {
                // Convert payload cart_items to collection and attach product info
                $cartItems = collect($payload['cart_items'])->map(function ($item) {
                    $product = Product::find($item['product_id']);
                    $item['product'] = $product;
                    return (object) $item;
                });
            } else {
                $cartItems = Cart::with('product')
                    ->where('user_id', $userId)
                    ->orWhere('user_id', $payload['guest_user_id'] ?? null)
                    ->get();
            }
            Log::info('process_checkout: cartItems count', ['count' => $cartItems ? $cartItems->count() : 0]);

            // Calculate subtotal, product-level discount, and GST for each item
            $cartSubtotal = 0;
            $discount = 0;
            $gstAmount = 0;
            if ($cartItems) {
                foreach ($cartItems as $item) {
                    $product = isset($item->product) ? $item->product : null;
                    $qty = $item->quantity ?? 1;
                    if ($product && isset($product->price)) {
                        $itemSubtotal = $product->price * $qty;
                        $itemDiscount = 0;
                        if (isset($product->discount_rate) && $product->discount_rate > 0) {
                            $itemDiscount = ($itemSubtotal * $product->discount_rate) / 100;
                        }
                        $itemDiscountedSubtotal = $itemSubtotal - $itemDiscount;
                        $itemGst = 0;
                        if (isset($product->gst_rate) && $product->gst_rate > 0) {
                            $itemGst = ($itemDiscountedSubtotal * $product->gst_rate) / 100;
                        }
                        $cartSubtotal += $itemSubtotal;
                        $discount += $itemDiscount;
                        $gstAmount += $itemGst;
                    }
                }
            }
            Log::info('process_checkout: calculated cartSubtotal, discount, gstAmount', [
                'cartSubtotal' => $cartSubtotal,
                'discount' => $discount,
                'gstAmount' => $gstAmount
            ]);
            $discountedSubtotal = max(0, $cartSubtotal - $discount);
            $finalAmount = max(0, $discountedSubtotal + $gstAmount);
            $amount = (int) round($finalAmount * 100); // Razorpay requires integer paise amount

            // Use CouponValidationService for coupon logic
            $couponValidationService = app(\App\Services\CouponValidationService::class);
            // Always use backend-calculated subtotal for minimum order validation
            $result = $couponValidationService->validateAndCalculate(
                $payload['coupon_code'] ?? '',
                $cartItems,
                User::find($userId)
            );

            $cartTotal = $result['cart_subtotal'] ?? $cartSubtotal;
            $discount = $result['discount_amount'] ?? 0;
            // Calculate GST on discounted subtotal
            $discountedSubtotal = max(0, $cartTotal - $discount);
            // GST is now calculated per item above, so no legacy GST logic needed
            // $finalAmount = max(0, $discountedSubtotal + $gstAmount);
            $finalAmount = max(0, $discountedSubtotal);
            $amount = (int) round($finalAmount * 100); // Razorpay requires integer paise amount

            // Razorpay minimum order amount is typically 100 INR (10000 paise)
            $minimumAmountPaise = 100 * 100;
            if ($amount < $minimumAmountPaise) {
                return response()->json([
                    'status' => false,
                    'message' => 'Order amount less than minimum amount allowed (₹100). Please add more items to your cart.'
                ], 422);
            }

            $api = new Api($credentials['key_id'], $credentials['key_secret']);
            $order = $api->order->create([
                'receipt' => 'order_' . time(),
                'amount' => $amount,
                'currency' => 'INR',
            ]);

            Log::info('process_checkout: finished, returning response', [
                'userId' => $userId,
                'cartItemsCount' => $cartItems ? $cartItems->count() : 0,
                'cartSubtotal' => $cartSubtotal,
                'finalAmount' => $finalAmount
            ]);
            return response()->json([
                'status' => true,
                'razorpay' => true,
                'order_id' => $order->id,
                'amount' => $amount,
                'key' => $credentials['key_id'],
                'user' =>  $userId ? User::find($userId) : null,
                'subtotal' => round($cartTotal, 2),
                'discount' => round($discount, 2),
                'discounted_subtotal' => round($discountedSubtotal, 2),
                'gst_amount' => round($gstAmount, 2),
                'final_amount' => round($finalAmount, 2),
                'coupon' => $result['coupon'] ?? null,
            ]);
        } elseif ($payload['payment_method'] === 'cod') {
            $response = $this->place_order('COD', null, $payload['guest_user_id'] ?? null, $payload['coupon_code'] ?? null);
            return $response;
        }
    }
    // razorpay_callback is now handled by RazorpayService::handleCallback

    protected function clear_default_address($user_id){
        AddressBook::where('user_id',$user_id)->update(['is_default' => 0]);
    }

    protected function saveaddress(Request $request){
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            'last_name' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            'email' => 'required|email',
            'phone' => 'required|digits:10|regex:/^[6789]/',
            'country' => 'required|exists:countries,id',
            'state' => 'required|exists:states,id',
            'city' => 'nullable|exists:cities,id',
            'pincode' => 'required|digits:6',
            'address' => 'nullable|string|max:255',
        ],[
            'pincode.digits' => 'The pincode must be exactly 6 digits.',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors())->withInput();
        }

        $this->clear_default_address(Auth::id());

        $address = new AddressBook();
        $address->user_id = Auth::id();
        $address->shipping_first_name = $address->billing_first_name = $request->first_name;
        $address->shipping_last_name = $address->billing_last_name = $request->last_name;
        $address->shipping_email = $address->billing_email = $request->email;
        $address->shipping_phone_number = $address->billing_phone_number = $request->phone;
        $address->shipping_address = $address->billing_address = $request->address;
        $address->shipping_country = $address->billing_country = $request->country;
        $address->shipping_state = $address->billing_state = $request->state;
        $address->shipping_city = $address->billing_city = $request->city;
        $address->shipping_zip_code = $address->billing_zip_code = $request->pincode;
        $address->is_default = 1;
        $address->addl_info = $request->order_note;
        $address->save();
    }

    protected function place_order(string $payment_method = null,$razorpay_payment_id = null,$guest_user_id,$coupon_code = null){
    // Log the full incoming request payload for debugging
    $request = request();
    Log::info('Order request payload', $request->all());

        DB::beginTransaction();

        Log::info('place_order: starting order placement');
        try {
            // Use resolveUserId for robust user identification
            $request = request();
            $user_id = $this->resolveUserId($request);

            if (!$user_id) {
                return response()->json([
                    'status' => false,
                    'message' => 'User or guest user id not found'
                ], 401);
            };

            $cart_items = $this->resolveCheckoutCartItems($request, $user_id, $guest_user_id);
            Log::info('place_order: cart_items fetched', ['count' => $cart_items ? $cart_items->count() : 0]);
            if ($cart_items->isEmpty()) {
                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'No items found for this order.'
                ], 422);
            }

            if($cart_items){
                // Recalculate all amounts using backend logic (match process_checkout)
                $cartSubtotal = 0;
                $discount = 0;
                $gstAmount = 0;
                foreach ($cart_items as $item) {
                    $product = $item->product;
                    $qty = $item->quantity ?? 1;
                    if ($product) {
                        $unitPrice = $this->calculateCheckoutItemUnitPrice($item);
                        $itemSubtotal = $unitPrice * $qty;
                        $itemDiscount = 0;
                        if (isset($product->discount_rate) && $product->discount_rate > 0) {
                            $itemDiscount = ($itemSubtotal * $product->discount_rate) / 100;
                        }
                        $itemDiscountedSubtotal = $itemSubtotal - $itemDiscount;
                        $itemGst = 0;
                        if (isset($product->gst_rate) && $product->gst_rate > 0) {
                            $itemGst = ($itemDiscountedSubtotal * $product->gst_rate) / 100;
                        }
                        $cartSubtotal += $itemSubtotal;
                        $discount += $itemDiscount;
                        $gstAmount += $itemGst;
                    }
                }
                $discountedSubtotal = max(0, $cartSubtotal - $discount);
                $finalAmount = max(0, $discountedSubtotal + $gstAmount);

                // Coupon logic (reuse CouponValidationService if needed)
                $coupon_discount = 0.00;
                $coupon_code = request()->input('coupon_code') ?? $coupon_code;
                if ($coupon_code) {
                    try {
                        $couponService = app(\App\Services\CouponService::class);
                        $coupon_discount = $couponService->calculateDiscount($coupon_code, $cart_items, $cartSubtotal);
                        $discountedSubtotal = max(0, $cartSubtotal - $coupon_discount);
                        $finalAmount = max(0, $discountedSubtotal + $gstAmount);
                    } catch (\Exception $e) {
                        $coupon_discount = 0;
                    }
                }

                $payment_status = ($payment_method == 'Razorpay' || $payment_method == 'direct_bonus_wallet')
                    ? 'success'
                    : 'pending';
                $pay_method =  $payment_method == 'direct_bonus_wallet' ? 'Wallet' : $payment_method;

                // Debug log before saving order
                Log::info('Order save debug', [
                    'order_number' => generateOrderNumber(),
                    'user_id' => $user_id,
                    'address_book_id' => AddressBook::where('user_id', $user_id)->where('is_default', 1)->value('id'),
                    'coupon_code' => $coupon_code,
                    'coupon_discount' => $coupon_discount,
                    'price_subtotal' => $cartSubtotal,
                    'price_gst' => $gstAmount,
                    'price_shipping' => 0.00,
                    'total_amount' => $finalAmount,
                    'discounted_price' => $discountedSubtotal,
                    'payment_method' => $pay_method,
                    'payment_status' => $payment_status,
                    'transaction_id' => $razorpay_payment_id,
                    'payment_date' => $razorpay_payment_id != null ? now() : null
                ]);

                $order = new Order([
                    'order_number' => generateOrderNumber(),
                    'user_id' => $user_id,
                    'address_book_id' => AddressBook::where('user_id', $user_id)->where('is_default', 1)->value('id'),
                    'coupon_code' => $coupon_code,
                    'coupon_discount' => $coupon_discount,
                    'price_subtotal' => $cartSubtotal,
                    'price_gst' => $gstAmount,
                    'price_shipping' => 0.00,
                    'total_amount' => $finalAmount,
                    'discounted_price' => $discountedSubtotal,
                    'payment_method' => $pay_method,
                    'payment_status' => $payment_status,
                    'transaction_id' => $razorpay_payment_id,
                    'payment_date' => $razorpay_payment_id != null ? now() : null,
                ]);
                Log::info('place_order: before order save', ['order_data' => $order->toArray()]);
                $order->save();
                Log::info('place_order: order saved', ['order_id' => $order->id]);

                update_order_number($order->id, $order->order_number);
                // Apply coupon usage after order creation
                if ($coupon_code && $coupon_discount > 0) {
                    try {
                        $couponService = app(\App\Services\CouponService::class);
                        $couponService->applyCoupon($coupon_code, $user_id, $order->id);
                    } catch (\Exception $e) {
                        Log::error('Coupon usage save failed', ['error' => $e->getMessage()]);
                    }
                }

                foreach($cart_items as $cart_item){
                    $order_item = new OrderItems();
                    $order_item->order_id = $order->id;
                    $order_item->product_id = $cart_item->product_id;
                    $order_item->product_variation_options_id = $this->normalizeVariationIds($cart_item->product_variation_options_id ?? []);
                    $order_item->product_name = $cart_item->product->name;
                    $order_item->carat = $cart_item->carat ?? null;

                    $order_item->quantity = $cart_item->quantity;

                    $unitPrice = $this->calculateCheckoutItemUnitPrice($cart_item);
                    $order_item->price = $unitPrice;
                    $order_item->subtotal = $unitPrice * $cart_item->quantity;


                    if($cart_item->product->product_type == 'attribute'){
                        $variation_name = '';
                        foreach($this->normalizeVariationIds($cart_item->product_variation_options_id ?? []) as $v){
                            $firstOption = ProductVariationOption::where('id',$v)->first();
                            if($firstOption && $firstOption->variation_type == 'image'){
                                $variation_name .= ' (' . $firstOption->variation_name . ')';
                            }
                        }
                    } else {
                        $productPrice = $unitPrice;
                        if (!$productPrice) {
                            Log::warning('OrderItems: Missing price for product', [
                                'product_id' => $cart_item->product_id,
                                'product' => $cart_item->product
                            ]);
                        }
                    }


                    $order_item->save();

                    // **Stock Deduction Logic**
                    if($cart_item->product->product_type == 'attribute'){
                        foreach($this->normalizeVariationIds($cart_item->product_variation_options_id ?? []) as $v){
                            ProductVariationOption::where('id', $v)->decrement('stock', $cart_item->quantity);
                        }

                    }else{
                        Product::where('id', $cart_item->product_id)->decrement('stock', $cart_item->quantity);
                    }
                }


                $user = User::find($user_id);

                //clear cart
                $cartItems = Cart::where(function ($query) use ($guest_user_id, $user_id) {
                    $query->where('user_id', $user_id)
                    ->orWhere('user_id', $guest_user_id);
                })->get();

                Cart::whereIn('id', $cartItems->pluck('id'))->delete();
                Log::info('place_order: cart cleared', ['cart_ids' => $cartItems->pluck('id')]);

                app(NotificationService::class)->send(
                    userId: $user_id,
                    title: 'New Order Received',
                    message: "A new order (#{$order->order_number}) has been placed and is awaiting confirmation.",
                    type: 'order',
                    relatedId: $order->id,
                    relatedType: 'App\\Models\\Order'
                );

                DB::commit();
                Log::info('place_order: DB commit complete', ['order_id' => $order->id]);
                return response()->json([
                    'status' => true,
                    'message' => 'Order placed successfully',
                    'order_number' => $order->order_number
                ]);
            }
        }
        catch (Throwable $e) {

            DB::rollBack();

            Log::error('Order placement failed', [
                'user_id' => $user_id,
                'error'   => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while placing the order. Please try again.'
            ], 500);
        }
    }

    public function invoice(string $order_number){
        $order = Order::where('order_number',$order_number)->first();
        if($order){
            $buyer_details = User::find($order->user_id);
            $address_book = AddressBook::find($order->address_book_id);
            $order_items = $order->items;
            return view('site.checkout.invoice',compact('order','buyer_details','order_items','address_book'));
        }
    }
}
