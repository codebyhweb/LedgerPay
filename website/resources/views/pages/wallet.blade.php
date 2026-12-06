@extends('layouts.app')

@section('title', 'LedgerPay Wallet — Everyday Balance & Financial Control')
@section('meta_description', 'Everything about the LedgerPay Wallet: dedicated virtual account numbers, instant funding, downloadable receipts, and multi-tier transaction limits.')

@section('content')
    <!-- Header -->
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Product Deep-Dive</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    LedgerPay Wallet: Your money, completely transparent.
                </h1>
                <p class="text-lg text-ledgerpay-fog leading-relaxed">
                    Designed to eliminate the clutter of legacy mobile banking. Store, monitor, and move your everyday naira with instant visibility and bank-grade security.
                </p>
            </div>
        </div>
    </section>

    <!-- Detailed Features -->
    <section class="py-20 sm:py-24 bg-white border-b border-ledgerpay-cloud">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Key Functionality</span>
                    <h2 class="text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                        Built for instant top-ups and effortless withdrawals
                    </h2>
                    <p class="text-base text-ledgerpay-slate leading-relaxed">
                        Every verified LedgerPay user receives an automated, dedicated Nigerian virtual bank account number powered by our licensed settlement banking partners.
                    </p>

                    <div class="space-y-4">
                        <div class="p-4 bg-ledgerpay-mist rounded-2xl border border-ledgerpay-cloud">
                            <h4 class="font-bold text-ledgerpay-navy text-sm">Instant Wallet Funding</h4>
                            <p class="text-xs text-ledgerpay-slate mt-1">Send a transfer from GTBank, Zenith, Kuda, OPay, or any bank app directly to your LedgerPay account number. Funds reflect in seconds.</p>
                        </div>
                        <div class="p-4 bg-ledgerpay-mist rounded-2xl border border-ledgerpay-cloud">
                            <h4 class="font-bold text-ledgerpay-navy text-sm">Fast Bank Withdrawals</h4>
                            <p class="text-xs text-ledgerpay-slate mt-1">Need your money in another bank? Move funds back to any commercial account instantly via direct NIP pipelines.</p>
                        </div>
                        <div class="p-4 bg-ledgerpay-mist rounded-2xl border border-ledgerpay-cloud">
                            <h4 class="font-bold text-ledgerpay-navy text-sm">Auditable Statement Export</h4>
                            <p class="text-xs text-ledgerpay-slate mt-1">Export PDF or Excel statements for visa applications, tax records, or personal accounting in two taps.</p>
                        </div>
                    </div>
                </div>

                <!-- Wallet Visual Card -->
                <div class="bg-ledgerpay-navy text-white p-8 sm:p-10 rounded-3xl border border-ledgerpay-navy700 shadow-xl space-y-6">
                    <div class="flex justify-between items-center pb-6 border-b border-ledgerpay-navy700">
                        <span class="text-xs text-ledgerpay-mint uppercase font-bold tracking-wider">Account Specifications</span>
                        <span class="text-xs bg-ledgerpay-navy700 text-ledgerpay-mint px-3 py-1 rounded-full font-mono">Tier-1 Verified</span>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <div class="text-xs text-ledgerpay-fog">Wallet Balance:</div>
                            <div class="text-3xl font-bold font-sora text-white">₦124,500.00</div>
                        </div>

                        <div class="p-4 bg-ledgerpay-navy700 rounded-xl space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-ledgerpay-fog">Account Number:</span>
                                <span class="font-bold font-mono text-ledgerpay-mint">803 555 0142</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-ledgerpay-fog">Settlement Partner:</span>
                                <span class="font-semibold text-white">Providus Bank</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-ledgerpay-fog">Single Transfer Limit:</span>
                                <span class="font-semibold text-white">₦50,000.00 (Tier 1)</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-ledgerpay-fog">Cumulative Daily Limit:</span>
                                <span class="font-semibold text-white">₦200,000.00 (Tier 1)</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('download') }}" class="w-full text-center block py-3 rounded-full bg-ledgerpay-mint text-ledgerpay-navy font-bold text-sm hover:bg-emerald-200 transition font-sora">
                        Open a LedgerPay Wallet &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Account Verification Tiers -->
    <section class="py-20 sm:py-24 bg-ledgerpay-mist">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Compliance Tiers</span>
                <h2 class="text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-2 mb-4">
                    Account limits designed for safety and regulatory compliance
                </h2>
                <p class="text-sm text-ledgerpay-slate">
                    In adherence to Nigerian regulatory anti-money laundering (AML) and KYC frameworks, account limits are strictly tiered.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-ledgerpay-cloud">
                    <span class="text-xs font-mono font-bold text-ledgerpay-evergreen uppercase">Tier 1 • Basic</span>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mt-2 mb-3">₦200,000 Daily Limit</h3>
                    <p class="text-xs text-ledgerpay-slate leading-relaxed mb-4">Requirements: Valid phone number and legal name. Perfect for daily airtime, small transfers, and bills.</p>
                    <div class="text-xs text-ledgerpay-steel">Max Wallet Balance: ₦300,000</div>
                </div>

                <div class="bg-white p-6 rounded-2xl border-2 border-ledgerpay-evergreen relative">
                    <span class="absolute top-4 right-4 bg-ledgerpay-successBg text-ledgerpay-evergreen text-[10px] font-bold px-2 py-0.5 rounded-full">Recommended</span>
                    <span class="text-xs font-mono font-bold text-ledgerpay-evergreen uppercase">Tier 2 • Standard</span>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mt-2 mb-3">₦1,000,000 Daily Limit</h3>
                    <p class="text-xs text-ledgerpay-slate leading-relaxed mb-4">Requirements: BVN and NIN verification. Designed for everyday lifestyle and household utility payments.</p>
                    <div class="text-xs text-ledgerpay-steel">Max Wallet Balance: ₦500,000</div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-ledgerpay-cloud">
                    <span class="text-xs font-mono font-bold text-ledgerpay-evergreen uppercase">Tier 3 • Enhanced</span>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mt-2 mb-3">₦5,000,000+ Daily Limit</h3>
                    <p class="text-xs text-ledgerpay-slate leading-relaxed mb-4">Requirements: Government ID, BVN/NIN, and verified proof of address. Designed for power users and merchants.</p>
                    <div class="text-xs text-ledgerpay-steel">Max Wallet Balance: Unlimited</div>
                </div>
            </div>
        </div>
    </section>
@endsection
