<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MidtransCallbackController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Pos\AvailabilityController;
use App\Http\Controllers\Api\Pos\BootstrapController;
use App\Http\Controllers\Api\Pos\CashFlowController;
use App\Http\Controllers\Api\Pos\CheckoutController;
use App\Http\Controllers\Api\Pos\CustomerController;
use App\Http\Controllers\Api\Pos\LoyaltyController;
use App\Http\Controllers\Api\Pos\OnlineOrderController;
use App\Http\Controllers\Api\Pos\OpenBillController;
use App\Http\Controllers\Api\Pos\ShiftController;
use App\Http\Controllers\Api\Pos\TransactionController;
use App\Http\Controllers\Api\Webhook\TelegramWebhookController;
use App\Http\Controllers\Api\Webhook\TelegramOwnerWebhookController;

/*
|--------------------------------------------------------------------------
| External Server Webhooks (Stateless — Called by Midtrans & Telegram)
|--------------------------------------------------------------------------
*/
Route::post('/midtrans/notification', [MidtransCallbackController::class, 'handle'])
    ->name('midtrans.notification');

Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handleWebhook']);
Route::post('/telegram/owner/webhook', [TelegramOwnerWebhookController::class, 'handleWebhook']);

/*
|--------------------------------------------------------------------------
| Public Cashier Authentication
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::get('/cashiers', [AuthController::class, 'getCashiers'])->middleware('throttle:30,1');
    Route::post('/pin-login', [AuthController::class, 'pinLogin'])->middleware('throttle:10,1');
});

/*
|--------------------------------------------------------------------------
| Protected Cashier POS Mobile API (Sanctum + Active User)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'active', 'throttle:120,1'])->group(function () {
    // Auth info & logout
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // POS Data & Operations
    Route::prefix('pos')->group(function () {
        // Bootstrap & Master Data
        Route::get('/bootstrap', [BootstrapController::class, 'bootstrap']);
        Route::get('/addons', [BootstrapController::class, 'getAddons']);

        // Customers & Loyalty Membership
        Route::prefix('customers')->group(function () {
            Route::get('/', [CustomerController::class, 'index']);
            Route::get('/search', [CustomerController::class, 'search']);
            Route::post('/', [CustomerController::class, 'store']);
            Route::get('/{id}', [CustomerController::class, 'show']);
        });

        // Digital Voucher Validation (Spin Wheel Rewards)
        Route::prefix('vouchers')->middleware('throttle:30,1')->group(function () {
            Route::post('/validate', [LoyaltyController::class, 'validateVoucher']);
        });

        // Cashier-Authorized 5-Minute Spin Wheel Session Codes
        Route::prefix('spin-sessions')->middleware('throttle:30,1')->group(function () {
            Route::get('/active/{customerId}', [LoyaltyController::class, 'activeSpinSession']);
            Route::post('/generate', [LoyaltyController::class, 'generateSpinSession']);
            Route::post('/revoke', [LoyaltyController::class, 'revokeSpinSession']);
        });

        // Shift Management
        Route::get('/shift/current', [ShiftController::class, 'currentShift']);
        Route::post('/shift/start', [ShiftController::class, 'startShift']);
        Route::post('/shift/end', [ShiftController::class, 'endShift']);

        // Shift Petty Cash & Cash Movement
        Route::prefix('cash-flow')->group(function () {
            Route::get('/categories', [CashFlowController::class, 'getCategories']);
            Route::get('/current', [CashFlowController::class, 'getCurrentShiftMovements']);
            Route::post('/', [CashFlowController::class, 'storeShiftMovement']);
            Route::get('/{id}/receipt', [CashFlowController::class, 'getReceiptPayload']);
        });

        // Checkout & Offline Sync
        Route::post('/checkout', [CheckoutController::class, 'checkout']);
        Route::post('/sync-offline', [CheckoutController::class, 'syncOffline']);

        // Transactions & Printing (Struk + Tiket Barista/Dapur)
        Route::get('/transactions/today', [TransactionController::class, 'todayTransactions']);
        Route::get('/transactions/{id}/receipt', [TransactionController::class, 'getReceiptData']);
        Route::get('/transactions/{id}/kitchen-tickets', [TransactionController::class, 'kitchenTickets']);
        Route::match(['put', 'post'], '/transactions/{id}/payment-method', [TransactionController::class, 'updatePaymentMethod']);

        // Open Bills / Hold Orders
        Route::get('/open-bills', [OpenBillController::class, 'getOpenBills']);
        Route::post('/open-bills', [OpenBillController::class, 'saveOpenBill']);
        Route::get('/open-bills/{id}', [OpenBillController::class, 'getOpenBillDetail']);
        Route::post('/open-bills/{id}/cancel', [OpenBillController::class, 'cancelOpenBill']);

        // Menu & Category Availability (Item 86 / Menu Habis)
        Route::get('/availability', [AvailabilityController::class, 'getAvailability']);
        Route::post('/products/{id}/toggle-availability', [AvailabilityController::class, 'toggleProductAvailability']);
        Route::post('/categories/{id}/toggle-availability', [AvailabilityController::class, 'toggleCategoryAvailability']);

        // Online Orders Management (Pesanan Masuk Self-Order)
        Route::prefix('online-orders')->group(function () {
            Route::get('/', [OnlineOrderController::class, 'getOnlineOrders']);
            Route::get('/check-new', [OnlineOrderController::class, 'checkNewOnlineOrders']);
            Route::get('/stats', [OnlineOrderController::class, 'getOnlineOrdersStats']);
            Route::post('/toggle-active', [OnlineOrderController::class, 'toggleOnlineOrderActive']);
            Route::get('/{id}', [OnlineOrderController::class, 'getOnlineOrderDetail']);
            Route::post('/{id}/status', [OnlineOrderController::class, 'updateOnlineOrderStatus']);
            Route::get('/{id}/receipt', [OnlineOrderController::class, 'getOnlineOrderReceipt']);
            Route::get('/{id}/kitchen', [OnlineOrderController::class, 'getOnlineOrderKitchenSlip']);
        });
    });
});
