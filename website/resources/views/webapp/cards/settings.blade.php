@extends('layouts.webapp')

@section('title', "Card Settings — {$card->card_id} — LedgerPay")

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider">
            <a href="{{ route('app.cards.details', $card->id) }}" class="hover:text-ledgerpay-navy">{{ $card->card_id }}</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Settings & Controls</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Card Settings
        </h1>
        <p class="text-xs text-ledgerpay-steel">
            Configure transaction limits, security flags, and real-time transaction alerts for {{ $card->brand }} ({{ $card->masked_pan }}).
        </p>
    </div>

    <!-- Settings Form -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-6">
        <form method="POST" action="{{ route('app.cards.settings.update', $card->id) }}" class="space-y-6">
            @csrf

            <!-- Spending Limits -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Spending Limits ({{ $card->currency }})</h3>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-ledgerpay-navy">Daily Authorization Limit</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold font-sora text-ledgerpay-navy text-sm">{{ $card->currency === 'USD' ? '$' : '₦' }}</span>
                        <input type="number" step="any" min="10" max="5000000" name="daily_limit" value="{{ old('daily_limit', $card->daily_limit) }}" required
                               class="w-full pl-9 pr-4 py-3 rounded-2xl border border-ledgerpay-fog text-sm font-bold font-sora text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
                    </div>
                    <span class="text-[10px] text-ledgerpay-steel">Maximum cumulative charges permitted per 24 hours.</span>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-ledgerpay-navy">Monthly Authorization Limit</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold font-sora text-ledgerpay-navy text-sm">{{ $card->currency === 'USD' ? '$' : '₦' }}</span>
                        <input type="number" step="any" min="50" max="25000000" name="monthly_limit" value="{{ old('monthly_limit', $card->monthly_limit) }}" required
                               class="w-full pl-9 pr-4 py-3 rounded-2xl border border-ledgerpay-fog text-sm font-bold font-sora text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
                    </div>
                    <span class="text-[10px] text-ledgerpay-steel">Cumulative monthly cap for recurring SaaS and subscriptions.</span>
                </div>
            </div>

            <!-- Security Toggles -->
            <div class="space-y-4 border-t border-ledgerpay-fog pt-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Security Controls</h3>

                <!-- Online Payments Toggle -->
                <label class="flex items-center justify-between p-4 rounded-2xl border border-ledgerpay-fog hover:bg-ledgerpay-mist/40 cursor-pointer transition">
                    <div>
                        <span class="font-bold text-xs text-ledgerpay-navy block">Online & E-commerce Payments</span>
                        <span class="text-[11px] text-ledgerpay-steel">Allow web checkouts, streaming subscriptions and in-app charges.</span>
                    </div>
                    <input type="checkbox" name="online_payments_enabled" value="1" {{ $card->online_payments_enabled ? 'checked' : '' }} class="w-5 h-5 rounded text-ledgerpay-navy focus:ring-ledgerpay-navy">
                </label>

                <!-- International Transactions Toggle -->
                <label class="flex items-center justify-between p-4 rounded-2xl border border-ledgerpay-fog hover:bg-ledgerpay-mist/40 cursor-pointer transition">
                    <div>
                        <span class="font-bold text-xs text-ledgerpay-navy block">Cross-Border International Charges</span>
                        <span class="text-[11px] text-ledgerpay-steel">Accept merchants registered outside Nigeria (US, UK, Europe, etc.).</span>
                    </div>
                    <input type="checkbox" name="international_enabled" value="1" {{ $card->international_enabled ? 'checked' : '' }} class="w-5 h-5 rounded text-ledgerpay-navy focus:ring-ledgerpay-navy">
                </label>

                <!-- Notifications Toggle -->
                <label class="flex items-center justify-between p-4 rounded-2xl border border-ledgerpay-fog hover:bg-ledgerpay-mist/40 cursor-pointer transition">
                    <div>
                        <span class="font-bold text-xs text-ledgerpay-navy block">Instant Push & Email Transaction Alerts</span>
                        <span class="text-[11px] text-ledgerpay-steel">Receive real-time notifications for every debit, OTP request, and decline.</span>
                    </div>
                    <input type="checkbox" name="notifications_enabled" value="1" {{ $card->notifications_enabled ? 'checked' : '' }} class="w-5 h-5 rounded text-ledgerpay-navy focus:ring-ledgerpay-navy">
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-ledgerpay-navy text-white font-bold font-sora text-xs hover:bg-ledgerpay-navy700 transition shadow-md flex items-center justify-center gap-2">
                <i data-lucide="check" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Save Card Settings</span>
            </button>
        </form>
    </div>
</div>
@endsection
