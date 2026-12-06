<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\WebApp\AirtimeDataController;
use App\Http\Controllers\WebApp\AuthController;
use App\Http\Controllers\WebApp\BankingController;
use App\Http\Controllers\WebApp\BillsController;
use App\Http\Controllers\WebApp\DashboardController;
use App\Http\Controllers\WebApp\KycController;
use App\Http\Controllers\WebApp\ProfileController;
use App\Http\Controllers\WebApp\SecurityController;
use App\Http\Controllers\WebApp\SocialBoostController;
use App\Http\Controllers\MigrationController;
use App\Http\Controllers\WebApp\VirtualCardsController;
use App\Http\Controllers\WebApp\VirtualNumbersController;
use App\Http\Controllers\WebApp\DigitalProductsController;
use App\Http\Controllers\WebApp\RewardsController;
use App\Http\Controllers\WebApp\SupportDeskController;
use App\Http\Controllers\WebApp\TransactionManagementController;
use App\Http\Controllers\WebApp\UserSettingsController;
use App\Http\Controllers\WebApp\WalletController;
use Illuminate\Support\Facades\Route;

// 1. Main Website & Marketing Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/products', [PageController::class, 'products'])->name('products');

Route::get('/products/wallet', [PageController::class, 'wallet'])->name('products.wallet');
Route::get('/wallet', [PageController::class, 'wallet'])->name('wallet');

Route::get('/products/bills', [PageController::class, 'bills'])->name('products.bills');
Route::get('/bills', [PageController::class, 'bills'])->name('bills');

Route::get('/products/transfers', [PageController::class, 'transfers'])->name('products.transfers');
Route::get('/transfers', [PageController::class, 'transfers'])->name('transfers');

// 2. Trust, Security & Compliance Pages
Route::get('/security', [PageController::class, 'security'])->name('security');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/fees', [PageController::class, 'fees'])->name('fees');
Route::get('/compliance', [PageController::class, 'compliance'])->name('compliance');

// 3. Customer Support Pages
Route::get('/help', [SupportController::class, 'help'])->name('help');
Route::get('/contact', [SupportController::class, 'contact'])->name('contact');
Route::post('/contact', [SupportController::class, 'submitContact'])->name('contact.submit');
Route::get('/faqs', [SupportController::class, 'faqs'])->name('faqs');
Route::get('/report-issue', [SupportController::class, 'reportIssue'])->name('report-issue');
Route::post('/report-issue', [SupportController::class, 'submitIssue'])->name('report-issue.submit');

// 4. Company & Business Pages
Route::get('/careers', [PageController::class, 'careers'])->name('careers');
Route::get('/partnerships', [PageController::class, 'partnerships'])->name('partnerships');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// 5. Conversion & App Download
Route::get('/download', [PageController::class, 'download'])->name('download');
Route::get('/referral', [PageController::class, 'referral'])->name('referral');

