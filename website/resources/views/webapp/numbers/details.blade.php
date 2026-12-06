@extends('layouts.webapp')

@section('title', "Number Details — {$country['name']} — LedgerPay")

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider">
            <a href="{{ route('app.numbers.browse') }}" class="hover:text-ledgerpay-navy">Virtual Numbers</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">{{ $country['name'] }} Details</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Number Specifications
        </h1>
        <p class="text-xs text-ledgerpay-steel">
            Review validity, capabilities, pricing and regulatory limitations before leasing.
        </p>
    </div>

    <!-- Specifications Card -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-6">
        <!-- Selected Number Summary -->
        <div class="p-5 rounded-2xl bg-ledgerpay-navy text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-3xl">{{ $country['flag'] }}</span>
                <div>
                    <h3 class="font-bold font-sora text-sm text-white">{{ $country['name'] }} Dedicated Number</h3>
                    <p class="text-xs text-ledgerpay-fog">Routing: {{ $service['name'] }} ({{ $country['code'] }})</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-lg font-bold font-sora text-ledgerpay-mint">₦{{ number_format($price, 2) }}</div>
                <span class="text-[10px] text-ledgerpay-fog">30 Calendar Days</span>
            </div>
        </div>

        <!-- Capability & Limitations Matrix -->
        <div class="space-y-4">
            <h4 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Capabilities & Included Services</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="p-3.5 rounded-xl bg-ledgerpay-mist/40 border border-ledgerpay-fog flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-ledgerpay-evergreen shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="text-ledgerpay-navy block">Inbound SMS Messaging</strong>
                        <span class="text-ledgerpay-steel text-[11px]">Instant delivery of OTP codes and service messages.</span>
                    </div>
                </div>
                <div class="p-3.5 rounded-xl bg-ledgerpay-mist/40 border border-ledgerpay-fog flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-ledgerpay-evergreen shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="text-ledgerpay-navy block">Dedicated Lease</strong>
                        <span class="text-ledgerpay-steel text-[11px]">Assigned exclusively to your account for the 30-day term.</span>
                    </div>
                </div>
                <div class="p-3.5 rounded-xl bg-ledgerpay-mist/40 border border-ledgerpay-fog flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-ledgerpay-evergreen shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="text-ledgerpay-navy block">Web & Email Notifications</strong>
                        <span class="text-ledgerpay-steel text-[11px]">Get alerted when an SMS is received in your inbox.</span>
                    </div>
                </div>
                <div class="p-3.5 rounded-xl bg-ledgerpay-mist/40 border border-ledgerpay-fog flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-ledgerpay-evergreen shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="text-ledgerpay-navy block">Option to Renew</strong>
                        <span class="text-ledgerpay-steel text-[11px]">Keep this same phone number indefinitely by renewing.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Strict Limitations & Disclaimers (PRD requirement) -->
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 space-y-2">
            <div class="flex items-center gap-2 font-bold text-xs">
                <i data-lucide="alert-circle" class="w-4 h-4 text-amber-700"></i>
                <span>Carrier Limitations & Acceptable Use</span>
            </div>
            <ul class="text-[11px] text-amber-800 list-disc list-inside space-y-1">
                <li>Outbound voice calls and outbound SMS sending are not supported on this virtual tier.</li>
                <li>Numbers must never be used to bypass mandatory identity verification, evade sanctions, or execute automated spoofing.</li>
                <li>Emergency calling services (e.g. 911, 999, 112) are not supported.</li>
            </ul>
        </div>

        <!-- Proceed Button -->
        <div class="pt-2">
            <a href="{{ route('app.numbers.confirm', ['country' => $countryCode, 'service' => $serviceKey]) }}" class="w-full py-3.5 px-6 rounded-full bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition flex items-center justify-center gap-2 shadow-md">
                <i data-lucide="shopping-cart" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Proceed to Checkout (₦{{ number_format($price, 2) }})</span>
            </a>
        </div>
    </div>
</div>
@endsection
