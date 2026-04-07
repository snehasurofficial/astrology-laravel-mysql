<?php


use Illuminate\Support\Facades\Route;

// Other API routes
use App\Http\Controllers\PayPalWebhookController;
use App\Http\Controllers\EmailCampaignController;
use App\Http\Controllers\Api\V1\AuthController as V1AuthController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\WalletController;
use App\Http\Controllers\Api\V1\PaymentGatewayController;
use App\Http\Controllers\Api\V1\BlogPostController;
use App\Http\Controllers\Api\V1\SupportTicketController;

// Webhooks and campaign
Route::post('/paypal/webhook', [PayPalWebhookController::class, 'handle']);
Route::get('/campaigns/track/open/{token}', [EmailCampaignController::class, 'trackOpen'])->name('campaigns.track-open');
Route::get('/campaigns/track/click/{token}', [EmailCampaignController::class, 'trackClick'])->name('campaigns.track-click');
Route::get('/campaigns/unsubscribe', [EmailCampaignController::class, 'unsubscribe'])->name('campaigns.unsubscribe');
Route::post('/campaigns/unsubscribe', [EmailCampaignController::class, 'processUnsubscribe']);
// Public API route for listing blog posts


// Payment Gateways
Route::prefix('v1')->group(function () {
	// Blog Posts
	Route::get('blog-posts', [BlogPostController::class, 'index']);
	Route::get('blog-posts/{identifier}', [BlogPostController::class, 'show']);
	Route::get('blog-posts/{identifier}/related', [BlogPostController::class, 'relatedPosts']);
	Route::get('blog-categories/{category}/posts', [BlogPostController::class, 'postsByCategory']);
	Route::get('blog-categories', [BlogPostController::class, 'categoryList']);
	// Payment Gateways
	Route::get('/payment-gateways', [PaymentGatewayController::class, 'active']);
	// Auth
	Route::post('/register', [V1AuthController::class, 'register']);
	// Route::post('/login', [V1AuthController::class, 'login']);

	// Campaign Subscriber API
	Route::post('subscriber', [\App\Http\Controllers\Api\V1\CampaignSubscriberController::class, 'addSubscriber']);
	Route::post('subscriber/{subscriberId}/unsubscribe', [\App\Http\Controllers\Api\V1\CampaignSubscriberController::class, 'unsubscribe']);
	Route::post('subscriber/{subscriberId}/resubscribe', [\App\Http\Controllers\Api\V1\CampaignSubscriberController::class, 'resubscribe']);

	// Orders
	Route::middleware('auth:sanctum')->group(function () {
		Route::get('/support-tickets', [SupportTicketController::class, 'index']);
		Route::get('/support-tickets/{supportTicket}', [SupportTicketController::class, 'show']);
		Route::post('/support-tickets', [SupportTicketController::class, 'store']);
		Route::get('/orders', [OrderController::class, 'index']);
		Route::post('/orders', [OrderController::class, 'store']);
		Route::get('/orders/{id}', [OrderController::class, 'show']);
		Route::get('/orders/track/{orderNumber}', [OrderController::class, 'track']);
		// Wallet
		Route::get('/wallet/balance', [WalletController::class, 'balance']);
		Route::get('/wallet/transactions', [WalletController::class, 'transactions']);
		Route::post('/wallet/add-money', [WalletController::class, 'addMoney']);
		Route::post('/wallet/withdraw', [WalletController::class, 'withdraw']);
	});
});
