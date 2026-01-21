
<?php

use App\Http\Controllers\PayPalWebhookController;
use App\Http\Controllers\EmailCampaignController;

use App\Http\Controllers\Api\V1\ProductController as V1ProductController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\WalletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\V1\AuthController as V1AuthController;
use App\Http\Controllers\Api\V1\PaymentGatewayController;
use App\Http\Controllers\Api\V1\UserProfileController;

// use App\Http\Controllers\Api\V1\UserProfileController;

// ==================== Modular API Route Includes ====================
require __DIR__.'/api/astrologer.php';
require __DIR__.'/api/ecommerce.php';
require __DIR__.'/api/lms.php';
require __DIR__.'/api/other.php';

// Route::post('get-state-list',[LocationController::class,'get_state_list'])->name('get-state-list');
// Route::post('get-city-list',[LocationController::class,'get_city_list'])->name('get-city-list');
// v1 API login route
Route::prefix('v1')->group(function () {
    Route::post('login', [V1AuthController::class, 'login']);
});

Route::post('login', [AuthController::class, 'login']);
Route::post('delete-wishlist', [CartController::class, 'delete_from_wishlist']);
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




Route::get('checkout',[CheckoutController::class, 'index'])->name('checkout')->middleware(['auth:api']);
Route::post('checkout/process',[CheckoutController::class, 'process_checkout'])->middleware(['auth:api']);;
Route::post('razorpay/callback', [CheckoutController::class, 'razorpay_callback'])->middleware(['auth:api']);;
Route::get('order/{order_number}/invoice',[CheckoutController::class, 'invoice'])->middleware(['auth:api']);

///JWT/Passport Auth Protected Routes
Route::middleware('auth:api')->group(function () {
    // Existing routes
    Route::get('profile', [AuthController::class, 'profile']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('address-save', [AuthController::class, 'addressSave']);
    Route::post('apply-coupon', [CartController::class, 'applyCoupon']);

    // // ProfileController v1 routes
    // Route::get('v1/profile', [ProfileController::class, 'show']);
    // Route::put('v1/profile', [ProfileController::class, 'update']);
});

Route::prefix('v1')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        // User Profile routes
        // Route::get('/user/profile', [UserProfileController::class, 'show']);
         Route::put('/user/profile', [V1AuthController::class, 'updateProfile']);
    });
});
// sanctum auth protected routes (reverted, add your v1 routes here as needed)
