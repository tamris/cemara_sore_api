<?php

use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Products\ProductIndex;
use App\Livewire\Categories\CategoryIndex;
use App\Livewire\Addons\AddonIndex;
use App\Livewire\Transactions\TransactionIndex;
use App\Livewire\Pos\PosIndex;
use App\Livewire\Reports\ReportIndex;
use App\Livewire\StockManagement\StockIndex;
use App\Livewire\OnlineOrders\OnlineOrderIndex;
use App\Livewire\Customer\CafeLanding;
use App\Livewire\Customer\CustomerOrder;
use App\Livewire\Customer\CustomerPayment;
use App\Livewire\Customer\CustomerStatus;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsSupervisorOrAdmin;

// Coming Soon Teaser Page (always previewable at /coming-soon)
Route::view('/coming-soon', 'coming-soon')->name('coming-soon');

// Customer Landing & Menu Showcase (Public — automatically shows Coming Soon when FEATURE_COMING_SOON=true)
if (config('app.coming_soon_mode', false)) {
    Route::view('/', 'coming-soon')->name('customer.landing');
    Route::view('/menu', 'coming-soon')->name('customer.menu');
} else {
    Route::get('/', CafeLanding::class)->name('customer.landing');
    Route::get('/menu', CafeLanding::class)->name('customer.menu');
}

// Customer Self-Order Routes (Gated by FEATURE_SELF_ORDER)
Route::middleware('selfOrder')->group(function () {
    Route::get('/order', CustomerOrder::class)->name('customer.order');
    Route::get('/order/pay/{token}', CustomerPayment::class)->name('customer.payment');
    Route::get('/order/status/{token}', CustomerStatus::class)->name('customer.status');
});

// Customer Loyalty & Membership Routes (Public, Rate-Limited)
Route::middleware('throttle:30,1')->group(function () {
    Route::get('/claim/{token?}', \App\Livewire\Customer\ClaimPoints::class)->name('customer.claim');
    Route::get('/c/{token?}', \App\Livewire\Customer\ClaimPoints::class);
    Route::get('/member', \App\Livewire\Customer\MemberCard::class)->name('customer.member');
    Route::get('/cek-poin', \App\Livewire\Customer\MemberCard::class);
});

// Midtrans Webhook Notification (stateless - avoid creating session rows per webhook)
Route::post('/midtrans/callback', [\App\Http\Controllers\MidtransCallbackController::class, 'handle'])
    ->withoutMiddleware([
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ]);

// Guest routes (Staf / Kasir / Admin Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

// Auth routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/pos', PosIndex::class)->name('pos.index');
    Route::get('/online-orders', OnlineOrderIndex::class)->middleware('selfOrder')->name('online-orders.index');
    Route::get('/print-struk/{invoice}', [PosController::class, 'printStruk'])->name('print.struk');
    Route::get('/rawbt-struk/{invoice}', [PosController::class, 'rawbtStruk'])->name('rawbt.struk');
    Route::get('/print-kitchen/{invoice}', [PosController::class, 'printKitchen'])->name('print.kitchen');
    Route::get('/rawbt-kitchen/{invoice}', [PosController::class, 'rawbtKitchen'])->name('rawbt.kitchen');
    Route::get('/print-shift/{id}', [PosController::class, 'printShift'])->name('print.shift');
    Route::get('/rawbt-shift/{id}', [PosController::class, 'rawbtShift'])->name('rawbt.shift');
    Route::get('/transactions', TransactionIndex::class)->name('transactions.index');
    Route::get('/shifts', \App\Livewire\Reports\ShiftIndex::class)->name('shifts.index');

    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem POS.');
    })->name('logout');

    Route::middleware(IsSupervisorOrAdmin::class)->group(function () {
        Route::get('/supervisor/dashboard', \App\Livewire\Supervisor\SupervisorDashboard::class)->name('supervisor.dashboard');
        Route::get('/ingredients', \App\Livewire\Ingredients\IngredientIndex::class)->name('ingredients.index');
    });

    Route::middleware(IsAdmin::class)->group(function () {

        Route::get('/dashboard', Dashboard::class)->name('dashboard');
        Route::get('/products', ProductIndex::class)->name('products.index');
        Route::get('/categories', CategoryIndex::class)->name('categories.index');
        Route::get('/addons', AddonIndex::class)->name('addons.index');
        Route::get('/stock-management', StockIndex::class)->name('stock-management.index');
        Route::get('/hpp-management', \App\Livewire\Hpp\HppIndex::class)->name('hpp.index');
        Route::get('/reports', ReportIndex::class)->name('reports.index');
        Route::get('/analytics', \App\Livewire\Analytics\AnalyticsIndex::class)->name('analytics.index');
        Route::get('/settings', \App\Livewire\Settings\SettingIndex::class)->name('settings.index');
        Route::get('/users', \App\Livewire\Users\UserIndex::class)->name('users.index');
    });
});
