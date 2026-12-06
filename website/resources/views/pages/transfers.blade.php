@extends('layouts.app')

@section('title', 'Money Transfers — Instant NIP Bank Settlements | Paytrel')
@section('meta_description', 'Instant, reliable bank-to-bank transfers across Nigeria with verified receipts, zero phantom debits, and transparent fee disclosures.')

@section('content')
    <!-- Header -->
    <section class="bg-paytrel-navy text-white py-16 sm:py-24 border-b border-paytrel-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-paytrel-mint">Money Transfers</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    Bank transfers that deliver in seconds, without the anxiety.
                </h1>
                <p class="text-lg text-paytrel-fog leading-relaxed">
                    Direct integration with Nigerian Inter-Bank Settlement System (NIP) pipelines ensures your money moves seamlessly to any commercial bank, microfinance institution, or mobile money wallet.
                </p>
            </div>
        </div>
    </section>

    <!-- Key Transfer Capabilities -->
    <section class="py-20 sm:py-24 bg-white border-b border-paytrel-cloud">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-paytrel-mist p-8 rounded-3xl border border-paytrel-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-paytrel-navy text-paytrel-mint flex items-center justify-center mb-6">
                        <i data-lucide="zap" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-paytrel-navy mb-3">Sub-3 Second Delivery</h3>
                    <p class="text-sm text-paytrel-slate leading-relaxed">
                        High-throughput connection to the central banking switch delivers instantaneous credit notifications to your recipient’s phone.
                    </p>
                </div>

                <div class="bg-paytrel-mist p-8 rounded-3xl border border-paytrel-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-paytrel-navy text-paytrel-mint flex items-center justify-center mb-6">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-paytrel-navy mb-3">Smart Beneficiaries</h3>
                    <p class="text-sm text-paytrel-slate leading-relaxed">
                        Save trusted family, vendors, and friends with custom tags. Recipient account names are verified automatically before payment authorization.
                    </p>
                </div>

                <div class="bg-paytrel-mist p-8 rounded-3xl border border-paytrel-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-paytrel-navy text-paytrel-mint flex items-center justify-center mb-6">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-paytrel-navy mb-3">Zero Phantom Debits</h3>
                    <p class="text-sm text-paytrel-slate leading-relaxed">
                        If a destination bank's switch is experiencing downtime, Paytrel notifies you upfront and automatically reverses any unacknowledged debits instantly.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Transfer Confirmation & Limits -->
    <section class="py-20 sm:py-24 bg-paytrel-mist">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-paytrel-evergreen">Safety & Control</span>
                    <h2 class="text-3xl font-bold font-sora text-paytrel-navy tracking-tight mt-2 mb-4">
                        Know exactly what happens before you press send
                    </h2>
                    <p class="text-base text-paytrel-slate leading-relaxed mb-6">
                        Every transfer on Paytrel presents a pre-flight confirmation sheet displaying recipient name verification, bank destination, applicable statutory charges, and the exact debit amount.
                    </p>

                    <div class="space-y-4">
                        <div class="p-4 bg-white rounded-2xl border border-paytrel-cloud">
                            <h4 class="font-bold text-sm text-paytrel-navy">Failed Transaction Auto-Reversal</h4>
                            <p class="text-xs text-paytrel-slate mt-1">If the beneficiary switch does not acknowledge receipt within 30 seconds, our automated recovery engine initiates immediate fund release back to your wallet.</p>
                        </div>
                        <div class="p-4 bg-white rounded-2xl border border-paytrel-cloud">
                            <h4 class="font-bold text-sm text-paytrel-navy">Direct Dispute Resolution Desk</h4>
                            <p class="text-xs text-paytrel-slate mt-1">Need help with an unusual interbank delay? Our dedicated <a href="{{ route('report-issue') }}" class="text-paytrel-evergreen font-semibold underline">Dispute Portal</a> lets you query NIP session IDs directly.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-paytrel-cloud shadow-sm">
                    <h3 class="text-lg font-bold font-sora text-paytrel-navy mb-4">Transfer Limits by Tier</h3>
                    <div class="divide-y divide-paytrel-cloud text-sm">
                        <div class="py-3 flex justify-between">
                            <span class="text-paytrel-steel">Tier 1 (Basic):</span>
                            <span class="font-bold text-paytrel-navy">₦50,000 / transfer (₦200,000 daily)</span>
                        </div>
                        <div class="py-3 flex justify-between">
                            <span class="text-paytrel-steel">Tier 2 (BVN/NIN):</span>
                            <span class="font-bold text-paytrel-navy">₦200,000 / transfer (₦1,000,000 daily)</span>
                        </div>
                        <div class="py-3 flex justify-between">
                            <span class="text-paytrel-steel">Tier 3 (Verified ID):</span>
                            <span class="font-bold text-paytrel-navy">₦1,000,000+ / transfer (₦5,000,000+ daily)</span>
                        </div>
                        <div class="py-3 flex justify-between">
                            <span class="text-paytrel-steel">NIP Transfer Fee:</span>
                            <span class="font-bold text-paytrel-evergreen">₦10 - ₦25 (Flat transparent schedule)</span>
                        </div>
                    </div>
                    <div class="mt-6 text-center">
                        <a href="{{ route('fees') }}" class="text-xs font-semibold text-paytrel-evergreen hover:underline">
                            View full Fees and Limits schedule &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
