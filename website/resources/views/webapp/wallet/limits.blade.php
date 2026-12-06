@extends('layouts.webapp')

@section('title', 'Transaction Limits — LedgerPay')

@section('content')
    <div class="space-y-7 max-w-4xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">KYC & Compliance</span>
                <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                    Transaction Limits
                </h1>
                <p class="text-xs text-ledgerpay-steel mt-0.5">
                    Central Bank of Nigeria (CBN) regulatory KYC tiers and account balance thresholds.
                </p>
            </div>

            <a href="{{ route('app.kyc') }}" class="px-5 py-2.5 rounded-full bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition flex items-center gap-2 shadow-sm">
                <i data-lucide="shield-check" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Upgrade KYC Tier</span>
            </a>
        </div>

        <!-- Current Usage Gauge (Matching Brand DC Limits Bar) -->
        <div class="bg-ledgerpay-navy text-white rounded-3xl p-6 sm:p-8 space-y-5 relative overflow-hidden shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs text-ledgerpay-fog uppercase tracking-wider font-semibold">Active Status</span>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-mint mt-0.5">{{ $activeLimit['name'] }}</h3>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-ledgerpay-navy700 text-white">
                    Status: Verified
                </span>
            </div>

            <div class="space-y-2">
                <div class="flex justify-between text-xs">
                    <span class="text-ledgerpay-fog">Today's Cumulative Outflow:</span>
                    <span class="font-mono font-bold">₦{{ number_format($todaySpent, 2) }} / ₦{{ number_format($activeLimit['daily'], 2) }}</span>
                </div>
                @php
                    $pct = min(100, round(($todaySpent / $activeLimit['daily']) * 100));
                @endphp
                <div class="h-3 rounded-full bg-ledgerpay-navy900 overflow-hidden">
                    <div class="h-full bg-ledgerpay-mint rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                </div>
                <div class="flex justify-between text-[11px] text-ledgerpay-fog">
                    <span>{{ $pct }}% utilized today</span>
                    <span>Remaining limit: <strong class="text-white font-mono">₦{{ number_format($remainingLimit, 2) }}</strong></span>
                </div>
            </div>
        </div>

        <!-- Tier 1, 2, 3 Comparison Cards (Matching Brand DC Identity System) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($tierLimits as $level => $t)
                <div class="bg-white rounded-3xl border {{ $tier == $level ? 'border-2 border-ledgerpay-navy shadow-md ring-4 ring-ledgerpay-mint/30' : 'border-ledgerpay-cloud shadow-sm' }} p-6 space-y-5 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Level {{ $level }}</span>
                            @if($tier == $level)
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-ledgerpay-navy text-ledgerpay-mint">Current</span>
                            @endif
                        </div>
                        <h4 class="text-lg font-bold font-sora text-ledgerpay-navy">{{ $t['name'] }}</h4>

                        <div class="space-y-2 pt-2 border-t border-ledgerpay-cloud text-xs">
                            <div>
                                <span class="text-ledgerpay-steel block text-[11px]">Daily Transfer Limit</span>
                                <strong class="text-sm font-bold font-mono text-ledgerpay-navy">₦{{ number_format($t['daily'], 2) }}</strong>
                            </div>
                            <div>
                                <span class="text-ledgerpay-steel block text-[11px]">Single Transaction Cap</span>
                                <strong class="text-sm font-bold font-mono text-ledgerpay-navy">₦{{ number_format($t['single'], 2) }}</strong>
                            </div>
                            <div>
                                <span class="text-ledgerpay-steel block text-[11px]">Maximum Cumulative Balance</span>
                                <strong class="text-sm font-bold font-mono text-ledgerpay-navy">₦{{ number_format($t['max_balance'], 2) }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-ledgerpay-cloud space-y-3 text-xs">
                        <div class="text-[11px] text-ledgerpay-slate">
                            <strong>Verification required:</strong><br>
                            {{ $t['requirements'] }}
                        </div>

                        @if($tier < $level)
                            <a href="{{ route('app.kyc') }}" class="block text-center py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition">
                                Upgrade to Tier {{ $level }} &rarr;
                            </a>
                        @else
                            <div class="py-2.5 text-center text-xs font-bold text-ledgerpay-evergreen flex items-center justify-center gap-1">
                                <i data-lucide="check" class="w-4 h-4"></i>
                                <span>Unlocked</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
