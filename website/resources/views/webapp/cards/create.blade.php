@extends('layouts.webapp')

@section('title', 'Create Virtual Card — LedgerPay')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{
    brand: 'VISA',
    currency: 'USD',
    fundingAmount: 10,
    rate: {{ $usdExchangeRate }},
    fee: {{ $issuanceFee }},
    get totalDebitNgn() {
        let f = parseFloat(this.fundingAmount) || 0;
        let fundingNgn = this.currency === 'USD' ? (f * this.rate) : f;
        return this.fee + fundingNgn;
    }
}">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider">
            <a href="{{ route('app.cards.dashboard') }}" class="hover:text-ledgerpay-navy">Virtual Cards</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Create Card</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Create Virtual Card
        </h1>
        <p class="text-xs text-ledgerpay-steel">
            Issue an instantly spendable Visa or Mastercard virtual card linked directly to your LedgerPay wallet.
        </p>
    </div>

    <!-- Regulatory Notice -->
    <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog text-xs text-ledgerpay-steel flex items-start gap-3">
        <i data-lucide="shield-alert" class="w-4 h-4 text-ledgerpay-navy mt-0.5 shrink-0"></i>
        <div>
            <span class="font-bold text-ledgerpay-navy block">Regulatory & Issuing Disclaimer</span>
            LedgerPay cards are issued under license from principal card payment networks. Cardholders must comply with applicable cross-border foreign exchange and identity verification regulations.
        </div>
    </div>

    <!-- Creation Form Card -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-6">
        <form method="POST" action="{{ route('app.cards.store') }}" class="space-y-6">
            @csrf

            <!-- 1. Select Brand -->
            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">1. Select Card Brand</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer border-2 rounded-2xl p-4 flex items-center justify-between transition"
                           :class="brand === 'VISA' ? 'border-ledgerpay-navy bg-ledgerpay-navy/5 shadow-sm' : 'border-ledgerpay-fog hover:border-ledgerpay-steel/40'">
                        <input type="radio" name="brand" value="VISA" x-model="brand" class="sr-only">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-7 rounded bg-[#101D32] text-white flex items-center justify-center font-bold text-xs tracking-wider">
                                VISA
                            </div>
                            <div>
                                <p class="font-bold text-xs font-sora text-ledgerpay-navy">Visa Virtual</p>
                                <span class="text-[10px] text-ledgerpay-steel">Accepted globally online</span>
                            </div>
                        </div>
                        <div class="w-4 h-4 rounded-full border flex items-center justify-center"
                             :class="brand === 'VISA' ? 'border-ledgerpay-navy bg-ledgerpay-navy' : 'border-ledgerpay-fog'">
                            <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="brand === 'VISA'"></div>
                        </div>
                    </label>

                    <label class="cursor-pointer border-2 rounded-2xl p-4 flex items-center justify-between transition"
                           :class="brand === 'Mastercard' ? 'border-ledgerpay-navy bg-ledgerpay-navy/5 shadow-sm' : 'border-ledgerpay-fog hover:border-ledgerpay-steel/40'">
                        <input type="radio" name="brand" value="Mastercard" x-model="brand" class="sr-only">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-7 rounded bg-[#eb001b] text-white flex items-center justify-center font-bold text-xs tracking-wider">
                                MC
                            </div>
                            <div>
                                <p class="font-bold text-xs font-sora text-ledgerpay-navy">Mastercard</p>
                                <span class="text-[10px] text-ledgerpay-steel">Great for subscriptions</span>
                            </div>
                        </div>
                        <div class="w-4 h-4 rounded-full border flex items-center justify-center"
                             :class="brand === 'Mastercard' ? 'border-ledgerpay-navy bg-ledgerpay-navy' : 'border-ledgerpay-fog'">
                            <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="brand === 'Mastercard'"></div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- 2. Select Currency -->
            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">2. Select Card Currency</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer border-2 rounded-2xl p-4 flex items-center justify-between transition"
                           :class="currency === 'USD' ? 'border-ledgerpay-evergreen bg-emerald-50/50 shadow-sm' : 'border-ledgerpay-fog hover:border-ledgerpay-steel/40'">
                        <input type="radio" name="currency" value="USD" x-model="currency" class="sr-only">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">🇺🇸</span>
                            <div>
                                <p class="font-bold text-xs font-sora text-ledgerpay-navy">United States Dollar (USD)</p>
                                <span class="text-[10px] text-ledgerpay-steel">For foreign web & SaaS billing</span>
                            </div>
                        </div>
                        <div class="w-4 h-4 rounded-full border flex items-center justify-center"
                             :class="currency === 'USD' ? 'border-ledgerpay-evergreen bg-ledgerpay-evergreen' : 'border-ledgerpay-fog'">
                            <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="currency === 'USD'"></div>
                        </div>
                    </label>

                    <label class="cursor-pointer border-2 rounded-2xl p-4 flex items-center justify-between transition"
                           :class="currency === 'NGN' ? 'border-ledgerpay-evergreen bg-emerald-50/50 shadow-sm' : 'border-ledgerpay-fog hover:border-ledgerpay-steel/40'">
                        <input type="radio" name="currency" value="NGN" x-model="currency" class="sr-only">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">🇳🇬</span>
                            <div>
                                <p class="font-bold text-xs font-sora text-ledgerpay-navy">Nigerian Naira (NGN)</p>
                                <span class="text-[10px] text-ledgerpay-steel">For local e-commerce & bills</span>
                            </div>
                        </div>
                        <div class="w-4 h-4 rounded-full border flex items-center justify-center"
                             :class="currency === 'NGN' ? 'border-ledgerpay-evergreen bg-ledgerpay-evergreen' : 'border-ledgerpay-fog'">
                            <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="currency === 'NGN'"></div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- 3. Cardholder Name -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">3. Cardholder Full Name</label>
                <input type="text" name="cardholder_name" value="{{ old('cardholder_name', $user->name) }}" required
                       class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog text-sm font-semibold uppercase text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
                <span class="text-[10px] text-ledgerpay-steel">Must match your verified government identification.</span>
            </div>

            <!-- 4. Initial Funding Amount -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">4. Initial Funding Amount</label>
                    <span class="text-[11px] text-ledgerpay-steel font-medium">
                        Wallet Balance: <strong class="text-ledgerpay-navy">₦{{ number_format($user->wallet_balance, 2) }}</strong>
                    </span>
                </div>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold font-sora text-ledgerpay-navy text-sm" x-text="currency === 'USD' ? '$' : '₦'"></span>
                    <input type="number" step="any" min="0" max="5000" name="initial_funding" x-model="fundingAmount" required
                           class="w-full pl-9 pr-4 py-3 rounded-2xl border border-ledgerpay-fog text-sm font-bold font-sora text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
                </div>
                <div class="flex items-center justify-between text-[11px] text-ledgerpay-steel pt-1">
                    <span x-show="currency === 'USD'">Settlement Rate: ₦{{ number_format($usdExchangeRate) }}/$</span>
                    <span class="ml-auto">Issuance Fee: ₦{{ number_format($issuanceFee, 2) }}</span>
                </div>
            </div>

            <!-- Total Cost Summary Callout -->
            <div class="p-4 rounded-2xl bg-ledgerpay-navy text-white space-y-2">
                <div class="flex items-center justify-between text-xs text-ledgerpay-fog">
                    <span>Card Issuance Creation Fee</span>
                    <span class="font-mono">₦{{ number_format($issuanceFee, 2) }}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-ledgerpay-fog">
                    <span>Initial Card Balance (<span x-text="currency === 'USD' ? '$' + fundingAmount : '₦' + fundingAmount"></span>)</span>
                    <span class="font-mono" x-text="currency === 'USD' ? '₦' + (fundingAmount * rate).toLocaleString() : '₦' + parseFloat(fundingAmount || 0).toLocaleString()"></span>
                </div>
                <div class="border-t border-ledgerpay-navy700 pt-2 flex items-center justify-between">
                    <span class="font-bold text-xs uppercase tracking-wider text-ledgerpay-mint font-sora">Total Debit From Wallet</span>
                    <span class="text-lg font-bold font-sora text-white" x-text="'₦' + totalDebitNgn.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span>
                </div>
            </div>

            <!-- 5. Transaction PIN Authorization -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">5. Enter 4-Digit Transaction PIN</label>
                <input type="password" maxlength="4" name="transaction_pin" required placeholder="••••"
                       class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog text-center tracking-[0.5em] text-lg font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-ledgerpay-navy text-white font-bold font-sora text-xs hover:bg-ledgerpay-navy700 transition shadow-md flex items-center justify-center gap-2">
                <i data-lucide="sparkles" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Authorize & Issue Virtual Card</span>
            </button>
        </form>
    </div>
</div>
@endsection
