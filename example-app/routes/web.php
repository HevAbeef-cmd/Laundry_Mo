<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SmsLogController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public landing & tracking routes
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public customer tracking (No login required)
Route::get('/track', [TrackingController::class, 'index'])->name('track.index');
Route::post('/track', [TrackingController::class, 'lookup'])->name('track.lookup');
Route::get('/track/{token}', [TrackingController::class, 'show'])->name('track.show');
Route::view('/privacy-policy', 'legal.privacy')->name('privacy');

// Authenticated Staff & Owner routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');

    // Customers
    Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::resource('customers', CustomerController::class);

    // Orders & Intake
    Route::resource('orders', OrderController::class)->except(['edit', 'update']);
    Route::get('/orders/{order}/receipt', [ReceiptController::class, 'show'])->name('orders.receipt');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/sms', [OrderController::class, 'sendSms'])->middleware('throttle:sms')->name('orders.sms.send');

    // Payments
    Route::post('/orders/{order}/payments', [PaymentController::class, 'store'])->name('orders.payments.store');

    // SMS Logs & Resend / Delete
    Route::get('/sms-logs', [SmsLogController::class, 'index'])->name('sms.index');
    Route::post('/sms-logs/{sms_log}/resend', [SmsLogController::class, 'resend'])->middleware('throttle:sms')->name('sms.resend');
    Route::delete('/sms-logs/{sms_log}', [SmsLogController::class, 'destroy'])->name('sms.destroy');
    Route::post('/sms-logs/clear-all', [SmsLogController::class, 'clearAll'])->name('sms.clear-all');

    // Reports
    Route::get('/reports/daily', [ReportController::class, 'dailySales'])->name('reports.daily');
    Route::get('/reports/monthly', [ReportController::class, 'monthlySales'])->name('reports.monthly');
    Route::get('/reports/service-mix', [ReportController::class, 'serviceMix'])->name('reports.service-mix');
    Route::get('/reports/unpaid', [ReportController::class, 'unpaidOrders'])->name('reports.unpaid');
    Route::get('/reports/sms-usage', [ReportController::class, 'smsUsage'])->name('reports.sms-usage');

    // Owner-Only Management Routes
    Route::middleware(['role:owner'])->group(function () {
        // Staff Management
        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::put('/staff/{user}', [StaffController::class, 'update'])->name('staff.update');
        Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');
        Route::post('/staff/{user}/toggle', [StaffController::class, 'toggleStatus'])->name('staff.toggle');

        // Service Catalog & Rates
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
        Route::post('/services/{service}/toggle', [ServiceController::class, 'toggle'])->name('services.toggle');

        // Settings, Audit Trail & Record Purge
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/sms-test', [SettingController::class, 'testSms'])->middleware('throttle:sms')->name('settings.sms-test');
        Route::post('/settings/purge', [SettingController::class, 'purge'])->name('settings.purge');
        Route::get('/settings/activity-logs', [SettingController::class, 'activityLogs'])->name('settings.activity-logs');
    });
});
