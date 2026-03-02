<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\LicenseController;
use App\Http\Controllers\Api\SaaSAuthController;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────────────────────
//  API v1
// ─────────────────────────────────────────────────────────────
Route::prefix('v1')->group(function () {

    // SaaS Auth for Desktop/API
    Route::post('/login', [SaaSAuthController::class, 'login']);
    Route::post('/verify-otp', [SaaSAuthController::class, 'verifyOtp']);

    // Public License API
    Route::get('/license/public-key', [LicenseController::class, 'publicKey']);

    // Protected License API (authenticated by sanctum)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/license/activate', [LicenseController::class, 'activate']);
        Route::post('/license/validate', [LicenseController::class, 'validate']);
        Route::get('/license/subscription', [LicenseController::class, 'subscription']);

        // TMS Sync
        Route::post('/invoices/sync', [\App\Http\Controllers\Api\InvoiceController::class, 'sync']);
    });

    Route::post('/license/revoke', [LicenseController::class, 'revoke'])
        ->middleware('admin.secret');
});
// ─────────────────────────────────────────────────────────────
Route::prefix('v1/admin')
    ->middleware('admin.secret')
    ->group(function () {

        // Companies
        Route::get('companies', [AdminController::class, 'listCompanies']);
        Route::post('companies', [AdminController::class, 'createCompany']);
        Route::patch('companies/{company}/toggle', [AdminController::class, 'toggleCompany']);

        // Subscriptions
        Route::post('subscriptions', [AdminController::class, 'createSubscription']);
        Route::patch('subscriptions/{subscription}/cancel', [AdminController::class, 'cancelSubscription']);

        // Plans
        Route::get('plans', [AdminController::class, 'listPlans']);
        Route::post('plans', [AdminController::class, 'createPlan']);
    });
