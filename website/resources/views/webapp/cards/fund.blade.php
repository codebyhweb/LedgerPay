@extends('layouts.webapp')

@section('title', "Fund Card — {$card->card_id} — LedgerPay")

@section('content')
<div class="max-w-xl mx-auto space-y-6" x-data="{
    amount: 25,
    rate: {{ $usdExchangeRate }},
    currency: '{{ $card->currency }}',
    get costNgn() {
        let a = parseFloat(this.amount) || 0;
        return this.currency === 'USD' ? (a * this.rate) : a;
    }
}">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider">
            <a href="{{ route('app.cards.details', $card->id) }}" class="hover:text-ledgerpay-navy">{{ $card->card_id }}</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Fund Card</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Fund Virtual Card
        </h1>
        <p class="text-xs text-ledgerpay-steel">
            Top up your {{ $card->brand }} {{ $card->currency }} card instantly using your main LedgerPay Naira wallet.
        </p>
    </div>

    <!-- Card Mini Preview -->
    <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold text-xs shrink-0">
                {{ $card->brand === 'VISA' ? 'VISA' : 'MC' }}
            </div>
            <div>
                <p class="font-bold text-xs font-sora text-ledgerpay-navy">{{ $card->cardholder_name }}</p>
                <span class="font-mono text-xs text-ledgerpay-steel">{{ $card->masked_pan }}</span>
            </div>
        </div>
        <div class="text-right">
            <span class="text-[10px] text-ledgerpay-steel uppercase block">Current Balance</span>
            <strong class="font-bold text-sm font-sora text-ledgerpay-navy">{{ $card->currency === 'USD' ? '$' : '₦' }}{{ number_format($card->balance, 2) }}</strong>
        </div>
    </div>

    <!-- Funding Form -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-6">
        <form method="POST" action="{{ route('app.cards.fund.process', $card->id) }}" class="space-y-6">
            @csrf

            <!-- Amount Input -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Amount to Add ({{ $card->currency }})</label>
                    <span class="text-[11px] text-ledgerpay-steel">
                        Wallet Balance: <strong class="text-ledgerpay-navy">₦{{ number_format($user->wallet_balance, 2) }}</strong>
                    </span>
                </div>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold font-sora text-ledgerpay-navy text-base">
                        {{ $card->currency === 'USD' ? '$' : '₦' }}
                    </span>
                    <input type="number" step="any" min="1" max="10000" name="amount" x-model="amount" required
                           class="w-full pl-9 pr-4 py-3.5 rounded-2xl border border-ledgerpay-fog text-base font-bold font-sora text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
                </div>
                <!-- Preset pills -->
                <div class="flex items-center gap-2 pt-1">
                    @foreach([10, 25, 50, 100, 250] as $preset)
                        <button type="button" @click="amount = {{ $preset }}" class="px-3 py-1 rounded-full text-xs font-bold border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist transition">
                            {{ $card->currency === 'USD' ? '$' : '₦' }}{{ $preset }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Cost Summary -->
            <div class="p-4 rounded-2xl bg-ledgerpay-navy text-white space-y-2">
                @if($card->currency === 'USD')
                    <div class="flex items-center justify-between text-xs text-ledgerpay-fog">
                        <span>Settlement Rate</span>
                        <span class="font-mono">₦{{ number_format($usdExchangeRate) }} / $1.00</span>
                    </div>
                @endif
                <div class="flex items-center justify-between text-xs text-ledgerpay-fog">
                    <span>Card Funding Fee</span>
                    <span class="font-mono text-ledgerpay-mint font-bold">₦0.00 (Zero Fee)</span>
                </div>
                <div class="border-t border-ledgerpay-navy700 pt-2 flex items-center justify-between">
                    <span class="font-bold text-xs uppercase tracking-wider text-ledgerpay-mint font-sora">Total Debit From Naira Wallet</span>
                    <span class="text-lg font-bold font-sora text-white" x-text="'₦' + costNgn.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span>
                </div>
            </div>

            <!-- Transaction PIN -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Enter 4-Digit Transaction PIN</label>
                <input type="password" maxlength="4" name="transaction_pin" required placeholder="••••"
                       class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog text-center tracking-[0.5em] text-lg font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-ledgerpay-navy text-white font-bold font-sora text-xs hover:bg-ledgerpay-navy700 transition shadow-md flex items-center justify-center gap-2">
                <i data-lucide="arrow-down-left" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Authorize & Fund Card</span>
            </button>
        </form>
    </div>
</div>
@endsection
