<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\RedemptionController;
use App\Http\Controllers\PublicRedemptionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StaffController;

Route::get('/', [PublicRedemptionController::class, 'showSearch'])->name('welcome');
Route::post('/redeem/process', [PublicRedemptionController::class, 'processRedemption'])->name('public.redeem.process');
Route::get('/search', [PublicRedemptionController::class, 'search'])->name('public.search');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('customers', CustomerController::class);
    Route::resource('products', ProductController::class);
    Route::resource('rewards', RewardController::class);
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store']);
    Route::resource('redemptions', RedemptionController::class)->only(['index', 'create', 'store']);
    Route::patch('/redemptions/{redemption}/status', [RedemptionController::class, 'updateStatus'])->name('redemptions.updateStatus');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'updateProfile'])->name('profile.updateProfile');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    
    // Users management (only for owner)
    Route::resource('users', UserController::class);
    
    // Staff management (only for owner)
    Route::resource('staff', StaffController::class);
});
