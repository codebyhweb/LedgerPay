@extends('layouts.webapp')

@section('title', 'Confirm Number Purchase — Paytrel')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider">
            <a href="{{ route('app.numbers.browse') }}" class="hover:text-paytrel-navy">Virtual Numbers</a>
            <span>/</span>
            <span class="text-paytrel-evergreen">Confirm Purchase</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
            Confirm Number Lease
        </h1>
        <p class="text-xs text-paytrel-steel">
            Authorize allocation and 30-day lease from your Paytrel Naira wallet.
        </p>
    </div>

    <!-- Purchase Summary Card -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-paytrel-fog shadow-sm space-y-6">
        <form method="POST" action="{{ route('app.numbers.process') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="country_code" value="{{ $countryCode }}">
            <input type="hidden" name="service_type" value="{{ $serviceKey }}">

            <!-- Order Specs -->
            <div class="p-5 rounded-2xl bg-paytrel-mist border border-paytrel-fog space-y-3">
                <div class="flex items-center justify-between pb-3 border-b border-paytrel-fog/60">
                    <span class="text-xs text-paytrel-steel">Target Country</span>
                    <span class="font-bold text-xs text-paytrel-navy flex items-center gap-1.5">
                        <span>{{ $country['flag'] }}</span>
                        <span>{{ $country['name'] }} ({{ $country['code'] }})</span>
                    </span>
                </div>
                <div class="flex items-center justify-between pb-3 border-b border-paytrel-fog/60">
                    <span class="text-xs text-paytrel-steel">Service Category</span>
                    <span class="font-bold text-xs text-paytrel-navy">{{ $service['name'] }}</span>
                </div>
                <div class="flex items-center justify-between pb-3 border-b border-paytrel-fog/60">
                    <span class="text-xs text-paytrel-steel">Lease Duration</span>
                    <span class="font-bold text-xs text-paytrel-navy">30 Calendar Days (Extendable)</span>
                </div>
                <div class="flex items-center justify-between pt-1">
                    <span class="font-bold text-xs uppercase tracking-wider text-paytrel-steel font-sora">Total Lease Price</span>
                    <span class="text-xl font-bold font-sora text-paytrel-navy">₦{{ number_format($price, 2) }}</span>
                </div>
            </div>

            <!-- Wallet Check -->
            <div class="flex items-center justify-between p-3.5 rounded-2xl bg-paytrel-mist/40 text-xs">
                <span class="text-paytrel-steel">Your Available Wallet Balance:</span>
                <span class="font-bold font-sora text-paytrel-navy">₦{{ number_format($user->wallet_balance, 2) }}</span>
            </div>

            @if($user->wallet_balance < $price)
                <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-2">
                    <div class="flex items-center gap-2 font-bold">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        <span>Insufficient Wallet Balance</span>
                    </div>
                    <p>You need ₦{{ number_format($price, 2) }} to complete this order. Please add money to your wallet.</p>
                    <a href="{{ route('app.wallet.fund') }}" class="inline-block px-4 py-1.5 rounded-xl bg-paytrel-navy text-white text-xs font-bold">
                        Top Up Wallet &rarr;
                    </a>
                </div>
            @else
                <!-- Acceptable Use Agreement -->
                <label class="flex items-start gap-3 cursor-pointer pt-2">
                    <input type="checkbox" name="compliance_agreed" value="1" required class="w-4 h-4 mt-0.5 rounded text-paytrel-navy focus:ring-paytrel-navy border-paytrel-fog">
                    <span class="text-xs text-paytrel-steel font-medium">
                        I confirm this number is leased for legitimate communication, SMS verification, or business access in compliance with telecom regulations and will not be used to bypass identity verifications.
                    </span>
                </label>

                <!-- Transaction PIN -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-steel">Enter 4-Digit Transaction PIN</label>
                    <input type="password" maxlength="4" name="transaction_pin" required placeholder="••••"
                           class="w-full px-4 py-3 rounded-2xl border border-paytrel-fog text-center tracking-[0.5em] text-lg font-bold font-mono text-paytrel-navy focus:outline-none focus:border-paytrel-navy">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-paytrel-navy text-white font-bold font-sora text-xs hover:bg-paytrel-navy700 transition shadow-md flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4 text-paytrel-mint"></i>
                    <span>Authorize & Activate Virtual Number</span>
                </button>
            @endif
        </form>
    </div>
</div>
@endsection
