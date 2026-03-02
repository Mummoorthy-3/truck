<?php

Route::get('/setup-test-data', function () {
    $c = \App\Models\Company::updateOrCreate(['email' => 'contact@testlogistics.com'], [
        'name' => 'Test Logistics',
        'is_active' => true
    ]);
    $u = \App\Models\User::where('email', 'test@example.com')->first();
    if ($u) {
        $u->update([
            'company_id' => $c->id,
            'otp_code' => '123456',
            'otp_expires_at' => \Carbon\Carbon::now()->addHours(2)
        ]);
        return "Setup Complete. Server Time: " . \Carbon\Carbon::now()->toDateTimeString();
    }
    return "User not found";
});

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Controllers\Web\PublicController;
use App\Http\Controllers\Web\Admin\CompanyController;
use App\Http\Controllers\Web\Admin\SubscriptionPlanController;
use App\Http\Controllers\Web\Admin\SubscriptionController;
use App\Http\Controllers\Web\Admin\LicenseManagementController;
use App\Http\Controllers\Web\AuthController;

// Storefront Routes
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::get('/plans', [PublicController::class, 'plans'])->name('plans');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'contactSubmit'])->name('contact.submit');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.post');
Route::get('/auth/otp', [AuthController::class, 'showOtp'])->name('auth.otp');
Route::post('/auth/otp', [AuthController::class, 'verifyOtp'])->name('auth.otp.verify');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Payment Checkouts (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/payment/checkout/{plan}', [\App\Http\Controllers\Web\PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::post('/payment/verify', [\App\Http\Controllers\Web\PaymentController::class, 'verify'])->name('payment.verify');
});

// User Panel (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Web\UserDashboardController::class, 'index'])->name('user.dashboard');

    Route::resource('vehicles', \App\Http\Controllers\Web\User\VehicleController::class);
    Route::resource('drivers', \App\Http\Controllers\Web\User\DriverController::class);
    Route::resource('invoices', \App\Http\Controllers\Web\User\InvoiceController::class);
    Route::resource('lorry-receipts', \App\Http\Controllers\Web\User\LorryReceiptController::class);
    Route::resource('expenses', \App\Http\Controllers\Web\User\ExpenseController::class);
    Route::resource('loans', \App\Http\Controllers\Web\User\LoanController::class);

    Route::get('/reports/invoices/download', [\App\Http\Controllers\Web\User\ReportController::class, 'downloadInvoices'])->name('reports.invoices.download');
    
    Route::resource('documents', \App\Http\Controllers\Web\User\DocumentController::class);
});

// Admin Panel (Protected + Role Check)
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/', function () {
        if (!auth()->user()->isAdmin())
            return redirect()->route('user.dashboard');
        return app(AdminDashboardController::class)->index();
    })->name('admin.dashboard');

    Route::get('settings', [\App\Http\Controllers\Web\Admin\AdminSettingsController::class, 'index'])->name('admin.settings.index');
    Route::post('settings', [\App\Http\Controllers\Web\Admin\AdminSettingsController::class, 'update'])->name('admin.settings.update');

    Route::resource('companies', \App\Http\Controllers\Web\Admin\CompanyController::class);
    Route::resource('plans', SubscriptionPlanController::class);
    Route::resource('subscriptions', SubscriptionController::class);
    Route::resource('licenses', LicenseManagementController::class);
});