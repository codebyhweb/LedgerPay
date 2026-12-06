@extends('layouts.webapp')

@section('title', "Sweep Card Balance — {$card->card_id} — Paytrel")

@section('content')
<div class="max-w-xl mx-auto space-y-6" x-data="{
    amount: {{ $card->balance }},
    maxAmount: {{ $card->balance }},
    rate: {{ $usdExchangeRate }},
    currency: '{{ $card->currency }}',
    get payoutNgn() {
        let a = parseFloat(this.amount) || 0;
        return this.currency === 'USD' ? (a * this.rate) : a;
    }
}">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider">
            <a href="{{ route('app.cards.details', $card->id) }}" class="hover:text-paytrel-navy">{{ $card->card_id }}</a>
            <span>/</span>
            <span class="text-paytrel-evergreen">Sweep Balance</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
            Withdraw Card Balance
        </h1>
        <p class="text-xs text-paytrel-steel">
            Transfer funds back from your {{ $card->brand }} {{ $card->currency }} card into your main Paytrel Naira wallet.
        </p>
    </div>

    <!-- Balance Pill -->
    <div class="p-4 rounded-2xl bg-paytrel-mist border border-paytrel-fog flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-paytrel-navy text-paytrel-mint flex items-center justify-center font-bold text-xs shrink-0">
                {{ $card->brand === 'VISA' ? 'VISA' : 'MC' }}
            </div>
            <div>
                <p class="font-bold text-xs font-sora text-paytrel-navy">{{ $card->cardholder_name }}</p>
                <span class="font-mono text-xs text-paytrel-steel">{{ $card->masked_pan }}</span>
            </div>
        </div>
        <div class="text-right">
            <span class="text-[10px] text-paytrel-steel uppercase block">Withdrawable Balance</span>
            <strong class="font-bold text-sm font-sora text-paytrel-navy">{{ $card->currency === 'USD' ? '$' : '₦' }}{{ number_format($card->balance, 2) }}</strong>
        </div>
    </div>

    @if($card->balance <= 0)
        <div class="p-8 rounded-3xl bg-white border border-paytrel-fog text-center space-y-3">
            <i data-lucide="alert-circle" class="w-10 h-10 text-paytrel-steel mx-auto"></i>
            <h3 class="font-bold text-sm text-paytrel-navy font-sora">No Funds Available on This Card</h3>
            <p class="text-xs text-paytrel-steel">Your card balance is {{ $card->currency === 'USD' ? '$0.00' : '₦0.00' }}.</p>
            <a href="{{ route('app.cards.details', $card->id) }}" class="inline-block px-5 py-2 rounded-xl bg-paytrel-navy text-white text-xs font-bold">
                Return to Card Details
            </a>
        </div>
    @else
        <!-- Withdrawal Form -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-paytrel-fog shadow-sm space-y-6">
            <form method="POST" action="{{ route('app.cards.withdraw.process', $card->id) }}" class="space-y-6">
                @csrf

                <!-- Amount Input -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-steel">Amount to Withdraw ({{ $card->currency }})</label>
                        <button type="button" @click="amount = maxAmount" class="text-xs font-bold text-paytrel-evergreen hover:underline">
                            Withdraw Max ({{ $card->currency === 'USD' ? '$' : '₦' }}{{ number_format($card->balance, 2) }})
                        </button>
                    </div>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold font-sora text-paytrel-navy text-base">
                            {{ $card->currency === 'USD' ? '$' : '₦' }}
                        </span>
                        <input type="number" step="any" min="1" :max="maxAmount" name="amount" x-model="amount" required
                               class="w-full pl-9 pr-4 py-3.5 rounded-2xl border border-paytrel-fog text-base font-bold font-sora text-paytrel-navy focus:outline-none focus:border-paytrel-navy">
                    </div>
                </div>

                <!-- Payout Summary -->
                <div class="p-4 rounded-2xl bg-paytrel-navy text-white space-y-2">
                    @if($card->currency === 'USD')
                        <div class="flex items-center justify-between text-xs text-paytrel-fog">
                            <span>Conversion Rate</span>
                            <span class="font-mono">₦{{ number_format($usdExchangeRate) }} / $1.00</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between text-xs text-paytrel-fog">
                        <span>Sweep Processing Fee</span>
                        <span class="font-mono text-paytrel-mint font-bold">₦0.00 (Zero Fee)</span>
                    </div>
                    <div class="border-t border-paytrel-navy700 pt-2 flex items-center justify-between">
                        <span class="font-bold text-xs uppercase tracking-wider text-paytrel-mint font-sora">Credit to Paytrel Naira Wallet</span>
                        <span class="text-lg font-bold font-sora text-white" x-text="'₦' + payoutNgn.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span>
                    </div>
                </div>

                <!-- Transaction PIN -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-steel">Enter 4-Digit Transaction PIN</label>
                    <input type="password" maxlength="4" name="transaction_pin" required placeholder="••••"
                           class="w-full px-4 py-3 rounded-2xl border border-paytrel-fog text-center tracking-[0.5em] text-lg font-bold font-mono text-paytrel-navy focus:outline-none focus:border-paytrel-navy">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-paytrel-navy text-white font-bold font-sora text-xs hover:bg-paytrel-navy700 transition shadow-md flex items-center justify-center gap-2">
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-paytrel-mint"></i>
                    <span>Authorize Sweep to Main Wallet</span>
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
