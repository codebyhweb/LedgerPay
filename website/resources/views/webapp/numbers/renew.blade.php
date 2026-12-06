@extends('layouts.webapp')

@section('title', "Renew Number — {$number->phone_number} — LedgerPay")

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider">
            <a href="{{ route('app.numbers.active') }}" class="hover:text-ledgerpay-navy">Active Numbers</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Renew Lease</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Extend Number Lease
        </h1>
        <p class="text-xs text-ledgerpay-steel">
            Add 30 calendar days of validity to keep this dedicated number active.
        </p>
    </div>

    <!-- Renewal Card -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-6">
        <div class="p-5 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-3xl">{{ $number->flag_emoji }}</span>
                <div>
                    <h3 class="font-mono font-bold text-sm text-ledgerpay-navy">{{ $number->phone_number }}</h3>
                    <p class="text-xs text-ledgerpay-steel">{{ $number->country_name }} • {{ $number->service_name }}</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-[10px] uppercase text-ledgerpay-steel block">Current Expiry</span>
                <strong class="font-sora text-xs text-ledgerpay-navy">{{ $number->expires_at->format('M d, Y') }}</strong>
            </div>
        </div>

        <form method="POST" action="{{ route('app.numbers.renew.process', $number->id) }}" class="space-y-6">
            @csrf

            <!-- Extension Details -->
            <div class="p-4 rounded-2xl bg-ledgerpay-navy text-white space-y-2 text-xs">
                <div class="flex items-center justify-between text-ledgerpay-fog">
                    <span>Lease Extension Duration</span>
                    <span class="font-bold font-sora text-white">+30 Days</span>
                </div>
                <div class="flex items-center justify-between text-ledgerpay-fog">
                    <span>New Expiry Date</span>
                    <span class="font-bold font-sora text-ledgerpay-mint">{{ ($number->expires_at > now() ? $number->expires_at : now())->addDays(30)->format('M d, Y') }}</span>
                </div>
                <div class="border-t border-ledgerpay-navy700 pt-2 flex items-center justify-between">
                    <span class="font-bold uppercase tracking-wider text-ledgerpay-mint font-sora">Renewal Fee</span>
                    <span class="text-lg font-bold font-sora text-white">₦{{ number_format($number->price, 2) }}</span>
                </div>
            </div>

            <!-- Wallet Check -->
            <div class="flex items-center justify-between text-xs text-ledgerpay-steel">
                <span>Your Wallet Balance:</span>
                <strong class="text-ledgerpay-navy font-sora">₦{{ number_format($user->wallet_balance, 2) }}</strong>
            </div>

            <!-- Transaction PIN -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Enter 4-Digit Transaction PIN</label>
                <input type="password" maxlength="4" name="transaction_pin" required placeholder="••••"
                       class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog text-center tracking-[0.5em] text-lg font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-ledgerpay-navy text-white font-bold font-sora text-xs hover:bg-ledgerpay-navy700 transition shadow-md flex items-center justify-center gap-2">
                <i data-lucide="refresh-cw" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Authorize & Extend for 30 Days</span>
            </button>
        </form>
    </div>
</div>
@endsection
