<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\CouponUsage;
use App\Models\ProductVariationOption;
use App\Services\CouponValidationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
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

        // Resolve guest/cart user id from multiple possible locations to
        // support different clients (mobile app, astro-shop, etc.).
        $guestId = $request->input('guest_user_id')
            ?? $request->input('cart_user_id')
            ?? $request->header('X-Guest-User-Id')
            ?? $request->header('X-Cart-User-Id')
            ?? $request->cookie('guest_user_id');

        return ($guestId !== null && $guestId !== '') ? $guestId : null;
    }

        //kidpay endpoints for cart-based checkout

    public function createRazorpayOrder(Request $request)
    {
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

    public function verifyPayment(Request $request)
    {
        $gatewayService = new \App\Services\PaymentGatewayService();
        $credentials = $gatewayService->getCredentials('razorpay');
        if (!$credentials) {
            return response()->json(['status' => false, 'message' => 'Razorpay credentials not found.'], 500);
        }
        $service = new \App\Services\RazorpayService($credentials);
        $result = $service->handleCallback($request->razorpay_payment_id);
        if ($result['status']) {
            // Always use buyNow for BuyNow orders after payment verification
            $request->merge([
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'payment_method' => 'online',
            ]);
            return $this->buyNow($request);
        } else {
            return response()->json(['status' => false, 'error' => $result['error'], 'payment' => $result['payment']]);
        }
    }
    public function index(Request $request){

        $userId = $this->resolveUserId($request);

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found'
            ], 401);
        };

        $carts = Cart::with('product')
                ->where('user_id', $userId)
                ->get()
                ->map(function ($cart) {
                if (
                    $cart->product &&
                    $cart->product->type === 'attribute' &&
                    $cart->product_variation_options_id
                ) {
                    $cart->productVariationOption =
                        ProductVariationOption::whereIn(
                            'id',
                            $cart->product_variation_options_id
                        )->get();
                } else {
                    $cart->productVariationOption = collect();
                }

                return $cart;
            });
        return response()->json(['status'=>true,'message'=>'cart items fetch successfully','data'=>$carts]);
    }

    public function wishlist_index(Request $request)
    {
        $userId = $this->resolveUserId($request);

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found'
            ], 401);
        };

        $safeCollect = function($value) {
            if (is_iterable($value)) return collect($value);
            if (is_object($value)) return collect([$value]);
            return collect();
        };

        $wishlists = Wishlist::with(['product','product.media'])
            ->where('user_id', $userId)
            ->get()
            ->map(function ($item) use ($safeCollect) {
                $item->product->image_url = $item->product->getMedia('product_image')
                    ->firstWhere('custom_properties.is_main', true)?->getUrl();

                // Check for method existence to avoid stdClass error
                $variations = collect();
                if (is_object($item) && !($item instanceof \stdClass) && method_exists($item, 'productVariationOption')) {
                    $variations = $safeCollect($item->productVariationOption());
                }
                $variations = $variations->map(function ($v) {
                    if($v && isset($v->variation_type) && $v->variation_type == 'image'){
                        $v->value = $v->getMedia('variation_options_image')->first()?->getUrl();
                    }
                    return $v;
                });
                $item->variation_name = $variations->pluck('variation_name')->join(', ');
                $item->variation_price = $variations->sum('price');
                $item->variations = $variations;
                return $item;
            });

        return response()->json(['status'=>true,'message'=>'Data fetched successfully','data'=>$wishlists]);
    }

    public function cartCount(Request $request)
    {
        $userId = $this->resolveUserId($request);

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found'
            ], 401);
        };
        $cartCount = Cart::where('user_id', $userId)->count();

        return response()->json(['status'=>true, 'message'=>'Data fetch Successfullly','count' => $cartCount]);
    }

    public function sum_cart_total(Request $request)
    {
        $userId = $this->resolveUserId($request);

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found'
            ], 401);
        };
        $carts = Cart::where('user_id', $userId)->with('product', 'productVariationOption')->get();

        $totalPrice = $carts->sum(function ($cart) {

            if ($cart->product_variation_options_id) {
                $variation = $cart->productVariationOption;
                $variationPrice = $variation ? $variation->price : 0;
                return ($variationPrice) * $cart->quantity;
            }else{
                return $cart->product->total_price * $cart->quantity;
            }

        });

        if (session()->has('applied_coupon')) {
            $totalPrice -= session('applied_coupon')->discount;
        }

        return response()->json(['status'=>true, 'message'=> 'data fetched successfully', 'total' => $totalPrice]);
    }

    public function add_to_cart(Request $request)
    {
        // Log the incoming request for debugging
        \Log::info('Add to cart request received', ['request' => $request->all()]);

        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            \Log::warning('Add to cart validation failed', ['errors' => $validator->errors(), 'request' => $request->all()]);
            return response()->json(['status'=>false, 'message'=>'validation error!','error' => $validator->errors()]);
        }


        $userId = $this->resolveUserId($request);

        if (! $userId) {
            \Log::warning('Add to cart failed: user or guest user id not found', ['request' => $request->all()]);
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found',
            ], 401);
        }


        // Check if product has variations and if a variation is selected
        $product = Product::find($request->product_id);
        $variationIds = $request->variation_id ?? [];
        $isAttributeProduct = $product->product_type === 'attribute';

        // If the product is an attribute product, ensure variation_id is provided
        if ($isAttributeProduct && !$request->has('variation_id')) {
            \Log::info('Add to cart failed: attribute product, no variation selected', ['product_id' => $product->id, 'user_id' => $userId]);
            return response()->json(['status'=>false,'message' => 'Please select a variation before adding to cart.']);
        }

        // Get the variation name if it exists
        $variationName = null;
        if ($isAttributeProduct && $request->has('variation_id')) {
            $variation = ProductVariationOption::find($request->variation_id);
            $variationName = $variation ? $variation->variation_name : 'No variation selected';
        }

        // Initialize stock check
        $availableStock = $product->stock; // Default stock for simple products
        $variationName = null;

        // If variation is selected, get stock from variation table
        if ($isAttributeProduct && $request->has('variation_id')) {
            $variation = ProductVariationOption::find($request->variation_id);
            if (!$variation) {
                \Log::warning('Add to cart failed: selected variation is invalid', ['variation_id' => $request->variation_id, 'product_id' => $product->id]);
                return response()->json([
                    'status' => false,
                    'message' => 'Selected variation is invalid.'
                ]);
            }
            $availableStock = $variation->stock;
            $variationName = $variation->variation_name;
        }

        // Check if stock is available
        if ($availableStock < $request->quantity) {
            \Log::info('Add to cart failed: not enough stock', [
                'product_id' => $product->id,
                'variation_id' => $request->variation_id ?? null,
                'requested_quantity' => $request->quantity,
                'available_stock' => $availableStock,
                'user_id' => $userId
            ]);
            return response()->json([
                'status' => false,
                'message' => 'Only ' . $availableStock . ' left in stock for ' . $product->name . ($variationName ? ' (' . $variationName . ')' : '') . '.'
            ]);
        }


        // Check for an existing cart item (either based on product_id or product_id + variation_id)
        $existingCartItem = Cart::where('user_id', $userId)
                                ->where('product_id', $request->product_id)
                                ->whereJsonContains('product_variation_options_id', $variationIds)
                                ->where('carat', $request->carat)
                                ->first();

        if ($existingCartItem) {
            // Check if total quantity exceeds stock before updating
            if ($existingCartItem->quantity + $request->quantity > $availableStock) {
                \Log::info('Add to cart failed: update would exceed stock', [
                    'product_id' => $product->id,
                    'variation_id' => $request->variation_id ?? null,
                    'requested_quantity' => $request->quantity,
                    'existing_quantity' => $existingCartItem->quantity,
                    'available_stock' => $availableStock,
                    'user_id' => $userId
                ]);
                return response()->json([
                    'status' => false,
                    'message' => 'Only ' . $availableStock . ' left in stock for ' . $product->name . ($variationName ? ' (' . $variationName . ')' : '') . '.'
                ]);
            }

            // Update quantity if the product is already in the cart
            $existingCartItem->quantity += $request->quantity;
            $existingCartItem->save();

            \Log::info('Cart item updated', [
                'cart_id' => $existingCartItem->id,
                'user_id' => $userId,
                'product_id' => $product->id,
                'variation_id' => $request->variation_id ?? null,
                'new_quantity' => $existingCartItem->quantity
            ]);

            return response()->json([
                'status' => true,
                'message' => $existingCartItem->product->name . ($variationName ? ' (' . $variationName . ')' : '') . ' updated in cart successfully'
            ]);
        }


        $amount = 0;
        if($product->product_type == 'attribute'){
            foreach($variationIds as $v){
                $firstOption = ProductVariationOption::where('id',$v)->first();
                $amount += $firstOption->price;
            }

        }elseif($product->product_type == 'gems'){
            $selectedCarat = $request->carat;
            $totalPrice = $product->total_price;
            $totalCarat = $product->carat;

            // Prevent division by zero
            if (!$totalCarat || $totalCarat == 0) {
                // \Log::error('Add to cart failed: Division by zero for gems product', [
                //     'userId' => $userId,
                //     'product_id' => $product->id,
                //     'totalCarat' => $totalCarat,
                //     'request' => $request->all()
                // ]);
                // return response()->json([
                //     'status' => false,
                //     'message' => 'Invalid product data: carat value is zero or missing for this gem.'
                // ], 422);
                 $amount = $product->total_price;
            }

            // $perCaratPrice = $totalPrice / $totalCarat;
            // $amount = $perCaratPrice * $selectedCarat;

        }else{
            $amount = $product->total_price;
        }

        \Log::info('Creating new cart item', [
            'user_id' => $userId,
            'product_id' => $request->product_id,
            'variation_ids' => $variationIds,
            'quantity' => $request->quantity,
            'carat' => $request->carat,
            'amount' => $amount * $request->quantity
        ]);

        // Create  new cart item if no existing item is found
        $cartItem = Cart::create([
            'user_id' => $userId,
            'product_id' => $request->product_id,
            'product_variation_options_id' => $variationIds,
            'quantity' => $request->quantity,
            'carat'=> $request->carat,
            'amount' => $amount * $request->quantity
        ]);

        \Log::info('Cart item created', [
            'cart_id' => $cartItem->id,
            'user_id' => $userId,
            'product_id' => $request->product_id,
            'variation_ids' => $variationIds,
            'quantity' => $request->quantity,
            'carat' => $request->carat,
            'amount' => $amount * $request->quantity
        ]);

        return response()->json([
            'status' => true,
            'message' => $cartItem->product->name . ($variationName ? ' (' . $variationName . ')' : '') . ' added to cart successfully'
        ]);
    }



    public function add_to_wishlist(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:products,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status'=>false, 'message' =>'validation error!','error' => $validator->errors()], 422);
        }

        $userId = $this->resolveUserId($request);

        if (!$userId) {
            return response()->json([
                'status' => false,
                ' message' => 'User or guest user id not found'
            ], 401);
        };
        $product = Product::find($request->product_id);
        $variationIds = $request->variation_id ?? [];
        $isAttributeProduct = $product->product_type === 'attribute';

        // If the product is an attribute product, ensure variation_id is provided
        if ($isAttributeProduct && !$request->has('variation_id')) {
            return response()->json(['status'=>false,'message' => 'Please select a variation before adding to cart.']);
        }

        $amount = 0;
        if($product->product_type == 'attribute'){
            foreach($variationIds as $v){
                $firstOption = ProductVariationOption::where('id',$v)->first();
                $amount += $firstOption->price;
            }
        }elseif($product->product_type == 'gems'){

            $selectedCarat = $request->carat;
            $totalPrice = $product->total_price;
            $totalCarat = $product->carat;

            $perCaratPrice = $totalPrice / $totalCarat;
            $amount = $perCaratPrice * $selectedCarat;

        }else{
            $amount = $product->total_price;
        }

        // Check if the product is already in the wishlist (ignoring carat)
        $wishlistItem = Wishlist::where('user_id', $userId)
                    ->where('product_id', $request->product_id)
                    ->whereJsonContains('product_variation_options_id', $variationIds)
                    ->first();

        if ($wishlistItem) {
            return response()->json([
                'status' => 'exists',
                'message' => 'Product is already in your wishlist!',
                'in_wishlist' => true,
            ]);
        }

        // Add product to wishlist
        Wishlist::create([
            'user_id' => $userId,
            'product_id' => $request->product_id,
            'product_variation_options_id' => $variationIds,
            'carat'=> $request->carat,
            'amount' => $amount
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product added to wishlist!',
            'in_wishlist' => true,
        ]);
    }

    public function delete_from_wishlist(Request $request)
    {
        $userId = $this->resolveUserId($request);

        if (! $userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found',
            ], 401);
        }

        $wishlist = Wishlist::where('id', $request->id)
            ->where('user_id', $userId)
            ->first();

        if ($wishlist) {
            $msg = $wishlist->product?->name.' Deleted from Wishlist Successfully';
            $wishlist->delete();
            return response()->json(['status'=>true, 'message'=>$msg]);
        }
        return response()->json(['status'=>false, 'message'=>'wishlist data Not deleted.']);
    }

    /**
     * Check if a given product (optionally with variations/carat) is in the wishlist.
     * Expected request params: product_id, optional variation_id (array or single), optional carat, optional guest_user_id.
     */
    public function is_in_wishlist(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:products,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                ' message' => 'validation error!',
                'error' => $validator->errors(),
                'in_wishlist' => false,
            ], 422);
        }

        $userId = $this->resolveUserId($request);

        if (! $userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found',
                'in_wishlist' => false,
            ], 401);
        }

        $variationIds = $request->variation_id ?? [];

        $query = Wishlist::where('user_id', $userId)
            ->where('product_id', $request->product_id);

        // Only apply variation filter if variation ids are provided; this mirrors add_to_wishlist logic
        if (! empty($variationIds)) {
            $query->whereJsonContains('product_variation_options_id', $variationIds);
        }

        $exists = $query->exists();

        return response()->json([
            'status' => true,
            'in_wishlist' => $exists,
        ]);
    }

    public function updateCartQuantity(Request $request)
    {
        $userId = $this->resolveUserId($request);

        if (! $userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found',
            ], 401);
        }

        $cart = Cart::where('id', $request->cart_id)
            ->where('user_id', $userId)
            ->first();
        if ($cart) {
            $product = Product::find($cart->product_id);
            $newQuantity = $request->quantity;
            if ($newQuantity >= 1) {

                $amount = 0;
                if($product->product_type == 'attribute'){
                    foreach($cart->product_variation_options_id as $v){
                        $firstOption = ProductVariationOption::where('id',$v)->first();
                        $amount += $firstOption->price;
                    }

                }elseif($product->product_type == 'gems'){

                    $selectedCarat = $cart->carat;
                    $totalPrice = $product->total_price;
                    $totalCarat = $product->carat;

                    $perCaratPrice = $totalPrice / $totalCarat;
                    $amount = $perCaratPrice * $selectedCarat;

                }else{
                    $amount = $product->total_price;
                }
                $cart->quantity = $newQuantity;
                $cart->amount = $amount * $newQuantity;
                $cart->save();
                $total_price = 0.0;

                return response()->json(['status'=>true,'message' => 'Quantity updated successfully.','total_price'=>$total_price]);
            }
            return response()->json(['status'=>false, 'message' => 'Invalid quantity.']);
        }
        return response()->json(['status'=>false, 'message' => 'Item not found.']);
    }


    public function deleteCartItem(Request $request)
    {
        $userId = $this->resolveUserId($request);


        if (! $userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found',
            ], 401);
        }

        $cart = Cart::where('id', $request->cart_id)
            ->where('user_id', $userId)
            ->first();
        if ($cart) {
            $msg = $cart->product->name.' Deleted from Cart Successfully';
            $cart->delete();
            return response()->json(['status'=>true,'message' => $msg]);
        }
        return response()->json([' status'=>true,'message' => 'Item not found.']);
    }

    public function get_cart_products(Request $request) {
        $userId = $this->resolveUserId($request);

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found'
            ], 401);
        };
        $safeCollect = function($value) {
            if (is_iterable($value)) return collect($value);
            if (is_object($value)) return collect([$value]);
            return collect();
        };

        $carts = Cart::query()
            ->where('user_id', $userId)
            ->with(['product', 'product.media']) // Eager load variations and media
            ->get()
            ->map(function ($cartItem) use ($safeCollect) {
                // Add the main image URL to the associated product
                $cartItem->product->image_url = $cartItem->product->getMedia('product_image')
                    ->firstWhere('custom_properties.is_main', true)?->getUrl();

                // Defensive: Only call productVariationOption if method exists
                $variations = collect();
                if (is_object($cartItem) && !($cartItem instanceof \stdClass) && method_exists($cartItem, 'productVariationOption')) {
                    $variations = $safeCollect($cartItem->productVariationOption());
                }
                $variations = $variations->map(function ($v) {
                    if($v && isset($v->variation_type) && $v->variation_type == 'image'){
                        $v->value = $v->getMedia('variation_options_image')->first()?->getUrl();
                    }
                    return $v;
                });
                $cartItem->variation_name = $variations->pluck('variation_name')->join(', ');
                $cartItem->variation_price = $variations->sum('price');
                $cartItem->variations = $variations;
                return $cartItem;
            });

        return response()->json(['status'=>true, 'message'=>'data fetch successfully', 'data'=>$carts]);
    }



    public function applyCoupon(Request $request, CouponValidationService $couponValidationService)
    {
        $request->validate([
            'coupon_code' => 'required|string',
        ]);

        $userId = $this->resolveUserId($request);
        if (! $userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found',
            ], 401);
        }

        $cartItems = Cart::with('product')
            ->where('user_id', $userId)
            ->get();

        // Calculate cart subtotal from cart line amounts to ensure consistency
        $cartSubtotal = (float) $cartItems->sum(function ($item) {
            return (float) ($item->amount ?? 0);
        });

        // Use resolveUserId for user resolution
        $useruser = null;
        $userId = $this->resolveUserId($request);
        if ($userId && (auth('sanctum')->check() || Auth::check())) {
            $userModel = \App\Models\User::find($userId);
        }

        $result = $couponValidationService->validateAndCalculate(
            $request->coupon_code,
            $cartItems,
            $userModel
        );

        if (! $result['valid']) {
            return response()->json([
                'status' => false,
                'message' => $result['reason'] ?? 'Coupon is not valid for this cart.',
            ], 422);
        }

        // If discount is zero, return error
        if (empty($result['discount_amount']) || $result['discount_amount'] <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'Calculated discount is zero. Coupon does not apply to this cart.',
            ], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Coupon applied successfully!',
            'coupon' => [
                'id' => $result['coupon']->id,
                'code' => $result['coupon']->coupon_code,
                'name' => $result['coupon']->coupon_name,
                'discount_type' => $result['coupon']->discount_type,
                'discount_value' => $result['coupon']->discount_value,
                'maximum_discount_amount' => $result['coupon']->maximum_discount_amount,
            ],
            'cart_subtotal' => $cartSubtotal,
            'discount_amount' => $result['discount_amount'],
            'new_total' => max(0, $cartSubtotal - $result['discount_amount']),
        ]);
    }

    /**
     * Remove applied coupon and recalculate cart cart.
     * This will clear the coupon from session and return updated cart summary.
     */
    public function removeCoupon(Request $request)
    {
        $userId = $this->resolveUserId($request);
        if (! $userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found',
            ], 401);
        }

        // Remove coupon from session (or wherever you store it)
        if (session()->has('applied_coupon')) {
            session()->forget('applied_coupon');
        }

        // Recalculate cart total
        $cartItems = \App\Models\Cart::with('product')
            ->where('user_id', $userId)
            ->get();

        $cartSubtotal = (float) $cartItems->sum(function ($item) {
            return (float) ($item->amount ?? 0);
        });

        return response()->json([
            'status' => true,
            'message' => 'Coupon removed successfully.',
            'cart_subtotal' => $cartSubtotal,
            'discount_amount' => 0,
            'new_total' => $cartSubtotal,
        ]);
    }

    public function wishlistCount(Request $request)
    {
        $userId = $this->resolveUserId($request);

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found'
            ], 401);
        };
        $wishlistCount = Wishlist::where('user_id', $userId)->count();

        return response()->json(['status'=>true, 'message'=>'data fetched successfully','count' => $wishlistCount]);
    }

    public function astrologer_carts(Request $request){

        $userId = $this->resolveUserId($request);

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found'
            ], 401);
        };

        $safeCollect = function($value) {
            if (is_iterable($value)) return collect($value);
            if (is_object($value)) return collect([$value]);
            return collect();
        };

        $carts = Cart::query()
            ->where('user_id', $userId)
            ->where('astrologer_id', $request->astrologer_id)
            ->where('booking_id', $request->booking_id)
            ->with(['product', 'product.media'])
            ->get()
            ->map(function ($cartItem) use ($safeCollect) {
                $cartItem->product->image_url = $cartItem->product->getMedia('product_image')
                    ->firstWhere('custom_properties.is_main', true)?->getUrl();

                if ($cartItem->product_variation_options_id) {
                    $variations = collect();
                    if (method_exists($cartItem, 'productVariationOption')) {
                        $variations = $safeCollect($cartItem->productVariationOption());
                    }

                    $cartItem->variation_name = $variations->pluck('variation_name')->join(', ');
                    $cartItem->variation_price = $variations->sum('price');
                    $cartItem->variations = $variations;
                } else {
                    $cartItem->variation_name = '';
                    $cartItem->variation_price = 0;
                    $cartItem->variations = collect();
                }
                return $cartItem;
            });
        return response()->json(['status'=>true,'message'=>'cart items fetch successfully','data'=>$carts]);
    }

    public function astrologerSuggestedProducts(Request $request){

        //$userId = $this->resolveUserId($request);

        // if (!$userId) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'User or guest user id not found'
        //     ], 401);
        // };

        $safeCollect = function($value) {
            if (is_iterable($value)) return collect($value);
            if (is_object($value)) return collect([$value]);
            return collect();
        };

        $carts = Cart::query()
           // ->where('user_id', $userId)
            ->where('astrologer_id', $request->astrologer_id)
            ->where('booking_id', $request->booking_id)
            ->with(['product', 'product.media'])
            ->get()
            ->map(function ($cartItem) use ($safeCollect) {
                $cartItem->product->image_url = $cartItem->product->getMedia('product_image')
                    ->firstWhere('custom_properties.is_main', true)?->getUrl();

                if ($cartItem->product_variation_options_id) {
                    $variations = collect();
                    if (method_exists($cartItem, 'productVariationOption')) {
                        $variations = $safeCollect($cartItem->productVariationOption());
                    }

                    $cartItem->variation_name = $variations->pluck('variation_name')->join(', ');
                    $cartItem->variation_price = $variations->sum('price');
                    $cartItem->variations = $variations;
                } else {
                    $cartItem->variation_name = '';
                    $cartItem->variation_price = 0;
                    $cartItem->variations = collect();
                }
                return $cartItem;
            });
        return response()->json(['status'=>true,'message'=>'cart items fetch successfully','data'=>$carts]);
    }

    public function removeAstrologerSuggestedProducts(Request $request)
    {
        $cart = Cart::where('id', $request->cart_id)
            ->where('astrologer_id', $request->astrologer_id)
            ->where('booking_id', $request->booking_id)
            ->first();
        if ($cart) {
            $msg = $cart->product->name . ' Deleted from Cart Successfully';
            $cart->delete();
            return response()->json(['status' => true, 'message' => $msg]);
        }
        return response()->json(['status' => false, 'message' => 'Item not found.']);
    }


    public function astrologer_add_to_cart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'astrologer_id' => 'required',
            'user_id' => 'required',
            'booking_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status'=>false, 'message'=>'validationvalue!','error' => $validator->errors()], 422);
        }

        $userId = $request->user_id;

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found'
            ], 401);
        }

        // Check if product has variations and if a variation is selected
        $product = Product::find($request->product_id);
        $isAttributeProduct = $product->product_type === 'attribute';

        // If the product is an attribute product, ensure variation_id is provided
        if ($isAttributeProduct && !$request->has('variation_id')) {
            return response()->json(['error' => 'Please select a variation before adding to cart.'], 422);
        }

        // Get the variation name if it exists
        $variationName = null;
        if ($isAttributeProduct && $request->has('variation_id')) {
            $variation = ProductVariationOption::find($request->variation_id);
            $variationName = $variation ? $variation->variation_name : 'No variation selected';
        }

        // Initialize stock check
        $availableStock = $product->stock; // Default stock for simple products
        $variationName = null;

        // If variation is selected, get stock from variation table
        if ($isAttributeProduct && $request->has('variation_id')) {
            $variation = ProductVariationOption::find($request->variation_id);
            if (!$variation) {
                return response()->json([
                    'status' => false,
                    'message' => 'Selected variation is invalid.'
                ]);
            }
            $availableStock = $variation->stock;
            $variationName = $variation->variation_name;
        }

        // Check if stock is available
        if ($availableStock < $request->quantity) {
            return response()->json([
                'status' => false,
                'message' => 'Only ' . $availableStock . ' left in stock for ' . $product->name . ($variationName ? ' (' . $variationName . ')' : '') . '.'
            ]);
        }

        // Check for an existing cart item (either based on product_id or product_id + variation_id)
        $existingCartItem = Cart::where('user_id', $userId)
                                ->where('astrologer_id', $request->astrologer_id)
                                ->where('booking_id', $request->booking_id)
                                ->where('product_id', $request->product_id)
                                ->where('product_variation_options_id', $request->variation_id ?? null)
                                ->first();

        if ($existingCartItem) {

            // Check if total quantity exceeds stock before updating
            if ($existingCartItem->quantity + $request->quantity > $availableStock) {
                return response()->json([
                    'status' => false,
                    'message' => 'Only ' . $availableStock . ' left in stock for ' . $product->name . ($variationName ? ' (' . $variationName . ')' : '') . '.'
                ]);
            }

            // Update quantity if the product is already in the cart
            $existingCartItem->quantity += $request->quantity;
            $existingCartItem->save();

            return response()->json([
                'status' => true,
                'message' => $existingCartItem->product->name . ($variationName ? ' (' . $variationName . ')' : '') . ' updated in cart successfully'
            ]);
        }

        // Create a new cart item if no existing item is found
        $cartItem = Cart::create([
            'user_id' => $userId,
            'astrologer_id' => $request->astrologer_id,
            'booking_id' => $request->booking_id,
            'product_id' => $request->product_id,
            'product_variation_options_id' => $request->variation_id ?? null,
            'quantity' => $request->quantity,
        ]);

        return response()->json([
            'status' => true,
            'message' => $cartItem->product->name . ($variationName ? ' (' . $variationName . ')' : '') . ' added to cart successfully'
        ]);
    }



