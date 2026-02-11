<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PasswordController;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\ShippingController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\CheckoutController;

Route::post('/searches/log', [SearchController::class, 'store']);
Route::get('/recommendations', [SearchController::class, 'recommendations']);

use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\Api\LoyaltyController;
use App\Http\Controllers\Api\NotificationController;

Route::middleware('auth:sanctum')->get('/me/searches', [SearchController::class, 'recent']);
Route::middleware('auth:sanctum')->get('/me/recommendations', [SearchController::class, 'recommendations']);

use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\ReturnRequestController;
use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\ArticleCategory;

Route::middleware('auth:sanctum')->post('/me/orders/{order}/return', [OrderController::class, 'requestReturn']);
Route::middleware('auth:sanctum')->get('/admin/return-requests', [ReturnRequestController::class, 'index']);
Route::middleware('auth:sanctum')->put('/admin/return-requests/{returnRequest}', [ReturnRequestController::class, 'update']);

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\LoyaltyPoint;
use App\Models\LoyaltyRedemption;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\Payment;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;
use App\Models\Promotion;
use App\Models\PromotionUsage;
use App\Models\Review;
use App\Models\SearchLog;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\Wallet;
use App\Models\WalletTransaction;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);

// Public read-only APIs for Vue
Route::get('/banners', function (Request $request) {
    $query = Banner::query()->where('active', true);
    if ($request->filled('position')) {
        $query->where('position', $request->input('position'));
    }
    return $query->orderByDesc('id')->get();
});
Route::get('/promotions', fn() => Promotion::with('products')->orderByDesc('id')->get());
Route::get('/promotions/{promotion}', fn(Promotion $promotion) => $promotion->load('products', 'usages.user', 'usages.order'));
Route::get('/promotion-usages', fn() => PromotionUsage::with('promotion', 'user', 'order')->orderByDesc('id')->get());

Route::get('/articles', fn() => Article::with('author', 'category')->orderByDesc('id')->get());
Route::get('/articles/{article}', fn(Article $article) => $article->load('author', 'category'));
Route::get('/article-categories', fn() => ArticleCategory::orderBy('name')->get());

Route::get('/categories', fn() => Category::with(['parent', 'attributes'])->orderBy('name')->get());
Route::get('/brands', fn() => Brand::orderBy('name')->get());
Route::get('/product-attributes', fn() => ProductAttribute::with('values')->orderBy('name')->get());
Route::get('/product-attribute-values', fn() => ProductAttributeValue::with('attribute')->orderBy('id')->get());

Route::get('/orders', fn() => Order::with(['user', 'items.product', 'payments'])->orderByDesc('id')->get());
Route::get('/orders/{order}', fn(Order $order) => $order->load(['user', 'items.product', 'payments']));
Route::get('/order-statuses', fn() => OrderStatus::orderBy('id')->get());

Route::get('/payments', fn() => Payment::with('order')->orderByDesc('id')->get());
Route::get('/reviews', fn() => Review::with('product', 'user')->orderByDesc('id')->get());
Route::get('/reviews/{review}', fn(Review $review) => $review->load('product', 'user'));

Route::get('/tickets', fn() => Ticket::with('user')->orderByDesc('id')->get());
Route::get('/tickets/{ticket}', fn(Ticket $ticket) => $ticket->load('user'));

Route::get('/settings', fn() => Setting::all()->pluck('value', 'key'));
Route::get('/activity-logs', fn() => ActivityLog::with('actor')->orderByDesc('id')->limit(200)->get());

Route::get('/loyalty-points', fn() => LoyaltyPoint::with('user')->orderByDesc('id')->get());
Route::get('/loyalty-redemptions', fn() => LoyaltyRedemption::with(['user', 'promotion'])->orderByDesc('id')->get());

Route::get('/wallets', fn() => Wallet::with('user')->orderByDesc('id')->get());
Route::get('/wallets/{wallet}/transactions', fn(Wallet $wallet) => WalletTransaction::where('wallet_id', $wallet->id)->orderByDesc('id')->get());

Route::get('/search-logs', fn() => SearchLog::with('user')->orderByDesc('id')->get());

