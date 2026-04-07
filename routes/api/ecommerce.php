<?php

use Illuminate\Support\Facades\Route;

// Ecommerce API routes
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CouponController;
use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\LocationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductReviewController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\ProductSearchController;

Route::prefix('v1')->group(function () {
	// Products
	Route::get('/products', [ProductController::class, 'index']);
	Route::get('/products/{id}', [ProductController::class, 'show']);
	Route::get('/products/featured/list', [ProductController::class, 'featured']);
	Route::get('/categories', [ProductController::class, 'categories']);
	Route::get('/brands', [ProductController::class, 'brands']);

    // Legacy/Ecommerce routes
    Route::post('get-state-list',[LocationController::class,'get_state_list'])->name('get-state-list');
    Route::post('get-city-list',[LocationController::class,'get_city_list'])->name('get-city-list');
    Route::get('get-country-list',[LocationController::class,'get_country_list'])->name('get-country-list');

    // Route::post('login', [ProductController::class, 'login']);

    Route::middleware('jwt.optional')->group(function () {
        Route::get('/reviews', [ReviewController::class, 'index']);
        Route::post('delete-wishlist', [CartController::class, 'delete_from_wishlist']);
        Route::get('products',[ProductController::class,'index']);
        Route::get('special-products',[ProductController::class,'specialProducts']);
        Route::get('home-products',[ProductController::class,'homeProducts']);
        Route::get('featured-products',[ProductController::class,'featuredProducts']);
        Route::get('best-selling-products',[ProductController::class,'bestSellingProducts']);
        Route::get('product/details/{slug?}',[ProductController::class,'product_details']);
        Route::get('products/{product}/related', [ProductController::class, 'relatedProducts']);
        Route::get('brands',[ProductController::class,'all_brands']);
        Route::get('product-grades',[ProductController::class,'all_product_grades']);
        Route::get('brands-wise-products/{slug?}',[ProductController::class,'products_by_brands']);
        Route::get('categories',[ProductController::class,'all_categories']);
        Route::get('categories-wise-products/{slug?}',[ProductController::class,'products_by_category']);

        // Product search endpoint
        Route::get('product/search', [ProductSearchController::class, 'search']);



        Route::get('carts',[CartController::class, 'index']);
        Route::post('cart/add-to-cart', [CartController::class, 'add_to_cart']);
        Route::post('cart/buy-now', [CartController::class, 'buyNow']);
        Route::get('cart/count', [CartController::class, 'cartCount']);
        Route::get('wishlist/count', [CartController::class, 'wishlistCount']);
        Route::get('cart/products', [CartController::class, 'get_cart_products']);
        Route::get('cart/total', [CartController::class, 'sum_cart_total']);
        Route::post('update/cart/quantity', [CartController::class, 'updateCartQuantity']);
        Route::post('delete/cart/item', [CartController::class, 'deleteCartItem']);
        Route::get('wishlist',[CartController::class, 'wishlist_index']);
        Route::post('wishlist/add-to-wishlist', [CartController::class, 'add_to_wishlist']);
        Route::post('wishlist/check', [CartController::class, 'is_in_wishlist']);
        Route::post('apply-coupon', [CartController::class, 'applyCoupon']);
        Route::post('remove-coupon', [CartController::class, 'removeCoupon']);
        Route::get('coupons', [CouponController::class, 'index']);
    });

    Route::post('astrologer-carts',[CartController::class, 'astrologer_carts']);
    Route::post('astrologer-suggested-products',[CartController::class, 'astrologerSuggestedProducts']);
    Route::post('astrologer/remove-suggested-product', [CartController::class, 'removeAstrologerSuggestedProducts']);
    Route::post('astrologer/add-to-cart/', [CartController::class, 'astrologer_add_to_cart']);

    Route::get('checkout',[CheckoutController::class, 'index'])->name('checkout')->middleware(['auth:api']);
    Route::post('checkout/process',[CheckoutController::class, 'process_checkout'])->middleware(['auth:api']);;
    Route::post('razorpay/callback', [CheckoutController::class, 'razorpay_callback'])->middleware(['auth:api']);;
    Route::get('order/{order_number}/invoice',[CheckoutController::class, 'invoice'])->middleware(['auth:api']);

    Route::middleware('auth:api')->group(function () {
        Route::post('address-save', [AuthController::class, 'addressSave']);
        Route::get('address-get', [AuthController::class, 'addressGet']);
        Route::post('address-update',[AuthController::class, 'user_update_address']);
        Route::post('address-delete',[AuthController::class, 'delete_address']);
        Route::post('address-is-default',[AuthController::class, 'address_is_default']);
        Route::post('address-view',[AuthController::class, 'address_view']);

        // Orders
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{id}', [OrderController::class, 'show']);
        Route::get('/orders/track/{orderNumber}', [OrderController::class, 'track']);
        Route::post('/orders/return-refund/submit', [OrderController::class, 'return_refund_submit']);

        Route::post('/reviews', [ReviewController::class, 'store']);
        Route::get('/reviews/summary', [ReviewController::class, 'summary']);
        Route::post('/products/reviews', [ProductReviewController::class, 'store']);
    });
});


