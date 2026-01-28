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

class CartController extends Controller
{
    public function index(Request $request){

        $userId = Auth::id() ?? $request->guest_user_id;

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'Guest user id not found'
            ], 401);
        };

        $carts = Cart::with('product', 'productVariationOption')
                ->where('user_id', $userId)
                ->get();
        return response()->json(['status'=>true,'message'=>'cart items fetch successfully','data'=>$carts]);
    }

    public function wishlist_index(Request $request)
    {
        $userId = Auth::id() ?? $request->guest_user_id;

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'Guest user id not found'
            ], 401);
        };

        $wishlists = Wishlist::with(['product','product.media'])
        ->where('user_id', $userId)
        ->orWhere('user_id', $request->guest_user_id)
        ->get()
        ->map(function ($item) {
            $item->product->image_url = $item->product->getMedia('product_image')
                ->firstWhere('custom_properties.is_main', true)?->getUrl();

            if ($item->product_variation_options_id) {
                $variation = $item->productVariationOption;
                $item->variation_name = $variation ? $variation->variation_name : '';
                $item->variation_price = $variation ? $variation->price : 0;
            } else {
                $item->variation_name = '';
                $item->variation_price = 0;
            }
            return $item;
        });
        
        return response()->json(['status'=>true,'message'=>'Data fetched successfully','data'=>$wishlists]);
    }

    public function cartCount(Request $request)
    {
        $userId = Auth::id() ?? $request->guest_user_id;

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'Guest user id not found'
            ], 401);
        };
        $cartCount = Cart::where('user_id', $userId)->count();

        return response()->json(['status'=>true, 'message'=>'Data fetch Successfullly','count' => $cartCount]);
    }

    public function sum_cart_total(Request $request)
    {
        $userId = Auth::id() ?? $request->guest_user_id;

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'Guest user id not found'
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
            $totalPrice -= session('applied_coupon.discount');
        }

        return response()->json(['status'=>true, 'message'=> 'data fetched successfully', 'total' => $totalPrice]);
    }

    public function add_to_cart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['status'=>false, 'message'=>'validation error!','error' => $validator->errors()], 422);
        }

        $userId = Auth::id() ?? $request->guest_user_id;

        if (!$userId) {
            return response()->json([
                'status' => false, 
                'message' => 'Guest user id not found'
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
            'product_id' => $request->product_id,
            'product_variation_options_id' => $request->variation_id ?? null,
            'quantity' => $request->quantity,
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

        $userId = Auth::id() ?? $request->guest_user_id;

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'Guest user id not found'
            ], 401);
        };

        // Check if the product is already in the wishlist
        $wishlistItem = Wishlist::where('user_id', $userId)
                                ->where('product_id', $request->product_id)
                                ->first();

        if ($wishlistItem) {
            return response()->json([
                'status' => 'exists',
                'message' => 'Product is already in your wishlist!',
            ]);
        }

        // Add product to wishlist
        Wishlist::create([
            'user_id' => $userId,
            'product_id' => $request->product_id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product added to wishlist!',
        ]);
    }
    
    public function delete_from_wishlist(Request $request)
    {
        $wishlist = Wishlist::findOrFail($request->id);
        if ($wishlist) {
            $msg = $wishlist->product?->name.' Deleted from Wishlist Successfully';
            $wishlist->delete();
            return response()->json(['status'=>true, 'message'=>$msg]);
        }
        return response()->json(['status'=>false, 'message'=>'wishlist data Not deleted.']);
    }

    public function updateCartQuantity(Request $request)
    {
        $cart = Cart::find($request->cart_id);
        if ($cart) {
            $newQuantity = $request->quantity;
            if ($newQuantity >= 1) {
                $cart->quantity = $newQuantity;
                $cart->save();
                // $total_price = $cart->product->total_price * $cart->quantity;
                $total_price = $cart->productVariationOption 
              ? $cart->productVariationOption->price * $cart->quantity 
              : $cart->product->total_price * $cart->quantity;

                return response()->json(['status'=>true,'message' => 'Quantity updated successfully.','total_price'=>$total_price]);
            }
            return response()->json(['status'=>false, 'message' => 'Invalid quantity.']);
        }
        return response()->json(['status'=>false, 'message' => 'Item not found.']);
    }


    public function deleteCartItem(Request $request)
    {
        $cart = Cart::find($request->id);
        if ($cart) {
            $msg = $cart->product->name.' Deleted from Cart Successfully';
            $cart->delete();
            return response()->json(['status'=>true,'message' => $msg]);
        }
        return response()->json(['status'=>true,'message' => 'Item not found.']);
    }

    public function get_cart_products(Request $request) {
       $userId = Auth::check() ? Auth::id() : $request->guest_user_id;

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'Guest user id not found'
            ], 401);
        };
       $carts = Cart::query()
                        ->where('user_id', $userId)
                        ->orWhere('user_id',$request->guest_user_id)
                        ->with(['product', 'productVariationOption', 'product.media']) // Eager load variations and media
                        ->get()
                        ->map(function ($cartItem) {
                            // Add the main image URL to the associated product
                            $cartItem->product->image_url = $cartItem->product->getMedia('product_image')
                                ->firstWhere('custom_properties.is_main', true)?->getUrl();
    
                            // If variation exists, add the variation name and price
                            if ($cartItem->product_variation_options_id) {
                                $variation = $cartItem->productVariationOption; // Assuming this relation exists
                                $cartItem->variation_name = $variation ? $variation->variation_name : '';
                                $cartItem->variation_price = $variation ? $variation->price : 0;
                            } else {
                                // No variation selected
                                $cartItem->variation_name = '';
                                $cartItem->variation_price = 0;
                            }
                            return $cartItem;
                        });
    
        return response()->json(['status'=>true, 'message'=>'data fetch successfully', 'data'=>$carts]);
    }
    


    public function applyCoupon(Request $request)
    {
        $userId = Auth::check() ? Auth::id() : $request->guest_user_id;
    
        if (!Auth::check()) {
            return response()->json(['status' => false, 'message' => 'You must be logged in to apply a coupon.']);
        }

        $coupon = Coupon::where('coupon_code', $request->coupon_code)
            ->where('status', 1)
            ->whereDate('valid_from', '<=', now())
            ->whereDate('valid_to', '>=', now())
            ->first();

        if (!$coupon) {
            return response()->json(['status' => false, 'message' => 'Invalid or expired coupon']);
        }

        // Check if the user has already used this coupon (Only if usage_type is 'one-time')
        if ($coupon->usage_limit >= 1) {
            $alreadyUsed = CouponUsage::where('user_id', $userId)
                ->where('coupon_id', $coupon->id)
                ->exists();

            if ($alreadyUsed) {
                return response()->json(['status' => false, 'message' => 'You have already used this coupon.']);
            }
        }else{
             return response()->json(['status' => false, 'message' => 'This coupon has reached its usage limit.']);
        }

        $cartTotal = calculate_cart_total($request->guest_user_id);

        if ($cartTotal < $coupon->minimum_purchase) {
            return response()->json([
                'status' => false,
                'message' => 'Minimum purchase of Rs ' . $coupon->minimum_purchase . ' required'
            ]);
        }

        $discount = ($cartTotal * $coupon->discount) / 100;

        $newTotal = max(0, $cartTotal - $discount);

        return response()->json([
            'status' => true,
            'message' => 'Coupon applied successfully!',
            'code' => $coupon->code,
            'discount_rate' => $discount,
            'new_total' => $newTotal,
            'discount' => $coupon->discount,
            'coupon_name' => $coupon->coupon_name
        ]);
    }

    public function wishlistCount(Request $request)
    {
        $userId = Auth::id() ?? $request->guest_user_id;

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'Guest user id not found'
            ], 401);
        };
        $wishlistCount = Wishlist::where('user_id', $userId)->count();

        return response()->json(['status'=>true, 'message'=>'data fetched successfully','count' => $wishlistCount]);
    }

    public function astrologer_carts(Request $request){

        $userId = $request->guest_user_id;

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'Guest user id not found'
            ], 401);
        };

        $carts = Cart::query()
            ->where('user_id', $userId)
            ->where('astrologer_id', $request->astrologer_id)
            ->where('booking_id', $request->booking_id)
            ->with(['product', 'productVariationOption', 'product.media']) // Eager load variations and media
            ->get()
            ->map(function ($cartItem) {
                $cartItem->product->image_url = $cartItem->product->getMedia('product_image')
                    ->firstWhere('custom_properties.is_main', true)?->getUrl();

                if ($cartItem->product_variation_options_id) {
                    $variation = $cartItem->productVariationOption; 
                    $cartItem->variation_name = $variation ? $variation->variation_name : '';
                    $cartItem->variation_price = $variation ? $variation->price : 0;
                } else {
                    $cartItem->variation_name = '';
                    $cartItem->variation_price = 0;
                }
                return $cartItem;
            });
        return response()->json(['status'=>true,'message'=>'cart items fetch successfully','data'=>$carts]);
    }

    public function astrologer_add_to_cart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'astrologer_id' => 'required',
            'booking_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status'=>false, 'message'=>'validation error!','error' => $validator->errors()], 422);
        }

        $userId = $request->guest_user_id;

        if (!$userId) {
            return response()->json([
                'status' => false, 
                'message' => 'user not found'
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
            'astrologer_id'=>$request->astrologer_id,
            'booking_id'=>$request->booking_id,
            'product_id' => $request->product_id,
            'product_variation_options_id' => $request->variation_id ?? null,
            'quantity' => $request->quantity,
        ]);

        return response()->json([
            'status' => true,
            'message' => $cartItem->product->name . ($variationName ? ' (' . $variationName . ')' : '') . ' added to cart successfully'
        ]);
    }
}
