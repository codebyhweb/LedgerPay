@extends('layouts.webapp')

@section('title', $plan['name'] . ' — Data Plan Details')

@section('content')
<div class="max-w-xl mx-auto space-y-7">
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.data') }}" class="hover:text-ledgerpay-navy">Data Dashboard</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Plan Details</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Data Plan Details
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Full specification, validity, and direct activation parameters.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6">
        <div class="flex items-center gap-4 border-b border-ledgerpay-fog pb-6">
            <div class="w-14 h-14 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold font-sora text-xl shadow-md">
                {{ substr($network, 0, 1) }}
            </div>
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-evergreen font-mono">{{ $network }} Network</span>
                <h2 class="text-xl font-bold font-sora text-ledgerpay-navy">{{ $plan['name'] }}</h2>
                <div class="text-xs text-ledgerpay-steel">Data Allowance: <strong class="text-ledgerpay-navy">{{ $plan['data'] }}</strong></div>
            </div>
        </div>

        <div class="divide-y divide-ledgerpay-fog text-xs">
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Network Carrier</span>
                <span class="font-bold text-ledgerpay-navy">{{ $network }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Data Quota</span>
                <span class="font-bold font-mono text-ledgerpay-navy text-sm">{{ $plan['data'] }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Validity Period</span>
                <span class="font-bold text-ledgerpay-navy">{{ $plan['validity'] }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Plan Price</span>
                <span class="font-bold font-mono text-ledgerpay-navy text-base">₦{{ number_format($plan['price'], 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Activation Method</span>
                <span class="font-bold text-ledgerpay-evergreen">Direct SIM Top-up (Automated)</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Roll-over Guarantee</span>
                <span class="font-bold text-ledgerpay-navy">Yes, renew before expiration</span>
            </div>
        </div>

        <div class="pt-4 flex items-center gap-3">
            <a href="{{ route('app.services.data') }}" class="flex-1 py-3 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition">
                Back to Plans
            </a>
            <a href="{{ route('app.services.data.buy', ['network' => $network, 'plan' => $plan['id']]) }}" class="flex-1 py-3 text-center rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition shadow-sm">
                Proceed to Buy
            </a>
        </div>
    </div>
</div>
@endsection
