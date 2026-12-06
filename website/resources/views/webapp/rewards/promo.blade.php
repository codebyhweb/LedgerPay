@extends('layouts.webapp')

@section('title', 'Promo Codes - LedgerPay')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.rewards.dashboard') }}" class="hover:text-ledgerpay-navy">Rewards</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Promo Codes</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Promo Codes & Vouchers</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Redeem official LedgerPay promotional codes to unlock instant wallet balance and discounts.</p>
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
        <a href="{{ route('app.rewards.promo-codes') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-ledgerpay-navy text-white shadow-sm">
            Promo Codes
        </a>
        <a href="{{ route('app.rewards.offers') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Special Offers
        </a>
        <a href="{{ route('app.rewards.history') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Rewards Ledger
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-ledgerpay-mint/30 border border-ledgerpay-evergreen/30 text-ledgerpay-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-ledgerpay-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-ledgerpay-error text-sm font-medium flex items-center gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Redemption Input Card (Page 95: Promo Codes) -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy">
                <i data-lucide="tag" class="w-6 h-6 text-ledgerpay-evergreen"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold font-sora text-ledgerpay-navy">Redeem a Promo Code</h2>
                <p class="text-xs text-ledgerpay-steel">Enter an active promotional voucher code to credit your account.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('app.rewards.promo-codes.redeem') }}" class="flex flex-col sm:flex-row gap-3">
            @csrf
            <div class="relative flex-1">
                <i data-lucide="key" class="w-4 h-4 absolute left-3.5 top-3.5 text-ledgerpay-steel"></i>
                <input type="text" id="promoInput" name="code" required placeholder="e.g. PAYTREL500, BOOST20" class="w-full pl-10 pr-4 py-3 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm font-mono uppercase tracking-wider">
            </div>
            <button type="submit" class="px-6 py-3 rounded-xl bg-ledgerpay-navy text-white text-sm font-bold hover:bg-ledgerpay-navy700 transition shadow-sm shrink-0 flex items-center justify-center gap-2">
                <span>Apply Code</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-ledgerpay-mint"></i>
            </button>
        </form>
    </div>

    <!-- Available Promo Codes Grid -->
    <div>
        <h2 class="text-base font-bold font-sora text-ledgerpay-navy mb-4">Available Community Codes</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($promos as $promo)
            <div class="bg-white rounded-2xl border border-ledgerpay-fog p-5 shadow-sm flex flex-col justify-between hover:border-ledgerpay-evergreen/40 transition">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="px-3 py-1 rounded-xl bg-ledgerpay-mist text-ledgerpay-navy font-mono font-bold text-xs tracking-wider border border-ledgerpay-fog">
                            {{ $promo['code'] }}
                        </span>
                        <span class="text-xs font-bold text-ledgerpay-evergreen">
                            {{ $promo['bonus'] }}
                        </span>
                    </div>
                    <p class="text-xs text-ledgerpay-steel mt-2 leading-relaxed">{{ $promo['desc'] }}</p>
                </div>

                <div class="mt-4 pt-3 border-t border-ledgerpay-cloud flex items-center justify-between">
                    <span class="text-[11px] text-ledgerpay-steel">Expires: {{ $promo['expires'] }}</span>
                    <button onclick="document.getElementById('promoInput').value = '{{ $promo['code'] }}'; window.scrollTo({top: 0, behavior: 'smooth'});" class="text-xs font-bold text-ledgerpay-navy hover:text-ledgerpay-evergreen flex items-center gap-1">
                        <span>Use this</span>
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