// 6. LedgerPay Web App — Authentication & Account Access
Route::prefix('app')->name('app.')->group(function () {
    // 1. Welcome / Get Started
    Route::get('/', [AuthController::class, 'welcome'])->name('welcome');
    Route::get('/welcome', [AuthController::class, 'welcome']);

    // 2. Sign Up
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // 3. Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // 4. OTP Verification
    Route::get('/verify-otp', [AuthController::class, 'showOtp'])->name('otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.submit');
    Route::get('/resend-otp', [AuthController::class, 'resendOtp'])->name('otp.resend');

    // 5. Forgot Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('forgot-password.submit');

    // 6. Reset Password
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('reset-password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password.submit');

    // Log Out
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Authenticated Web App Routes
    Route::middleware('auth')->group(function () {
        // Section B: Main Dashboard (Pages 12 - 16)
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // 12. Main Dashboard
        Route::get('/wallet/overview', [DashboardController::class, 'walletOverview'])->name('wallet.overview'); // 13. Wallet Overview
        Route::get('/notifications', [DashboardController::class, 'notifications'])->name('notifications'); // 14. Notifications
        Route::post('/notifications/read-all', [DashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
        Route::get('/search', [DashboardController::class, 'search'])->name('search'); // 15. Global Search
        Route::get('/activity', [DashboardController::class, 'activity'])->name('activity'); // 16. Activity Overview
        Route::get('/transactions-activity', [DashboardController::class, 'activity'])->name('transactions.activity');

        // Section C: Wallet and Banking (Pages 17 - 29)
        Route::get('/wallet', [WalletController::class, 'index'])->name('wallet'); // 17. Wallet
        Route::get('/wallet/add-money', [WalletController::class, 'addMoney'])->name('wallet.add-money'); // 18. Add Money
        Route::get('/wallet/bank-transfer', [WalletController::class, 'bankTransferFunding'])->name('wallet.bank-transfer'); // 19. Bank Transfer Funding
        Route::get('/wallet/card-funding', [WalletController::class, 'cardFunding'])->name('wallet.card-funding'); // 20. Card Funding
        Route::post('/wallet/card-funding', [WalletController::class, 'processCardFunding'])->name('wallet.card-funding.submit');
        Route::get('/wallet/withdraw', [WalletController::class, 'withdraw'])->name('wallet.withdraw'); // 21. Withdraw Money
        Route::post('/wallet/withdraw', [WalletController::class, 'processWithdraw'])->name('wallet.withdraw.submit');

        Route::get('/banking/accounts', [BankingController::class, 'accounts'])->name('banking.accounts'); // 22. Bank Account Management
        Route::post('/banking/accounts', [BankingController::class, 'storeAccount'])->name('banking.accounts.store');
        Route::delete('/banking/accounts/{id}', [BankingController::class, 'destroyAccount'])->name('banking.accounts.destroy');

        Route::get('/banking/transfer', [BankingController::class, 'transfer'])->name('banking.transfer'); // 23. Transfer Money
        Route::post('/banking/transfer/execute', [BankingController::class, 'executeTransfer'])->name('banking.transfer.execute');

        Route::get('/banking/ledgerpay-transfer', [BankingController::class, 'ledgerpayTransfer'])->name('banking.ledgerpay-transfer'); // 24. LedgerPay-to-LedgerPay Transfer
        Route::post('/banking/ledgerpay-transfer/execute', [BankingController::class, 'executeLedgerPayTransfer'])->name('banking.ledgerpay-transfer.execute');

        Route::get('/banking/beneficiaries', [BankingController::class, 'beneficiaries'])->name('banking.beneficiaries'); // 25. Beneficiaries
        Route::post('/banking/beneficiaries', [BankingController::class, 'storeBeneficiary'])->name('banking.beneficiaries.store');
        Route::delete('/banking/beneficiaries/{id}', [BankingController::class, 'destroyBeneficiary'])->name('banking.beneficiaries.destroy');

        Route::get('/banking/confirm', [BankingController::class, 'confirmationPage'])->name('banking.confirm'); // 26. Transaction Confirmation
        Route::get('/banking/receipt/{reference}', [BankingController::class, 'receipt'])->name('banking.receipt'); // 27. Transaction Receipt

        Route::get('/wallet/statements', [WalletController::class, 'statements'])->name('wallet.statements'); // 28. Wallet Statements
        Route::get('/wallet/statements/download', [WalletController::class, 'downloadStatement'])->name('wallet.statements.download');

        Route::get('/wallet/limits', [WalletController::class, 'limits'])->name('wallet.limits'); // 29. Transaction Limits

        // Section D: Airtime and Data (Pages 30 - 37)
        Route::get('/services/airtime', [AirtimeDataController::class, 'airtimeDashboard'])->name('services.airtime'); // 30. Airtime Dashboard
        Route::get('/services/airtime/buy', [AirtimeDataController::class, 'buyAirtime'])->name('services.airtime.buy'); // 31. Buy Airtime
        Route::post('/services/airtime/confirm', [AirtimeDataController::class, 'confirmAirtime'])->name('services.airtime.confirm'); // 35. Airtime Confirmation
        Route::post('/services/airtime/process', [AirtimeDataController::class, 'processAirtime'])->name('services.airtime.process');
        Route::get('/services/airtime/receipt/{reference}', [AirtimeDataController::class, 'airtimeReceipt'])->name('services.airtime-receipt'); // 36. Airtime Receipt

        Route::get('/services/data', [AirtimeDataController::class, 'dataDashboard'])->name('services.data'); // 32. Data Dashboard
        Route::get('/services/data/buy', [AirtimeDataController::class, 'buyData'])->name('services.data.buy'); // 33. Buy Data
        Route::get('/services/data/details/{planId}', [AirtimeDataController::class, 'dataPlanDetails'])->name('services.data.details'); // 34. Data Plan Details
        Route::post('/services/data/confirm', [AirtimeDataController::class, 'confirmData'])->name('services.data.confirm');
        Route::post('/services/data/process', [AirtimeDataController::class, 'processData'])->name('services.data.process');

        Route::get('/services/saved-phones', [AirtimeDataController::class, 'savedPhones'])->name('services.saved-phones'); // 37. Saved Phone Numbers
        Route::post('/services/saved-phones', [AirtimeDataController::class, 'storeSavedPhone'])->name('services.saved-phones.store');
        Route::delete('/services/saved-phones/{id}', [AirtimeDataController::class, 'destroySavedPhone'])->name('services.saved-phones.destroy');

        // Section E: Electricity and Cable TV (Pages 38 - 46)
        Route::get('/services/electricity', [BillsController::class, 'electricityDashboard'])->name('services.electricity'); // 38. Electricity Dashboard
        Route::get('/services/electricity/pay', [BillsController::class, 'electricityPayment'])->name('services.electricity.pay'); // 39. Electricity Payment
        Route::match(['get', 'post'], '/services/electricity/verify', [BillsController::class, 'meterVerification'])->name('services.electricity.verify'); // 40. Meter Verification
        Route::post('/services/electricity/process', [BillsController::class, 'processElectricity'])->name('services.electricity.process');
        Route::get('/services/electricity/receipt/{reference}', [BillsController::class, 'electricityReceipt'])->name('services.electricity-receipt'); // 41. Electricity Receipt

        Route::get('/services/cable', [BillsController::class, 'cableTvDashboard'])->name('services.cable'); // 42. Cable TV Dashboard
        Route::get('/services/cable/subscribe', [BillsController::class, 'tvSubscription'])->name('services.cable.subscribe'); // 43. TV Subscription
        Route::match(['get', 'post'], '/services/cable/verify', [BillsController::class, 'decoderVerification'])->name('services.cable.verify'); // 44. Decoder Verification
        Route::match(['get', 'post'], '/services/cable/confirm', [BillsController::class, 'cableTvConfirmation'])->name('services.cable.confirm'); // 45. Cable TV Confirmation
        Route::post('/services/cable/process', [BillsController::class, 'processCable'])->name('services.cable.process');
        Route::get('/services/cable/receipt/{reference}', [BillsController::class, 'cableTvReceipt'])->name('services.cable-receipt'); // 46. Cable TV Receipt

        // Section F: Social Boost (Pages 47 - 56)
        Route::prefix('social-boost')->group(function () {
            Route::get('/', [SocialBoostController::class, 'dashboard'])->name('social.dashboard'); // 47. Social Boost Dashboard
            Route::get('/platforms', [SocialBoostController::class, 'platforms'])->name('social.platforms'); // 48. Social Platforms
            Route::get('/catalogue', [SocialBoostController::class, 'catalogue'])->name('social.catalogue'); // 49. Service Catalogue
            Route::get('/service', [SocialBoostController::class, 'serviceDetails'])->name('social.service-details'); // 50. Service Details
            Route::get('/create', [SocialBoostController::class, 'createOrder'])->name('social.create-order'); // 51. Create Boost Order
            Route::post('/confirm', [SocialBoostController::class, 'orderConfirm'])->name('social.order-confirm'); // 52. Order Confirmation
            Route::post('/process', [SocialBoostController::class, 'processOrder'])->name('social.process-order');
            Route::get('/tracking/{orderRef}', [SocialBoostController::class, 'orderTracking'])->name('social.tracking'); // 53. Boost Order Tracking
            Route::get('/history', [SocialBoostController::class, 'orderHistory'])->name('social.order-history'); // 54. Boost Order History
            Route::get('/wallet', [SocialBoostController::class, 'socialWallet'])->name('social.wallet'); // 55. Social Boost Wallet
            Route::get('/support', [SocialBoostController::class, 'support'])->name('social.support'); // 56. Social Boost Support
            Route::post('/support', [SocialBoostController::class, 'submitSupport'])->name('social.support.submit');
        });

        // Section G: Virtual Cards (Pages 57 - 67)
        Route::prefix('cards')->group(function () {
            Route::get('/', [VirtualCardsController::class, 'dashboard'])->name('cards.dashboard'); // 57. Dashboard
            Route::get('/create', [VirtualCardsController::class, 'create'])->name('cards.create'); // 58. Create Virtual Card
            Route::post('/create', [VirtualCardsController::class, 'store'])->name('cards.store');
            Route::get('/manage', [VirtualCardsController::class, 'manage'])->name('cards.manage'); // 60. Card Management
            Route::get('/transactions/{id?}', [VirtualCardsController::class, 'transactions'])->name('cards.transactions'); // 65. Card Transactions
            Route::get('/{id}', [VirtualCardsController::class, 'details'])->name('cards.details'); // 59. Card Details
            Route::post('/{id}/reveal', [VirtualCardsController::class, 'reveal'])->name('cards.reveal'); // 61. View Card Details
            Route::get('/{id}/fund', [VirtualCardsController::class, 'fund'])->name('cards.fund'); // 62. Fund Virtual Card
            Route::post('/{id}/fund', [VirtualCardsController::class, 'processFund'])->name('cards.fund.process');
            Route::get('/{id}/withdraw', [VirtualCardsController::class, 'withdraw'])->name('cards.withdraw'); // 63. Withdraw Card Balance
            Route::post('/{id}/withdraw', [VirtualCardsController::class, 'processWithdraw'])->name('cards.withdraw.process');
            Route::post('/{id}/freeze', [VirtualCardsController::class, 'toggleFreeze'])->name('cards.freeze'); // 64. Freeze / Unfreeze
            Route::get('/{id}/settings', [VirtualCardsController::class, 'settings'])->name('cards.settings'); // 66. Card Settings
            Route::post('/{id}/settings', [VirtualCardsController::class, 'updateSettings'])->name('cards.settings.update');
            Route::get('/{id}/terminate', [VirtualCardsController::class, 'terminate'])->name('cards.terminate'); // 67. Card Termination
            Route::post('/{id}/terminate', [VirtualCardsController::class, 'confirmTerminate'])->name('cards.terminate.confirm');
        });

        // Section H: Virtual Phone Numbers (Pages 68 - 78)
        Route::prefix('numbers')->group(function () {
            Route::get('/', [VirtualNumbersController::class, 'dashboard'])->name('numbers.dashboard'); // 68. Numbers Dashboard
            Route::get('/browse', [VirtualNumbersController::class, 'browse'])->name('numbers.browse'); // 69. Browse Numbers
            Route::get('/country/{code?}', [VirtualNumbersController::class, 'country'])->name('numbers.country'); // 70. Select Country
            Route::get('/service', [VirtualNumbersController::class, 'service'])->name('numbers.service'); // 71. Select Number / Service
            Route::get('/details', [VirtualNumbersController::class, 'details'])->name('numbers.details'); // 72. Number Details
            Route::match(['get', 'post'], '/confirm', [VirtualNumbersController::class, 'confirmPurchase'])->name('numbers.confirm'); // 73. Purchase Number
            Route::post('/process', [VirtualNumbersController::class, 'processPurchase'])->name('numbers.process');
            Route::get('/inbox/{id?}', [VirtualNumbersController::class, 'inbox'])->name('numbers.inbox'); // 74. SMS Inbox
            Route::post('/inbox/{id}/simulate', [VirtualNumbersController::class, 'simulateMessage'])->name('numbers.simulate');
            Route::get('/active', [VirtualNumbersController::class, 'active'])->name('numbers.active'); // 75. Active Numbers
            Route::get('/renew/{id}', [VirtualNumbersController::class, 'renew'])->name('numbers.renew'); // 76. Number Renewal
            Route::post('/renew/{id}', [VirtualNumbersController::class, 'processRenew'])->name('numbers.renew.process');
            Route::get('/history', [VirtualNumbersController::class, 'history'])->name('numbers.history'); // 77. Number History
            Route::get('/manage/{id}', [VirtualNumbersController::class, 'manage'])->name('numbers.manage'); // 78. Number Management
            Route::post('/manage/{id}/autorenew', [VirtualNumbersController::class, 'toggleAutoRenew'])->name('numbers.autorenew');
            Route::post('/manage/{id}/release', [VirtualNumbersController::class, 'releaseNumber'])->name('numbers.release');
        });

        // Section I: Future Digital Products Framework (Pages 79 - 84)
        Route::prefix('products-hub')->group(function () {
            Route::get('/', [DigitalProductsController::class, 'explore'])->name('products.explore'); // 79. Explore Products
            Route::get('/categories/{category?}', [DigitalProductsController::class, 'categories'])->name('products.categories'); // 80. Product Categories
            Route::get('/coming-soon', [DigitalProductsController::class, 'comingSoon'])->name('products.coming-soon'); // 82. Coming Soon
            Route::post('/waitlist/{slug}', [DigitalProductsController::class, 'joinWaitlist'])->name('products.waitlist');
            Route::get('/history', [DigitalProductsController::class, 'history'])->name('products.history'); // 84. Product Order History
            Route::get('/receipt/{orderRef}', [DigitalProductsController::class, 'orderReceipt'])->name('products.receipt');
            Route::get('/item/{slug}', [DigitalProductsController::class, 'details'])->name('products.details'); // 81. Product Details
            Route::match(['get', 'post'], '/item/{slug}/confirm', [DigitalProductsController::class, 'confirmPurchase'])->name('products.confirm'); // 83. Purchase Confirmation
            Route::post('/item/{slug}/process', [DigitalProductsController::class, 'processPurchase'])->name('products.process');
        });

        // Section J: Transaction Management (Pages 85 - 91)
        Route::prefix('transactions')->group(function () {
            Route::get('/', [TransactionManagementController::class, 'index'])->name('transactions.index'); // 85. All Transactions, 87. Filters
            Route::get('/pending', [TransactionManagementController::class, 'pending'])->name('transactions.pending'); // 88. Pending Transactions
            Route::post('/pending/{reference}/recheck', [TransactionManagementController::class, 'recheckPending'])->name('transactions.pending.recheck');
            Route::get('/failed', [TransactionManagementController::class, 'failed'])->name('transactions.failed'); // 89. Failed Transactions
            Route::get('/refunds', [TransactionManagementController::class, 'refunds'])->name('transactions.refunds'); // 90. Refunds & Reversals
            Route::get('/download', [TransactionManagementController::class, 'downloadView'])->name('transactions.download'); // 91. Download Transactions
            Route::get('/export/csv', [TransactionManagementController::class, 'exportCsv'])->name('transactions.export.csv');
            Route::get('/{reference}', [TransactionManagementController::class, 'show'])->name('transactions.show'); // 86. Transaction Details
        });

        // Section K: Rewards and Promotions (Pages 92 - 97)
        Route::prefix('rewards')->group(function () {
            Route::get('/', [RewardsController::class, 'dashboard'])->name('rewards.dashboard'); // 92. Rewards Dashboard
            Route::get('/referral', [RewardsController::class, 'referral'])->name('rewards.referral'); // 93. Referral Programme
            Route::get('/referrals', [RewardsController::class, 'referrals'])->name('rewards.referrals'); // 94. Referral History
            Route::get('/promo-codes', [RewardsController::class, 'promoCodes'])->name('rewards.promo-codes'); // 95. Promo Codes
            Route::post('/promo-codes/redeem', [RewardsController::class, 'redeemPromo'])->name('rewards.promo-codes.redeem');
            Route::get('/offers', [RewardsController::class, 'offers'])->name('rewards.offers'); // 96. Offers
            Route::get('/history', [RewardsController::class, 'history'])->name('rewards.history'); // 97. Rewards History
        });

        // Section L: Profile and Account Settings (Pages 98 - 110)
        Route::prefix('settings')->group(function () {
            Route::get('/profile', [UserSettingsController::class, 'profile'])->name('settings.profile'); // 98. My Profile
            Route::get('/profile/edit', [UserSettingsController::class, 'editProfile'])->name('settings.profile.edit'); // 99. Edit Profile
            Route::post('/profile/edit', [UserSettingsController::class, 'updateProfile'])->name('settings.profile.update');
            Route::get('/verification', [UserSettingsController::class, 'verification'])->name('settings.verification'); // 100. Personal Verification
            Route::get('/security', [UserSettingsController::class, 'security'])->name('settings.security'); // 101. Security Settings
            Route::match(['get', 'post'], '/password', [UserSettingsController::class, 'changePassword'])->name('settings.password'); // 102. Change Password
            Route::match(['get', 'post'], '/pin', [UserSettingsController::class, 'transactionPin'])->name('settings.pin'); // 103. Transaction PIN
            Route::match(['get', 'post'], '/biometrics', [UserSettingsController::class, 'biometricSettings'])->name('settings.biometrics'); // 104. Biometrics
            Route::match(['get', 'post'], '/notifications', [UserSettingsController::class, 'notificationPreferences'])->name('settings.notifications'); // 105. Notification Preferences
            Route::match(['get', 'post'], '/privacy', [UserSettingsController::class, 'privacySettings'])->name('settings.privacy'); // 106. Privacy Settings
            Route::match(['get', 'post'], '/region', [UserSettingsController::class, 'languageRegion'])->name('settings.region'); // 107. Language and Region
            Route::get('/linked-accounts', [UserSettingsController::class, 'linkedAccounts'])->name('settings.linked-accounts'); // 108. Linked Accounts
            Route::get('/limits', [UserSettingsController::class, 'accountLimits'])->name('settings.limits'); // 109. Account Limits
            Route::match(['get', 'post'], '/deactivate', [UserSettingsController::class, 'deactivation'])->name('settings.deactivate'); // 110. Account Deactivation
        });

        // Section M: Help and Customer Support (Pages 111 - 119)
        Route::prefix('support')->group(function () {
            Route::get('/', [SupportDeskController::class, 'helpCenter'])->name('support.help'); // 111. Help Center
            Route::get('/faqs', [SupportDeskController::class, 'faqs'])->name('support.faqs'); // 112. FAQs
            Route::get('/contact', [SupportDeskController::class, 'contact'])->name('support.contact'); // 113. Contact Support
            Route::get('/ticket/create', [SupportDeskController::class, 'createTicket'])->name('support.ticket'); // 114. Create Support Ticket
            Route::post('/ticket/create', [SupportDeskController::class, 'submitTicket'])->name('support.ticket.submit');
            Route::get('/tickets', [SupportDeskController::class, 'myTickets'])->name('support.tickets'); // 115. My Support Tickets
            Route::get('/ticket/{ticketNumber}', [SupportDeskController::class, 'ticketDetails'])->name('support.ticket.show'); // 116. Ticket Details
            Route::get('/dispute', [SupportDeskController::class, 'reportDispute'])->name('support.dispute'); // 117. Report Transaction Problem
            Route::match(['get', 'post'], '/security-report', [SupportDeskController::class, 'securityReport'])->name('support.security-report'); // 118. Security Report
            Route::get('/status', [SupportDeskController::class, 'serviceStatus'])->name('support.status'); // 119. Service Status
        });

        // Section A: Profile & Security (Pages 7 - 11)
        Route::get('/complete-profile', [ProfileController::class, 'showProfile'])->name('complete-profile');
        Route::post('/complete-profile', [ProfileController::class, 'updateProfile'])->name('complete-profile.submit');
        Route::get('/kyc', [KycController::class, 'showKyc'])->name('kyc');
        Route::post('/kyc', [KycController::class, 'submitKyc'])->name('kyc.submit');
        Route::get('/kyc/result', [KycController::class, 'showKycResult'])->name('kyc.result');
        Route::get('/security/2fa', [SecurityController::class, 'show2fa'])->name('2fa');
        Route::post('/security/2fa', [SecurityController::class, 'update2fa'])->name('2fa.update');
        Route::get('/security/sessions', [SecurityController::class, 'showSessions'])->name('sessions');
        Route::post('/security/sessions/revoke', [SecurityController::class, 'destroyOtherSessions'])->name('sessions.revoke');
    });
});

// Top-level shortcuts
Route::get('/login', fn() => redirect()->route('app.login'))->name('login');
Route::get('/register', fn() => redirect()->route('app.register'))->name('register');

// Web Database Migration Endpoints (No CLI required)
Route::match(['get', 'post'], '/migrate', [MigrationController::class, 'run'])->name('system.migrate');
Route::match(['get', 'post'], '/system/migrate', [MigrationController::class, 'run']);