// Basic token-based auth endpoints (Sanctum personal access tokens)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
Route::post('/password/forgot', [PasswordController::class, 'forgot']);
Route::post('/password/verify', [PasswordController::class, 'verifyCode']);
Route::post('/password/reset', [PasswordController::class, 'reset']);

Route::get('/oauth/{provider}/redirect', [SocialAuthController::class, 'redirect']);
Route::get('/oauth/{provider}/callback', [SocialAuthController::class, 'callback']);

Route::middleware('auth:sanctum')->get('/me', [ProfileController::class, 'me']);
Route::middleware('auth:sanctum')->put('/me', [ProfileController::class, 'update']);
Route::middleware('auth:sanctum')->put('/me/password', [ProfileController::class, 'updatePassword']);
Route::middleware('auth:sanctum')->post('/me/avatar', [ProfileController::class, 'updateAvatar']);
Route::middleware('auth:sanctum')->delete('/me/avatar', [ProfileController::class, 'deleteAvatar']);

Route::middleware('auth:sanctum')->get('/me/orders', [OrderController::class, 'index']);
Route::middleware('auth:sanctum')->get('/me/orders/{order}', [OrderController::class, 'show']);
Route::middleware('auth:sanctum')->post('/me/orders/{order}/cancel', [OrderController::class, 'cancel']);
Route::middleware('auth:sanctum')->post('/me/orders/{order}/received', [OrderController::class, 'confirmReceived']);

Route::middleware('auth:sanctum')->get('/cart', [CartController::class, 'show']);
Route::middleware('auth:sanctum')->put('/cart', [CartController::class, 'sync']);

Route::middleware('auth:sanctum')->get('/addresses', [AddressController::class, 'index']);
Route::middleware('auth:sanctum')->post('/addresses', [AddressController::class, 'store']);
Route::middleware('auth:sanctum')->put('/addresses/{address}', [AddressController::class, 'update']);
Route::middleware('auth:sanctum')->delete('/addresses/{address}', [AddressController::class, 'destroy']);
Route::middleware('auth:sanctum')->post('/addresses/{address}/default', [AddressController::class, 'setDefault']);

Route::middleware('auth:sanctum')->post('/checkout/apply-coupon', [CheckoutController::class, 'applyCoupon']);
Route::middleware('auth:sanctum')->post('/checkout', [CheckoutController::class, 'checkout']);

Route::middleware('auth:sanctum')->post('/products/{product}/reviews', [ReviewController::class, 'store']);

Route::middleware('auth:sanctum')->get('/me/wishlist', [WishlistController::class, 'index']);
Route::middleware('auth:sanctum')->post('/me/wishlist', [WishlistController::class, 'store']);
Route::middleware('auth:sanctum')->delete('/me/wishlist/{product}', [WishlistController::class, 'destroy']);

Route::middleware('auth:sanctum')->get('/me/loyalty', [LoyaltyController::class, 'me']);
Route::middleware('auth:sanctum')->post('/me/loyalty/redemptions', [LoyaltyController::class, 'redeem']);

Route::middleware('auth:sanctum')->get('/me/notifications', [NotificationController::class, 'index']);
Route::middleware('auth:sanctum')->post('/me/notifications/read-all', [NotificationController::class, 'markAllRead']);
Route::middleware('auth:sanctum')->post('/me/notifications/{notification}/read', [NotificationController::class, 'markRead']);
Route::middleware('auth:sanctum')->delete('/me/notifications', [NotificationController::class, 'destroyAll']);
Route::middleware('auth:sanctum')->delete('/me/notifications/{notification}', [NotificationController::class, 'destroy']);

Route::middleware('auth:sanctum')->get('/me/wallet', [WalletController::class, 'show']);
Route::middleware('auth:sanctum')->post('/me/wallet/deposit', [WalletController::class, 'deposit']);
Route::middleware('auth:sanctum')->post('/me/wallet/withdraw', [WalletController::class, 'withdraw']);

Route::middleware('auth:sanctum')->get('/me/tickets', [TicketController::class, 'index']);
Route::middleware('auth:sanctum')->post('/me/tickets', [TicketController::class, 'store']);

Route::post('/shipping/quote', [ShippingController::class, 'quote']);

// Example protected route
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
