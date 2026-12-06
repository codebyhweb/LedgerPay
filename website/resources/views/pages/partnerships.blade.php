@extends('layouts.app')

@section('title', 'Partnerships & Enterprise Integrations — LedgerPay')
@section('meta_description', 'Partner with LedgerPay: Banking rails, payment switching, utility bill aggregation, and corporate API integration across Nigeria.')

@section('content')
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Strategic Alliances</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    Partnering for high-reliability financial infrastructure.
                </h1>
                <p class="text-lg text-ledgerpay-fog leading-relaxed">
                    We collaborate with licensed commercial banks, national switches, telecommunication networks, and utility distributors to build resilient everyday financial channels.
                </p>
            </div>
        </div>
    </section>

    <!-- Partnership Verticals -->
    <section class="py-20 sm:py-24 bg-white border-b border-ledgerpay-cloud">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center mb-4">
                        <i data-lucide="building-2" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-2">Banking & Settlement Partners</h3>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        We integrate with licensed commercial banks and deposit-taking institutions for custodial account management, virtual account generation, and NIP direct clearing.
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center mb-4">
                        <i data-lucide="zap" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-2">Utility & Biller Aggregators</h3>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        We work directly with DISCOs, telecom operators (MTN, Airtel, Glo, 9mobile), and cable television networks to eliminate middleman latency in token vending.
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center mb-4">
                        <i data-lucide="code" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-2">Enterprise & Merchant APIs</h3>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        High-volume platforms and businesses can leverage LedgerPay’s unified payout engine for automated salary disbursements, vendor settlements, and bulk recharges.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Partner Enquiry CTA -->
    <section class="py-20 sm:py-24 bg-ledgerpay-mist">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Get in Touch</span>
            <h2 class="text-3xl font-bold font-sora text-ledgerpay-navy">Discuss a Partnership with Our Executive Desk</h2>
            <p class="text-base text-ledgerpay-slate max-w-xl mx-auto">
                Whether you represent a regulated financial institution or a growing national biller, our corporate alliances team is ready to connect.
            </p>
            <div class="pt-2">
                <a href="mailto:partnerships@ledgerpay.example" class="inline-flex items-center justify-center px-8 py-4 rounded-full font-bold bg-ledgerpay-navy text-white hover:bg-ledgerpay-navy700 transition font-sora text-sm shadow-md">
                    Email partnerships@ledgerpay.example &rarr;
                </a>
            </div>
        </div>
    </section>
@endsection
