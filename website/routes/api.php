<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CardsController;
use App\Http\Controllers\Api\NumbersController;
use App\Http\Controllers\Api\ProductsController;
use App\Http\Controllers\Api\SecurityController;
use App\Http\Controllers\Api\ServicesController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\MigrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// LedgerPay Mobile & Public API Endpoints
Route::prefix('v1')->group(function () {
    Route::get('/health', function () {
        return response()->json([
            'status' => 'online',
            'app' => 'LedgerPay API',
            'version' => '1.0.0',
            'timestamp' => now()->toISOString(),
        ]);
    });

    Route::match(['get', 'post'], '/migrate', [MigrationController::class, 'run']);

    // Public Auth Endpoints
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
        Route::post('/resend-otp', [AuthController::class, 'resendOtp']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/reset-password', [AuthController::class, 'resetPassword']);

        // Authenticated Auth Endpoints
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/onboard', [AuthController::class, 'onboard']);
            Route::post('/setup-pin', [AuthController::class, 'setupPin']);
            Route::post('/verify-pin', [AuthController::class, 'verifyPin']);
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/profile', [AuthController::class, 'updateProfile']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    // Mobile Wallet Summary & Transactions
    Route::get('/wallet/summary', [WalletController::class, 'summary']);
    Route::post('/wallet/fund', [WalletController::class, 'fund']);
    Route::get('/transactions', [WalletController::class, 'transactions']);

    // Mobile Beneficiaries & Transfer
    Route::get('/beneficiaries', [WalletController::class, 'beneficiaries']);
    Route::post('/beneficiaries', [WalletController::class, 'storeBeneficiary']);
    Route::delete('/beneficiaries/{id}', [WalletController::class, 'destroyBeneficiary']);
    Route::post('/transfers/resolve', [WalletController::class, 'resolveAccount']);
    Route::post('/transfers/resolve-ledgerpay', [WalletController::class, 'resolveLedgerPayAccount']);
    Route::post('/transfers/bank', [WalletController::class, 'transferBank']);
    Route::post('/transfers/ledgerpay', [WalletController::class, 'transferLedgerPay']);

    // Mobile Bank Accounts & Notifications
    Route::get('/bank-accounts', [WalletController::class, 'bankAccounts']);
    Route::get('/notifications', [WalletController::class, 'notifications']);
    Route::post('/notifications/read-all', [WalletController::class, 'markNotificationsRead']);

    // Mobile Bill Payment Services
    Route::prefix('services')->group(function () {
        Route::get('/airtime/plans', [ServicesController::class, 'airtimePlans']);
        Route::post('/airtime/purchase', [ServicesController::class, 'purchaseAirtime']);

        Route::get('/data/plans', [ServicesController::class, 'dataPlans']);
        Route::post('/data/purchase', [ServicesController::class, 'purchaseData']);

        Route::post('/electricity/verify-meter', [ServicesController::class, 'verifyMeter']);
        Route::post('/electricity/pay', [ServicesController::class, 'payElectricity']);

        Route::post('/cable/verify-smartcard', [ServicesController::class, 'verifySmartcard']);
        Route::post('/cable/pay', [ServicesController::class, 'payCable']);

        Route::post('/social/order', [ServicesController::class, 'orderSocial']);
        Route::get('/social/orders', [ServicesController::class, 'socialOrders']);
        Route::post('/social/report', [ServicesController::class, 'reportSocialOrder']);
        Route::post('/flights/book', [ServicesController::class, 'bookFlight']);
        Route::post('/bus/book', [ServicesController::class, 'bookBus']);
    });

    // Global Search & Statement
    Route::get('/search', [WalletController::class, 'search']);
    Route::get('/wallet/statement', [WalletController::class, 'statement']);

    // Rewards & Referrals
    Route::prefix('rewards')->group(function () {
        Route::get('/overview', [WalletController::class, 'rewards']);
        Route::post('/redeem', [WalletController::class, 'redeemPromo']);
    });

    // Support & Knowledge Base
    Route::prefix('support')->group(function () {
        Route::post('/ticket', [WalletController::class, 'submitSupport']);
        Route::get('/faqs', [WalletController::class, 'faqs']);
    });

    // Mobile Virtual Cards
    Route::prefix('cards')->group(function () {
        Route::get('/', [CardsController::class, 'index']);
        Route::post('/create', [CardsController::class, 'store']);
        Route::post('/{id}/fund', [CardsController::class, 'fund']);
        Route::post('/{id}/freeze', [CardsController::class, 'toggleFreeze']);
        Route::post('/{id}/limits', [CardsController::class, 'updateLimits']);
        Route::delete('/{id}', [CardsController::class, 'destroy']);
    });

    // Mobile Virtual Numbers
    Route::prefix('numbers')->group(function () {
        Route::get('/active', [NumbersController::class, 'index']);
        Route::get('/history', [NumbersController::class, 'history']);
        Route::post('/purchase', [NumbersController::class, 'store']);
        Route::post('/{id}/renew', [NumbersController::class, 'renew']);
        Route::post('/{id}/release', [NumbersController::class, 'release']);
    });

    // Mobile Digital Products
    Route::prefix('products')->group(function () {
        Route::get('/catalog', [ProductsController::class, 'catalog']);
        Route::get('/orders', [ProductsController::class, 'orders']);
        Route::post('/purchase-exam', [ProductsController::class, 'purchaseExam']);
        Route::post('/purchase-gift', [ProductsController::class, 'purchaseGift']);
    });

    // Mobile Security & KYC
    Route::prefix('security')->group(function () {
        Route::post('/change-pin', [SecurityController::class, 'changePin']);
        Route::post('/freeze', [SecurityController::class, 'toggleFreeze']);
        Route::post('/upgrade-tier', [SecurityController::class, 'upgradeTier']);
    });
});
