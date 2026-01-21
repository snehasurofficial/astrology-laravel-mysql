<?php

use App\Http\Controllers\PayPalWebhookController;
use App\Http\Controllers\EmailCampaignController;
use App\Http\Controllers\Api\V1\AuthController as V1AuthController;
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

Route::post('/paypal/webhook', [PayPalWebhookController::class, 'handle']);

// Campaign tracking (public endpoints)
Route::get('/campaigns/track/open/{token}', [EmailCampaignController::class, 'trackOpen'])->name('campaigns.track-open');
Route::get('/campaigns/track/click/{token}', [EmailCampaignController::class, 'trackClick'])->name('campaigns.track-click');
Route::get('/campaigns/unsubscribe', [EmailCampaignController::class, 'unsubscribe'])->name('campaigns.unsubscribe');
Route::post('/campaigns/unsubscribe', [EmailCampaignController::class, 'processUnsubscribe']);

// ==================== Mobile API V1 ====================
Route::prefix('v1')->group(function () {
    
    // Public endpoints
    Route::post('/register', [V1AuthController::class, 'register']);
    Route::post('/login', [V1AuthController::class, 'login']);
    
    // Products
    Route::get('/products', [V1ProductController::class, 'index']);
    Route::get('/products/{id}', [V1ProductController::class, 'show']);
    Route::get('/products/featured/list', [V1ProductController::class, 'featured']);
    Route::get('/categories', [V1ProductController::class, 'categories']);
    Route::get('/brands', [V1ProductController::class, 'brands']);
    
    // Courses
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);
    
    // Astrologers
    Route::get('/astrologers', [BookingController::class, 'astrologers']);
    Route::get('/astrologers/{id}', [BookingController::class, 'astrologerDetails']);
    
    // Protected endpoints (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        
        // Auth
        Route::get('/user', [V1AuthController::class, 'user']);
        Route::post('/logout', [V1AuthController::class, 'logout']);
        Route::put('/profile', [V1AuthController::class, 'updateProfile']);
        Route::post('/change-password', [V1AuthController::class, 'changePassword']);
        
        // Bookings
        Route::get('/bookings', [BookingController::class, 'index']);
        Route::post('/bookings', [BookingController::class, 'store']);
        Route::get('/bookings/{id}', [BookingController::class, 'show']);
        Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel']);
        
        
        // Courses/Enrollments
        Route::get('/enrollments', [CourseController::class, 'enrolled']);
        Route::post('/courses/{id}/enroll', [CourseController::class, 'enroll']);
        Route::get('/enrollments/{id}', [CourseController::class, 'enrollmentDetails']);
        
        // Wallet
        Route::get('/wallet/balance', [WalletController::class, 'balance']);
        Route::get('/wallet/transactions', [WalletController::class, 'transactions']);
        Route::post('/wallet/add-money', [WalletController::class, 'addMoney']);
        Route::post('/wallet/withdraw', [WalletController::class, 'withdraw']);
    });
});

// ==================== Legacy API Routes ====================

Route::post('get-state-list',[LocationController::class,'get_state_list'])->name('get-state-list');
Route::post('get-city-list',[LocationController::class,'get_city_list'])->name('get-city-list');
Route::get('get-country-list',[LocationController::class,'get_country_list'])->name('get-country-list');


Route::post('login', [AuthController::class, 'login']);

Route::middleware('jwt.optional')->group(function () {
    Route::post('delete-wishlist', [CartController::class, 'delete_from_wishlist']);
    Route::get('products',[ProductController::class,'index']);
    Route::get('special-products',[ProductController::class,'specialProducts']);
    Route::get('home-products',[ProductController::class,'homeProducts']);
    Route::get('featured-products',[ProductController::class,'featuredProducts']);
    Route::get('product/details/{slug?}',[ProductController::class,'product_details']);
    Route::get('brands',[ProductController::class,'all_brands']);
    Route::get('brands-wise-products/{slug?}',[ProductController::class,'products_by_brands']);
    Route::get('categories',[ProductController::class,'all_categories']);
    Route::get('categories-wise-products/{slug?}',[ProductController::class,'products_by_category']);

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
});




Route::get('checkout',[CheckoutController::class, 'index'])->name('checkout')->middleware(['auth:api']);
Route::post('checkout/process',[CheckoutController::class, 'process_checkout'])->middleware(['auth:api']);;
Route::post('razorpay/callback', [CheckoutController::class, 'razorpay_callback'])->middleware(['auth:api']);;
Route::get('order/{order_number}/invoice',[CheckoutController::class, 'invoice'])->middleware(['auth:api']);

Route::middleware('auth:api')->group(function () {
    Route::get('profile', [AuthController::class, 'profile']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('address-save', [AuthController::class, 'addressSave']);
    Route::get('address-get', [AuthController::class, 'addressGet']);
    
    Route::post('apply-coupon', [CartController::class, 'applyCoupon']);

    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::get('/orders/track/{orderNumber}', [OrderController::class, 'track']);
});