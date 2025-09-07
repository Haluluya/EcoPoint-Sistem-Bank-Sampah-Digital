<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WasteCategoryController;
use App\Http\Controllers\WasteBankController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\RewardController;

// Guest routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/test', function () {
    return view('test');
});

Route::get('/test-syntax', function () {
    return view('test-syntax');
})->name('test-syntax');

Route::get('/debug', function () {
    return view('debug');
})->name('debug');

Route::get('/system-test', function () {
    return view('system-test');
})->name('system-test');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Transactions
    Route::resource('transactions', TransactionController::class);

    // Waste Banks
    Route::resource('waste-banks', WasteBankController::class);
    Route::get('/waste-banks-map', [WasteBankController::class, 'map'])->name('waste-banks.map');
    Route::get('/api/waste-banks', [WasteBankController::class, 'mapData'])->name('waste-banks.map-data');
    Route::patch('/waste-banks/{wasteBank}/toggle-status', [WasteBankController::class, 'toggleStatus'])->name('waste-banks.toggle-status');

    // Rewards
    Route::resource('rewards', RewardController::class);
    Route::post('/rewards/{reward}/redeem', [RewardController::class, 'redeem'])->name('rewards.redeem');
    Route::get('/my-redemptions', [RewardController::class, 'myRedemptions'])->name('rewards.my-redemptions');

    // Admin routes for reward management
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/redemptions', [RewardController::class, 'redemptions'])->name('admin.redemptions');
        Route::patch('/admin/redemptions/{redemption}', [RewardController::class, 'updateRedemption'])->name('admin.redemptions.update');
        
        // Additional admin routes referenced in dashboard
        Route::get('/admin/reports', function() {
            return view('admin.reports');
        })->name('admin.reports');
        
        Route::get('/admin/settings', function() {
            return view('admin.settings');
        })->name('admin.settings');
        
        Route::get('/admin/users', function() {
            return view('admin.users');
        })->name('admin.users');
    });

    // Admin only routes
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('waste-categories', WasteCategoryController::class);
    });
});
