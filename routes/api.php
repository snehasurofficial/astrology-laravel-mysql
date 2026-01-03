<?php

use App\Http\Controllers\PayPalWebhookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;

Route::post('/paypal/webhook', [PayPalWebhookController::class, 'handle']);

Route::post('login', [AuthController::class, 'login']);
Route::get('delete-wishlist/{id}', [CartController::class, 'delete_from_wishlist']);
Route::get('products',[ProductController::class,'index']);
Route::get('product/details/{slug?}',[ProductController::class,'product_details']);
Route::get('brands',[ProductController::class,'all_brands']);
Route::get('brands-wise-products/{slug?}',[ProductController::class,'products_by_brands']);
Route::get('categories',[ProductController::class,'all_categories']);
Route::get('categories-wise-products/{slug}',[ProductController::class,'products_by_category']);

Route::get('carts',[CartController::class, 'index']);
Route::post('cart/add-to-cart', [CartController::class, 'add_to_cart']);
Route::get('cart/count', [CartController::class, 'cartCount']);
Route::get('wishlist/count', [CartController::class, 'wishlistCount']);
Route::get('cart/products', [CartController::class, 'get_cart_products']);
Route::get('cart/total', [CartController::class, 'sum_cart_total']);
Route::post('update/cart/quantity', [CartController::class, 'updateCartQuantity']);
Route::post('delete/cart/item', [CartController::class, 'deleteCartItem']);
Route::get('wishlist',[CartController::class, 'wishlist_index']);
Route::post('wishlist/add-to-wishlist', [CartController::class, 'add_to_wishlist']);




Route::get('checkout',[CheckoutController::class, 'index'])->name('checkout')->middleware(['auth', 'verified']);
Route::post('checkout/process',[CheckoutController::class, 'process_checkout']);
Route::post('/razorpay/callback', [CheckoutController::class, 'razorpay_callback']);
Route::get('order/{order_number}/invoice',[CheckoutController::class, 'invoice'])->middleware(['auth', 'verified']);

Route::middleware('auth:api')->group(function () {
    Route::get('profile', [AuthController::class, 'profile']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    
    Route::post('apply-coupon', [CartController::class, 'applyCoupon']);
});