/**
     * Buy Now API: Instantly purchase a single product (bypasses cart)
     * POST /api/v1/cart/buy-now
     * Required: product_id, quantity, (optional: variation_id, carat, address, payment_method)
     */
    public function buyNow(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'address_id' => 'required|integer|exists:address_books,id',
            'payment_method' => 'required|in:cod,online,w wallet',
            // carat at required for gems, validated below
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'validation error!', 'error' => $validator->errors()], 422);
        }

        $userId = $this->resolveUserId($request);
        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'User or guest user id not found'
            ], 401);
        }

        try {
            DB::beginTransaction();

            $product = Product::findOrFail($request->product_id);
            $variationIds = $request->variation_id ?? [];
            $isAttributeProduct = $product->product_type === 'attribute';
            $addressBook = \App\Models\AddressBook::where('id', $request->address_id)
                ->where('user_id', $userId)
                ->first();

            if (! $addressBook) {
                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Selected address not found for this user.'
                ], 422);
            }

            // Ensure variationIds is always an array for attribute products
            if ($isAttributeProduct) {
                if (!$request->has('variation_id')) {
                    DB::rollBack();
                    return response()->json(['status' => false, 'message' => 'Please select a variation before buying.']);
                }
                if (!is_array($variationIds)) {
                    $variationIds = [$variationIds];
                }
            } elseif (!is_array($variationIds)) {
                $variationIds = [$variationIds];
            }

            // Validate carat for gems
            if ($product->product_type == 'gems') {
                if (!$request->has('carat') || !is_numeric($request->carat) || $request->carat <= 0) {
                    DB::rollBack();
                    return response()->json(['status' => false, 'message' => 'Please provide a valid carat value for gems.']);
                }
            }

            // Stock check
            if ($isAttributeProduct && $request->has('variation_id')) {
                foreach ($variationIds as $optionId) {
                    $option = ProductVariationOption::find($optionId);
                    if (!$option || $option->stock < $request->quantity) {
                        DB::rollBack();
                        return response()->json([
                            'status' => false,
                            'message' => 'Stock not available for ' . ($option->variation_name ?? 'selected option')
                        ]);
                    }
                }
            } else if ($product->stock < $request->quantity) {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => 'Stock not available for ' . $product->name
                ]);
            }


            // Calculate all amounts using backend logic (match cart logic)
            $amount = 0;
            if ($product->product_type == 'attribute') {
                foreach ($variationIds as $v) {
                    $firstOption = ProductVariationOption::where('id', $v)->first();
                    $amount += $firstOption->price;
                }
            } elseif ($product->product_type == 'gems') {
                $selectedCarat = $request->carat;
                $totalPrice = $product->total_price;
                $totalCarat = $product->carat;
                $perCaratPrice = $totalPrice / $totalCarat;
                $amount = $perCaratPrice * $selectedCarat;
            } else {
                $amount = $product->total_price;
            }

            // Debug: Log product and amount before calculations
            Log::info('BuyNow: loaded product', ['product' => $product]);

            $cartSubtotal = $amount * $request->quantity;
            Log::info('BuyNow: calculated amount and subtotal', [
                'amount' => $amount,
                'cartSubtotal' => $cartSubtotal,
                'quantity' => $request->quantity
            ]);
            $discount = 0;
            $gstAmount = 0;
            // Discount and GST logic (if any)
            if (isset($product->discount_rate) && $product->discount_rate > 0) {
                $discount = ($cartSubtotal * $product->discount_rate) / 100;
            }
            $discountedSubtotal = max(0, $cartSubtotal - $discount);
            if (isset($product->gst_rate) && $product->gst_rate > 0) {
                $gstAmount = ($discountedSubtotal * $product->gst_rate) / 100;
            }
            $finalAmount = max(0, $discountedSubtotal + $gstAmount);

            // Coupon validation and discount calculation
            $coupon_code = $request->coupon_code ?? null;
            $coupon_discount = 0.00;
            if ($coupon_code && class_exists('App\\Services\\CouponValidationService')) {
                $couponValidationService = app(\App\Services\CouponValidationService::class);
                $userModel = null;
                if (auth('sanctum')->check() || Auth::check()) {
                    $userModel = \App\Models\User::find($userId);
                }
                $result = $couponValidationService->validateAndCalculate(
                    $coupon_code,
                    collect([(object)[
                        'product_id' => $product->id,
                        'amount' => $cartSubtotal,
                        'quantity' => $request->quantity,
                        'product' => $product
                    ]]),
                    $userModel
                );
                if (!$result['valid']) {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => $result['reason'] ?? 'Coupon is not valid for this order.'
                    ], 422);
                }
                $coupon_discount = $result['discount_amount'] ?? 0.00;
                $discountedSubtotal = max(0, $cartSubtotal - $coupon_discount);
                $finalAmount = max(0, $discountedSubtotal + $gstAmount);
            }

            $pay_method = $request->payment_method;
            $payment_status = $pay_method === 'cod' ? 'pending' : 'success';
            $razorpay_payment_id = $request->razorpay_payment_id ?? null;
            $payment_date = $razorpay_payment_id != null ? now() : null;

            // Use helper for order number if available, else fallback
            $order_number = $this->generateOrderNumber();
            $order = \App\Models\Order::create([
                'order_number' => $order_number,
                'user_id' => $userId,
                'address_book_id' => $addressBook->id,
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
                'payment_date' => $payment_date,
                'order_status' => 'pending',
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'product_variation_options_id' => ! empty($variationIds) ? $variationIds : null,
                'product_name' => $product->name,
                'carat' => $product->product_type === 'gems' ? $request->carat : null,
                'quantity' => $request->quantity,
                'price' => $amount,
                'subtotal' => $amount * $request->quantity,
            ]);

            // Decrease stock
            if ($isAttributeProduct && $request->has('variation_id')) {
                foreach ($variationIds as $optionId) {
                    ProductVariationOption::where('id', $optionId)->decrement('stock', $request->quantity);
                }
            } else {
                $product->decrement('stock', $request->quantity);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Order placed successfully',
                'order' => $order->load('items.product')
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('BuyNow error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while placing the order. Please try again.'
            ], 500);
        }
    }

    /**
     * Generate a unique order number
     */
    private function generateOrderNumber(): string
    {
        return 'ORD-' . strtoupper(uniqid());
    }
}
