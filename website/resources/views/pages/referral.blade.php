@extends('layouts.app')

@section('title', 'Referral Programme — LedgerPay')
@section('meta_description', 'Learn about the upcoming LedgerPay referral programme: reward mechanics, community incentives, and transparent eligibility rules.')

@section('content')
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Community & Growth</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    LedgerPay Referral Programme (Preview)
                </h1>
                <p class="text-lg text-ledgerpay-fog leading-relaxed">
                    We believe the best growth comes from satisfied customers sharing calm financial experiences with friends, family, and colleagues.
                </p>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-24 bg-white border-b border-ledgerpay-cloud">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Transparent Programme Status Notice -->
            <div class="p-6 rounded-2xl bg-ledgerpay-mist border-l-4 border-ledgerpay-evergreen">
                <h3 class="font-bold font-sora text-base text-ledgerpay-navy mb-1">Programme Activation Notice:</h3>
                <p class="text-sm text-ledgerpay-slate leading-relaxed">
                    The LedgerPay Referral Programme is currently in private testing and will be officially enabled for all verified accounts upon general public cohort availability. Specific referral cash rewards and airtime incentives will be accessible directly within your mobile app dashboard.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 bg-ledgerpay-mist rounded-2xl border border-ledgerpay-cloud">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold mb-4">01</div>
                    <h4 class="font-bold text-base font-sora text-ledgerpay-navy mb-2">Share Your Link</h4>
                    <p class="text-xs text-ledgerpay-slate leading-relaxed">
                        Each user will have a unique referral link and personal invite code generated in their profile.
                    </p>
                </div>

                <div class="p-6 bg-ledgerpay-mist rounded-2xl border border-ledgerpay-cloud">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold mb-4">02</div>
                    <h4 class="font-bold text-base font-sora text-ledgerpay-navy mb-2">Friend Verifies Tier 1</h4>
                    <p class="text-xs text-ledgerpay-slate leading-relaxed">
                        Your referral downloads LedgerPay and completes their basic identity verification and first transaction.
                    </p>
                </div>

                <div class="p-6 bg-ledgerpay-mist rounded-2xl border border-ledgerpay-cloud">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold mb-4">03</div>
                    <h4 class="font-bold text-base font-sora text-ledgerpay-navy mb-2">Instant Reward Credit</h4>
                    <p class="text-xs text-ledgerpay-slate leading-relaxed">
                        Bonus credits are added automatically to both your wallet balance and your referred friend’s wallet.
                    </p>
                </div>
            </div>

            <div class="text-center pt-6">
                <a href="{{ route('download') }}" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full font-bold bg-ledgerpay-navy text-white hover:bg-ledgerpay-navy700 transition font-sora text-sm shadow-md">
                    Download LedgerPay & Start Referring &rarr;
                </a>
            </div>
        </div>
    </section>
@endsection
