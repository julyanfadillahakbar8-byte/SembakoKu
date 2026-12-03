<?php

use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\VoucherController;
use App\Http\Controllers\Api\WishlistController;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — SembakoKu
|--------------------------------------------------------------------------
|
| Unified RESTful API endpoints for Customer Storefront & Admin Dashboard.
| Standard response: { "status": "success"|"error", "message": "...", "data": ... }
|
*/

/* =========================================================================
 * 1. PUBLIC ROUTES (Storefront, Catalog, Cart, Tracking, Webhooks)
 * ========================================================================= */

// Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Categories (Public Listing & Detail)
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{idOrSlug}', [CategoryController::class, 'show']);

// Products (Public Listing, Filter, Search, Detail)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{idOrSlug}', [ProductController::class, 'show']);

// Order Tracking & Public Lookup
Route::get('/orders/tracking/{queryCode}', [AdminDashboardController::class, 'tracking']);
Route::get('/orders/{id}', [AdminDashboardController::class, 'orderDetail']);

// Cart Endpoints (Works for both guest sessions and authenticated users)
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/add', [CartController::class, 'add']);
Route::put('/cart/{itemId}', [CartController::class, 'update']);
Route::delete('/cart/{itemId}', [CartController::class, 'remove']);
Route::delete('/cart', [CartController::class, 'clear']);

// Vouchers & Promo Codes
Route::get('/vouchers', [VoucherController::class, 'index']);
Route::post('/vouchers/apply', [VoucherController::class, 'apply']);

// Checkout & Payment Receipt / Midtrans
Route::post('/checkout', [CheckoutController::class, 'checkout']);
Route::get('/orders/{orderId}/snap-token', [PaymentController::class, 'getSnapToken']);
Route::post('/orders/{orderId}/check-payment-status', [PaymentController::class, 'checkMidtransStatus']);
Route::post('/orders/{orderId}/change-payment-method', [PaymentController::class, 'changePaymentMethod']);
Route::post('/orders/{orderId}/receipt', [PaymentController::class, 'uploadReceipt']);
Route::post('/orders/{orderId}/cancel-expired', [PaymentController::class, 'cancelExpired']);

// Payment Gateway Webhook / Notification Handler
Route::post('/payment/webhook', [PaymentController::class, 'webhook']);
Route::post('/payment/midtrans-notification', [PaymentController::class, 'webhook']);


// Reviews (Product & Order Reviews)
Route::get('/reviews', [ReviewController::class, 'index']);
Route::post('/reviews', [ReviewController::class, 'store']);

// Customer Order History (Supports authenticated user and guest orders)
Route::get('/my-orders', function (Request $request) {
    Order::cancelExpiredOrders();

    $user = $request->user() ?? auth('sanctum')->user();

    if ($user) {
        $orders = Order::with(['items.product', 'review'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);
    } else {
        $guestIds = array_filter(explode(',', (string) $request->get('guest_ids', '')));
        if (!empty($guestIds)) {
            $orders = Order::with(['items.product', 'review'])
                ->where(function($q) use ($guestIds) {
                    $q->whereIn('id', $guestIds)
                      ->orWhereIn('order_code', $guestIds);
                })
                ->latest()
                ->paginate(10);
        } else {
            // Retrieve recent guest orders (user_id null)
            $orders = Order::with(['items.product', 'review'])
                ->whereNull('user_id')
                ->latest()
                ->paginate(10);
        }
    }

    return response()->json([
        'status'  => 'success',
        'message' => 'Daftar riwayat pesanan Anda.',
        'data'    => $orders,
    ]);
});

/* =========================================================================
 * 2. CUSTOMER AUTHENTICATED ROUTES (Sanctum Token Required)
 * ========================================================================= */
Route::middleware('auth:sanctum')->group(function () {
    // User Profile & Logout
    Route::get('/user', [AuthController::class, 'profile']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Wishlist Endpoints
    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::get('/wishlist/ids', [WishlistController::class, 'ids']);
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle']);

    // Notification Preferences & History Endpoints
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/test', [NotificationController::class, 'test']);
});


/* =========================================================================
 * 3. ADMIN ROUTES (Sanctum Token + IsAdmin Middleware)
 * ========================================================================= */
Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
    // Admin Dashboard Reports & Metrics
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard']);

    // Category Management
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    // Product Management (CRUD & Quick Stock Update)
    Route::post('/products', [ProductController::class, 'store']);
    Route::match(['put', 'post'], '/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    Route::patch('/products/{id}/stock', [ProductController::class, 'updateStock']);

    // Order Management & Status Tracking
    Route::get('/orders', [AdminDashboardController::class, 'orders']);
    Route::get('/orders/{id}', [AdminDashboardController::class, 'orderDetail']);
    Route::put('/orders/{id}/status', [AdminDashboardController::class, 'updateOrderStatus']);
    Route::post('/orders/{id}/verify-payment', [PaymentController::class, 'verifyPayment']);

    // Customer & Reports Management
    Route::get('/customers', [AdminDashboardController::class, 'customers']);
    Route::get('/reports', [AdminDashboardController::class, 'reports']);
    Route::get('/reports/export', [AdminDashboardController::class, 'exportReports']);

    // Review Management
    Route::get('/reviews', [ReviewController::class, 'adminIndex']);
    Route::post('/reviews/{id}/reply', [ReviewController::class, 'reply']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);
});
