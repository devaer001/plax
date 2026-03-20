<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DashboardController;

// Public website
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');

// Protected dashboard routes
Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/transactions', [DashboardController::class, 'transactions'])->name('transactions');
    Route::get('/wallet', [DashboardController::class, 'wallet'])->name('wallet');
    
    Route::get('/transfer', [DashboardController::class, 'transfer'])->name('transfer');
    Route::post('/transfer', [DashboardController::class, 'storeTransfer'])->name('transfer.store');
    
    // Beneficiaries routes
    Route::get('/beneficiaries', [DashboardController::class, 'beneficiaries'])->name('beneficiaries');
    Route::post('/beneficiaries', [DashboardController::class, 'storeBeneficiary'])->name('beneficiaries.store');
    Route::get('/beneficiaries/{id}/edit', [DashboardController::class, 'editBeneficiary'])->name('beneficiaries.edit');
    Route::put('/beneficiaries/{id}', [DashboardController::class, 'updateBeneficiary'])->name('beneficiaries.update');
    Route::delete('/beneficiaries/{id}', [DashboardController::class, 'deleteBeneficiary'])->name('beneficiaries.delete');
    
    // Profile routes
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::patch('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    // Profile photo routes
    Route::patch('/profile/photo', [DashboardController::class, 'updateProfilePhoto'])->name('profile.photo');
    Route::delete('/profile/photo', [DashboardController::class, 'removeProfilePhoto'])->name('profile.photo.remove');
    
    // Email/Phone change requests
    Route::post('/profile/email-request', [DashboardController::class, 'requestEmailChange'])->name('email.request');
    Route::post('/profile/phone-request', [DashboardController::class, 'requestPhoneChange'])->name('phone.request');

    Route::post('/transfer/preview', [DashboardController::class, 'previewTransfer'])->name('transfer.preview');
    Route::get('/transfer/verify', [DashboardController::class, 'verifyTransfer'])->name('transfer.verify');
    Route::post('/transfer/confirm', [DashboardController::class, 'confirmTransfer'])->name('transfer.confirm');
    Route::post('/transfer/resend', [DashboardController::class, 'resendToken'])->name('transfer.resend');
        
    // Verify changes (with token)
    Route::get('/verify-email/{token}', [DashboardController::class, 'verifyEmailChange'])->name('email.verify');
    Route::get('/verify-phone/{token}', [DashboardController::class, 'verifyPhoneChange'])->name('phone.verify');
    // Password update
    Route::put('/password', [DashboardController::class, 'updatePassword'])->name('password.update');
    
    // Settings
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
});

require __DIR__.'/auth.php';