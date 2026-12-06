@extends('layouts.webapp')

@section('title', 'Account Limits - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.profile') }}" class="hover:text-ledgerpay-navy">Settings</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Account Limits</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Account Limits & Thresholds</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Understand your daily transfer caps, cumulative monthly volume, and balance caps.</p>
        </div>

        <div class="flex items-center gap-3">
            @if(($user->kyc_tier ?? 1) < 3)
            <a href="{{ route('app.kyc') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-sm font-semibold hover:bg-ledgerpay-navy700 transition shadow-sm">
                <i data-lucide="arrow-up-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Request Limit Increase</span>
            </a>
            @endif
        </div>
    </div>

    @include('webapp.settings._nav')

    <!-- Daily Usage Progress Card (Page 109: Account Limits) -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8 space-y-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Today's Transfer Limit Usage</span>
                <div class="text-2xl font-bold font-sora text-ledgerpay-navy mt-1">
                    ₦{{ number_format($limits['spent_today'], 2) }} <span class="text-sm font-normal text-ledgerpay-steel font-sans">used of ₦{{ number_format($limits['daily_limit'], 2) }}</span>
                </div>
            </div>
            <div class="text-xs font-semibold text-ledgerpay-evergreen bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-xl">
                ₦{{ number_format($limits['daily_limit'] - $limits['spent_today'], 2) }} remaining today
            </div>
        </div>

        @php
            $percentage = min(100, round(($limits['spent_today'] / $limits['daily_limit']) * 100));
        @endphp
        <div class="w-full bg-ledgerpay-cloud h-3 rounded-full overflow-hidden">
            <div class="bg-ledgerpay-evergreen h-full rounded-full transition-all" style="width: {{ $percentage }}%"></div>
        </div>
        <div class="flex justify-between text-xs text-ledgerpay-steel">
            <span>Resets daily at 00:00 WAT</span>
            <span>{{ $percentage }}% utilized</span>
        </div>
    </div>

    <!-- Limits Metric Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-6 rounded-2xl border border-ledgerpay-fog shadow-sm">
            <span class="text-xs font-semibold uppercase text-ledgerpay-steel">Single Transfer Limit</span>
            <div class="text-xl font-bold font-sora text-ledgerpay-navy mt-1">₦{{ number_format($limits['single_limit'], 2) }}</div>
            <p class="text-xs text-ledgerpay-steel mt-0.5">Maximum amount per outbound transaction</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-ledgerpay-fog shadow-sm">
            <span class="text-xs font-semibold uppercase text-ledgerpay-steel">Maximum Wallet Balance</span>
            <div class="text-xl font-bold font-sora text-ledgerpay-evergreen mt-1">
                {{ is_numeric($limits['max_balance']) ? '₦' . number_format($limits['max_balance'], 2) : $limits['max_balance'] }}
            </div>
            <p class="text-xs text-ledgerpay-steel mt-0.5">Funds above limit auto-sweep to commercial bank</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-ledgerpay-fog shadow-sm">
            <span class="text-xs font-semibold uppercase text-ledgerpay-steel">Current Compliance Tier</span>
            <div class="text-xl font-bold font-sora text-ledgerpay-navy mt-1">Tier {{ $limits['tier'] }} Verified</div>
            <p class="text-xs text-ledgerpay-steel mt-0.5">Regulated under CBN NIP standards</p>
        </div>
    </div>

    <!-- How to Increase Limits -->
    <div class="p-6 rounded-3xl bg-ledgerpay-navy text-white flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-1">
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-ledgerpay-mint/20 text-ledgerpay-mint text-xs font-bold">
                <i data-lucide="zap" class="w-3.5 h-3.5"></i>
                <span>Tier 3 Upgrade</span>
            </div>
            <h3 class="text-lg font-bold font-sora">Need to send more than ₦500,000 daily?</h3>
            <p class="text-xs text-ledgerpay-fog max-w-lg">
                Submit a valid proof of residential address and national ID to unlock the maximum Tier 3 daily limit of ₦10,000,000 with unlimited balance storage.
            </p>
        </div>
        <a href="{{ route('app.kyc') }}" class="px-5 py-2.5 rounded-xl bg-ledgerpay-mint text-ledgerpay-navy text-xs font-bold hover:bg-ledgerpay-mint/90 transition shrink-0">
            Submit Tier 3 Documents
        </a>
    </div>
</div>
@endsection
