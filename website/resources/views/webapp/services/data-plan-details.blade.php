@extends('layouts.webapp')

@section('title', $plan['name'] . ' — Data Plan Details')

@section('content')
<div class="max-w-xl mx-auto space-y-7">
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.data') }}" class="hover:text-paytrel-navy">Data Dashboard</a>
            <span>/</span>
            <span class="text-paytrel-evergreen">Plan Details</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
            Data Plan Details
        </h1>
        <p class="text-xs text-paytrel-steel mt-0.5">
            Full specification, validity, and direct activation parameters.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-paytrel-fog shadow-sm space-y-6">
        <div class="flex items-center gap-4 border-b border-paytrel-fog pb-6">
            <div class="w-14 h-14 rounded-2xl bg-paytrel-navy text-paytrel-mint flex items-center justify-center font-bold font-sora text-xl shadow-md">
                {{ substr($network, 0, 1) }}
            </div>
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-paytrel-evergreen font-mono">{{ $network }} Network</span>
                <h2 class="text-xl font-bold font-sora text-paytrel-navy">{{ $plan['name'] }}</h2>
                <div class="text-xs text-paytrel-steel">Data Allowance: <strong class="text-paytrel-navy">{{ $plan['data'] }}</strong></div>
            </div>
        </div>

        <div class="divide-y divide-paytrel-fog text-xs">
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Network Carrier</span>
                <span class="font-bold text-paytrel-navy">{{ $network }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Data Quota</span>
                <span class="font-bold font-mono text-paytrel-navy text-sm">{{ $plan['data'] }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Validity Period</span>
                <span class="font-bold text-paytrel-navy">{{ $plan['validity'] }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Plan Price</span>
                <span class="font-bold font-mono text-paytrel-navy text-base">₦{{ number_format($plan['price'], 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Activation Method</span>
                <span class="font-bold text-paytrel-evergreen">Direct SIM Top-up (Automated)</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Roll-over Guarantee</span>
                <span class="font-bold text-paytrel-navy">Yes, renew before expiration</span>
            </div>
        </div>

        <div class="pt-4 flex items-center gap-3">
            <a href="{{ route('app.services.data') }}" class="flex-1 py-3 text-center rounded-full border border-paytrel-fog text-paytrel-navy font-bold text-xs hover:bg-paytrel-mist transition">
                Back to Plans
            </a>
            <a href="{{ route('app.services.data.buy', ['network' => $network, 'plan' => $plan['id']]) }}" class="flex-1 py-3 text-center rounded-full bg-paytrel-navy hover:bg-paytrel-navy700 text-white font-bold text-xs transition shadow-sm">
                Proceed to Buy
            </a>
        </div>
    </div>
</div>
@endsection
