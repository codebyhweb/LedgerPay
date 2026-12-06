@extends('layouts.webapp')

@section('title', 'Special Offers - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.rewards.dashboard') }}" class="hover:text-ledgerpay-navy">Rewards</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Special Offers</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Special Offers & Deals</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Explore active promotions, partner cashbacks and discounts across LedgerPay products.</p>
        </div>
    </div>

    <!-- Sub-Tabs Navigation -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-ledgerpay-cloud scrollbar-none text-sm">
        <a href="{{ route('app.rewards.dashboard') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Overview
        </a>
        <a href="{{ route('app.rewards.referral') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Referral Programme
        </a>
        <a href="{{ route('app.rewards.referrals') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Referral History
        </a>
        <a href="{{ route('app.rewards.promo-codes') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Promo Codes
        </a>
        <a href="{{ route('app.rewards.offers') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-ledgerpay-navy text-white shadow-sm">
            Special Offers
        </a>
        <a href="{{ route('app.rewards.history') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Rewards Ledger
        </a>
    </div>

    <!-- Offers Grid (Page 96: Offers) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($offers as $offer)
        <div class="bg-white rounded-3xl border border-ledgerpay-fog p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-ledgerpay-mist text-ledgerpay-navy">
                        {{ $offer['tag'] }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800">
                        {{ $offer['benefit'] }}
                    </span>
                </div>
                <h2 class="text-xl font-bold font-sora text-ledgerpay-navy">{{ $offer['title'] }}</h2>
                <p class="text-sm text-ledgerpay-steel mt-2 leading-relaxed">{{ $offer['desc'] }}</p>
            </div>

            <div class="mt-6 pt-4 border-t border-ledgerpay-cloud flex items-center justify-between">
                <span class="text-xs text-ledgerpay-steel font-medium">Valid until end of month</span>
                <a href="{{ route($offer['route']) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition">
                    <span>{{ $offer['cta'] }}</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
