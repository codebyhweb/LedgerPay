@extends('layouts.webapp')

@section('title', $service['name'] . ' — Social Boost — LedgerPay')

@section('content')
<div class="max-w-xl mx-auto space-y-7">
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.social.catalogue', ['platform' => $platformKey]) }}" class="hover:text-ledgerpay-navy">{{ $platformKey }}</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Service Details</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            {{ $service['name'] }}
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Full specification, delivery methodology, and safety terms.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6">
        <div class="flex items-center gap-4 border-b border-ledgerpay-fog pb-5">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center font-bold text-white shadow-md"
                 style="background-color: {{ $platform['color'] }};">
                <i data-lucide="{{ $platform['icon'] }}" class="w-7 h-7"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-evergreen font-mono">{{ $platformKey }} Network</span>
                <h2 class="text-lg font-bold font-sora text-ledgerpay-navy">{{ $service['name'] }}</h2>
                <div class="text-xs text-ledgerpay-steel">Speed: <strong class="text-ledgerpay-navy">{{ $service['speed'] }}</strong></div>
            </div>
        </div>

        <!-- Metric Details -->
        <div class="divide-y divide-ledgerpay-fog text-xs">
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Platform</span>
                <span class="font-bold text-ledgerpay-navy">{{ $platformKey }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Rate per 1,000</span>
                <span class="font-bold font-mono text-ledgerpay-navy text-sm">₦{{ number_format($service['rate_per_1000'], 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Minimum Order Quantity</span>
                <span class="font-bold font-mono text-ledgerpay-navy">{{ number_format($service['min']) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Maximum Order Quantity</span>
                <span class="font-bold font-mono text-ledgerpay-navy">{{ number_format($service['max']) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Delivery Pacing</span>
                <span class="font-bold text-ledgerpay-navy">{{ $service['speed'] }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Account Requirements</span>
                <span class="font-bold text-ledgerpay-evergreen">Public link only (No password needed)</span>
            </div>
        </div>

        <!-- Compliance Card -->
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-1.5 text-xs">
            <div class="flex items-center gap-2 font-bold text-ledgerpay-evergreen">
                <i data-lucide="shield-check" class="w-4 h-4"></i>
                <span>Platform Safety & Integrity Guarantee</span>
            </div>
            <p class="text-[11px] text-ledgerpay-steel leading-relaxed">
                All distribution is processed externally using high-intent interest recommendations and creator networks. Your password is never requested, and credentials are never stored.
            </p>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <a href="{{ route('app.social.catalogue', ['platform' => $platformKey]) }}" class="flex-1 py-3 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition">
                Back to Catalogue
            </a>
            <a href="{{ route('app.social.create-order', ['platform' => $platformKey, 'service' => $serviceKey]) }}" class="flex-1 py-3 text-center rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition shadow-sm">
                Configure Order
            </a>
        </div>
    </div>
</div>
@endsection
