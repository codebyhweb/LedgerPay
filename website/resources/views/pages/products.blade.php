@extends('layouts.app')

@section('title', 'Our Products — The LedgerPay Ecosystem')
@section('meta_description', 'Explore the LedgerPay product suite: LedgerPay Wallet, Instant Bank Transfers, and Everyday Bill Payments including Airtime, Data, Electricity, and Cable TV.')

@section('content')
    <!-- Hero Header -->
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Product Suite</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    Designed for everyday money, built for complete peace of mind.
                </h1>
                <p class="text-lg text-ledgerpay-fog leading-relaxed">
                    Explore the core financial tools that keep your everyday payments calm, verifiable, and completely under your control.
                </p>
            </div>
        </div>
    </section>

    <!-- Core Products Section -->
    <section class="py-20 sm:py-24 bg-white border-b border-ledgerpay-cloud">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-16">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">The LedgerPay Ecosystem</span>
                <h2 class="text-3xl sm:text-4xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-2 mb-4">
                    Core financial services
                </h2>
                <p class="text-base text-ledgerpay-slate">
                    Instant settlement, verifiable transaction receipts, and zero guesswork on every payment.
                </p>
            </div>

            <div class="space-y-12">
                <!-- Product 1: LedgerPay Wallet -->
                <div class="bg-ledgerpay-mist rounded-3xl p-8 sm:p-12 border border-ledgerpay-cloud grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center">
                            <i data-lucide="wallet" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy">LedgerPay Wallet</h3>
                        <p class="text-base text-ledgerpay-slate leading-relaxed">
                            Your personal financial dashboard. Receive a dedicated virtual account number upon registration. Fund effortlessly from any Nigerian bank via mobile app, internet banking, or USSD.
                        </p>
                        <div class="flex flex-wrap gap-3 pt-2 text-xs font-semibold text-ledgerpay-evergreen">
                            <span class="bg-ledgerpay-successBg px-3 py-1.5 rounded-full">Dedicated Virtual Account</span>
                            <span class="bg-ledgerpay-successBg px-3 py-1.5 rounded-full">Real-time Balance Alerts</span>
                            <span class="bg-ledgerpay-successBg px-3 py-1.5 rounded-full">Downloadable Statements</span>
                        </div>
                        <div class="pt-4">
                            <a href="{{ route('products.wallet') }}" class="inline-flex items-center gap-2 text-sm font-bold text-ledgerpay-evergreen hover:underline">
                                Read full Wallet specifications &rarr;
                            </a>
                        </div>
                    </div>
                    <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-ledgerpay-cloud shadow-sm">
                        <div class="text-xs text-ledgerpay-steel uppercase font-bold tracking-wider mb-2">Wallet Summary Snapshot</div>
                        <div class="text-3xl font-bold font-sora text-ledgerpay-navy mb-4">₦124,500.00</div>
                        <div class="p-3 bg-ledgerpay-mist rounded-xl text-xs space-y-2">
                            <div class="flex justify-between">
                                <span class="text-ledgerpay-steel">Virtual Account:</span>
                                <span class="font-bold text-ledgerpay-navy">803 555 0142</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-ledgerpay-steel">Partner Bank:</span>
                                <span class="font-bold text-ledgerpay-navy">Providus Bank</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-ledgerpay-steel">Daily Limit:</span>
                                <span class="font-bold text-ledgerpay-evergreen">₦200,000.00 (Tier 1)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product 2: Money Transfers -->
                <div class="bg-ledgerpay-mist rounded-3xl p-8 sm:p-12 border border-ledgerpay-cloud grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center">
                            <i data-lucide="arrow-right-left" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy">Money Transfers</h3>
                        <p class="text-base text-ledgerpay-slate leading-relaxed">
                            Transfer money to any commercial bank, microfinance bank, or mobile money operator across Nigeria in 2 to 10 seconds. Enjoy saved beneficiary management, scheduled payouts, and cryptographically verified receipts.
                        </p>
                        <div class="flex flex-wrap gap-3 pt-2 text-xs font-semibold text-ledgerpay-evergreen">
                            <span class="bg-ledgerpay-successBg px-3 py-1.5 rounded-full">Instant NIP Settlement</span>
                            <span class="bg-ledgerpay-successBg px-3 py-1.5 rounded-full">Zero Reversal Anxiety</span>
                            <span class="bg-ledgerpay-successBg px-3 py-1.5 rounded-full">Saved Beneficiaries</span>
                        </div>
                        <div class="pt-4">
                            <a href="{{ route('products.transfers') }}" class="inline-flex items-center gap-2 text-sm font-bold text-ledgerpay-evergreen hover:underline">
                                Read full Transfer specifications &rarr;
                            </a>
                        </div>
                    </div>
                    <div class="lg:col-span-5 bg-ledgerpay-navy text-white p-6 rounded-2xl border border-ledgerpay-navy700 shadow-sm">
                        <div class="text-xs text-ledgerpay-mint uppercase font-bold tracking-wider mb-2">Live Transfer Speed</div>
                        <div class="text-4xl font-bold font-sora text-white mb-2">2.4 sec</div>
                        <p class="text-xs text-ledgerpay-fog">Average end-to-end settlement latency across all major Nigerian deposit money banks via NIP switch.</p>
                    </div>
                </div>

                <!-- Product 3: Bill Payments -->
                <div class="bg-ledgerpay-mist rounded-3xl p-8 sm:p-12 border border-ledgerpay-cloud grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center">
                            <i data-lucide="receipt" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy">Everyday Bill Payments</h3>
                        <p class="text-base text-ledgerpay-slate leading-relaxed">
                            One unified hub for all your recurring utility and lifestyle bills. Airtime recharge, mobile data bundles, electricity meter tokens, and cable television renewals with instant token delivery and cash rebates.
                        </p>
                        <div class="flex flex-wrap gap-3 pt-2 text-xs font-semibold text-ledgerpay-evergreen">
                            <span class="bg-ledgerpay-successBg px-3 py-1.5 rounded-full">All DISCOs Supported</span>
                            <span class="bg-ledgerpay-successBg px-3 py-1.5 rounded-full">MTN, Airtel, Glo, 9mobile</span>
                            <span class="bg-ledgerpay-successBg px-3 py-1.5 rounded-full">DStv, GOtv, StarTimes</span>
                        </div>
                        <div class="pt-4">
                            <a href="{{ route('products.bills') }}" class="inline-flex items-center gap-2 text-sm font-bold text-ledgerpay-evergreen hover:underline">
                                Read full Bill Payments specifications &rarr;
                            </a>
                        </div>
                    </div>
                    <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-ledgerpay-cloud shadow-sm space-y-3">
                        <div class="text-xs text-ledgerpay-steel uppercase font-bold tracking-wider">Electricity Token Preview</div>
                        <div class="p-3 bg-ledgerpay-successBg rounded-xl border border-ledgerpay-mint flex items-center justify-between">
                            <div>
                                <div class="text-xs text-emerald-900 font-semibold">IKEDC Prepaid Token:</div>
                                <div class="font-mono text-base font-bold text-ledgerpay-navy">4912-8801-4439-0192</div>
                            </div>
                            <span class="text-xs bg-white text-ledgerpay-evergreen px-2 py-1 rounded font-bold">Generated</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-16 sm:py-20 bg-ledgerpay-navy text-white text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl sm:text-4xl font-bold font-sora tracking-tight mb-4">
                Ready to experience calm financial services?
            </h2>
            <p class="text-base text-ledgerpay-fog max-w-2xl mx-auto mb-8">
                Download the LedgerPay app today and start enjoying effortless wallet management, lightning-fast transfers, and automated bill payments.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('download') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-full font-bold bg-ledgerpay-mint text-ledgerpay-navy hover:bg-emerald-200 transition font-sora text-sm shadow-md flex items-center justify-center gap-2">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Download LedgerPay App
                </a>
                <a href="{{ route('contact') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-full font-bold border border-ledgerpay-navy700 text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700 transition font-sora text-sm flex items-center justify-center gap-2">
                    <i data-lucide="help-circle" class="w-4 h-4"></i>
                    Speak to Support
                </a>
            </div>
        </div>
    </section>
@endsection
