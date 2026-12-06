@extends('layouts.app')

@section('title', 'Bill Payments — Airtime, Data, Power & Cable TV | LedgerPay')
@section('meta_description', 'Pay your everyday bills in seconds with zero hidden charges. Instant electricity tokens, automated airtime recharges, and cable TV renewals across all Nigerian networks.')

@section('content')
    <!-- Header -->
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Bill Payments</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    Everyday utility and lifestyle bills, settled in seconds.
                </h1>
                <p class="text-lg text-ledgerpay-fog leading-relaxed">
                    Say goodbye to delayed tokens and missing recharges. Pay power, airtime, data, and cable TV with instant token delivery and verified receipts.
                </p>
            </div>
        </div>
    </section>

    <!-- Services Detailed Breakdown -->
    <section class="py-20 sm:py-24 bg-white border-b border-ledgerpay-cloud">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Airtime & Data -->
                <div class="bg-ledgerpay-mist p-8 rounded-3xl border border-ledgerpay-cloud flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center mb-6">
                            <i data-lucide="smartphone" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-3">Airtime & Data</h3>
                        <p class="text-sm text-ledgerpay-slate leading-relaxed mb-4">
                            Instant top-ups across MTN, Airtel, Glo, and 9mobile. Select from direct data plans, SME bundles, and voice packages with up to 3% cash rebate.
                        </p>
                    </div>
                    <div class="text-xs font-semibold text-ledgerpay-evergreen pt-4 border-t border-ledgerpay-cloud">
                        Supported: MTN • Airtel • Glo • 9mobile
                    </div>
                </div>

                <!-- Electricity Power -->
                <div class="bg-ledgerpay-mist p-8 rounded-3xl border border-ledgerpay-cloud flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center mb-6">
                            <i data-lucide="zap" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-3">Electricity Tokens</h3>
                        <p class="text-sm text-ledgerpay-slate leading-relaxed mb-4">
                            Buy prepaid meter tokens or settle postpaid bills across all 11 Nigerian electricity distribution companies (DISCOs). Tokens display immediately on-screen and via SMS.
                        </p>
                    </div>
                    <div class="text-xs font-semibold text-ledgerpay-evergreen pt-4 border-t border-ledgerpay-cloud">
                        All 11 DISCOs supported nationwide
                    </div>
                </div>

                <!-- Cable TV -->
                <div class="bg-ledgerpay-mist p-8 rounded-3xl border border-ledgerpay-cloud flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center mb-6">
                            <i data-lucide="tv" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-3">Cable TV Renewals</h3>
                        <p class="text-sm text-ledgerpay-slate leading-relaxed mb-4">
                            Renew DStv, GOtv, and StarTimes packages. Smartcard names and current bouquet details are validated automatically before you confirm payment.
                        </p>
                    </div>
                    <div class="text-xs font-semibold text-ledgerpay-evergreen pt-4 border-t border-ledgerpay-cloud">
                        Instant smartcard reactivation
                    </div>
                </div>

                <!-- Internet & Broadband -->
                <div class="bg-ledgerpay-mist p-8 rounded-3xl border border-ledgerpay-cloud flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center mb-6">
                            <i data-lucide="wifi" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-3">Internet & Fiber</h3>
                        <p class="text-sm text-ledgerpay-slate leading-relaxed mb-4">
                            Recharge Spectranet, Smile, Swift Networks, and fiber broadband subscriptions with zero convenience surcharge.
                        </p>
                    </div>
                    <div class="text-xs font-semibold text-ledgerpay-evergreen pt-4 border-t border-ledgerpay-cloud">
                        Direct API biller integration
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Supported Electricity Providers (DISCOs) Grid -->
    <section class="py-20 sm:py-24 bg-ledgerpay-mist">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Nationwide Coverage</span>
                <h2 class="text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-2 mb-4">
                    Supported electricity distribution companies
                </h2>
                <p class="text-sm text-ledgerpay-slate">
                    Whether you live in Lagos, Abuja, Port Harcourt, or Kano, LedgerPay directly integrates with your regional DISCO for instant meter token vending:
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 text-sm font-semibold text-ledgerpay-navy">
                <div class="p-4 bg-white rounded-xl border border-ledgerpay-cloud flex items-center gap-3">
                    <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen shrink-0"></i> Ikeja Electric (IKEDC)
                </div>
                <div class="p-4 bg-white rounded-xl border border-ledgerpay-cloud flex items-center gap-3">
                    <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen shrink-0"></i> Eko Electricity (EKEDC)
                </div>
                <div class="p-4 bg-white rounded-xl border border-ledgerpay-cloud flex items-center gap-3">
                    <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen shrink-0"></i> Abuja Electricity (AEDC)
                </div>
                <div class="p-4 bg-white rounded-xl border border-ledgerpay-cloud flex items-center gap-3">
                    <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen shrink-0"></i> Ibadan Electricity (IBEDC)
                </div>
                <div class="p-4 bg-white rounded-xl border border-ledgerpay-cloud flex items-center gap-3">
                    <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen shrink-0"></i> Kano Electricity (KEDCO)
                </div>
                <div class="p-4 bg-white rounded-xl border border-ledgerpay-cloud flex items-center gap-3">
                    <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen shrink-0"></i> Port Harcourt (PHED)
                </div>
                <div class="p-4 bg-white rounded-xl border border-ledgerpay-cloud flex items-center gap-3">
                    <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen shrink-0"></i> Enugu Electricity (EEDC)
                </div>
                <div class="p-4 bg-white rounded-xl border border-ledgerpay-cloud flex items-center gap-3">
                    <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen shrink-0"></i> Benin Electricity (BEDC)
                </div>
            </div>
        </div>
    </section>

    <!-- Payment Process & Receipts -->
    <section class="py-20 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Transparency in Action</span>
                <h2 class="text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-2 mb-4">
                    Saved meters and instant token retrieval
                </h2>
                <p class="text-sm text-ledgerpay-slate">
                    Never lose a power token again. Your meter numbers are securely memorized, and past token digits are archived in your payment history forever.
                </p>
            </div>

            <div class="bg-ledgerpay-navy text-white p-8 sm:p-12 rounded-3xl flex flex-col md:flex-row items-center justify-between gap-8">
                <div>
                    <h3 class="text-2xl font-bold font-sora mb-2">Ready to simplify your monthly utility payments?</h3>
                    <p class="text-sm text-ledgerpay-fog">Join thousands enjoying calm, transparent everyday payments.</p>
                </div>
                <a href="{{ route('download') }}" class="px-7 py-3.5 rounded-full font-bold bg-ledgerpay-mint text-ledgerpay-navy hover:bg-emerald-200 transition font-sora shrink-0 flex items-center gap-2">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Download App &rarr;
                </a>
            </div>
        </div>
    </section>
@endsection
