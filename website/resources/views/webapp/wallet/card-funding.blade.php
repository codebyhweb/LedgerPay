@extends('layouts.webapp')

@section('title', 'Card Funding — LedgerPay')

@section('content')
    <div class="max-w-xl mx-auto space-y-7">
        <div>
            <a href="{{ route('app.wallet') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ledgerpay-steel hover:text-ledgerpay-navy mb-2">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Back to Wallet</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Card Funding
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Fund your LedgerPay account instantly using Mastercard, Visa, or Verve cards.
            </p>
        </div>

        <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 sm:p-8 shadow-sm space-y-6">
            <form action="{{ route('app.wallet.card-funding.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                        Funding Amount (NGN)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 font-bold font-sora text-ledgerpay-navy text-lg">₦</span>
                        <input type="number" name="amount" min="100" max="500000" placeholder="10,000" required
                               class="w-full pl-9 pr-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xl font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen shadow-sm">
                    </div>
                    <div class="flex gap-2 mt-2">
                        <button type="button" onclick="document.querySelector('input[name=amount]').value=2000" class="px-3 py-1 bg-ledgerpay-mist hover:bg-ledgerpay-cloud rounded-lg text-xs font-semibold text-ledgerpay-navy">₦2,000</button>
                        <button type="button" onclick="document.querySelector('input[name=amount]').value=5000" class="px-3 py-1 bg-ledgerpay-mist hover:bg-ledgerpay-cloud rounded-lg text-xs font-semibold text-ledgerpay-navy">₦5,000</button>
                        <button type="button" onclick="document.querySelector('input[name=amount]').value=10000" class="px-3 py-1 bg-ledgerpay-mist hover:bg-ledgerpay-cloud rounded-lg text-xs font-semibold text-ledgerpay-navy">₦10,000</button>
                        <button type="button" onclick="document.querySelector('input[name=amount]').value=50000" class="px-3 py-1 bg-ledgerpay-mist hover:bg-ledgerpay-cloud rounded-lg text-xs font-semibold text-ledgerpay-navy">₦50,000</button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                        Card Number
                    </label>
                    <div class="relative">
                        <input type="text" name="card_number" maxlength="19" placeholder="5399 •••• •••• 9842" required
                               class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-sm font-mono tracking-wider text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen shadow-sm">
                        <div class="absolute right-3.5 top-3.5 flex items-center gap-1.5 text-ledgerpay-steel">
                            <span class="text-[10px] font-bold px-1.5 py-0.5 bg-ledgerpay-mist rounded">MASTERCARD</span>
                            <span class="text-[10px] font-bold px-1.5 py-0.5 bg-ledgerpay-mist rounded">VISA</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                            Expiry Date
                        </label>
                        <input type="text" name="expiry" placeholder="12/28" maxlength="5" required
                               class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-sm font-mono text-center text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen shadow-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                            CVV / CVC
                        </label>
                        <input type="password" name="cvv" placeholder="•••" maxlength="4" required
                               class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-sm font-mono text-center text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen shadow-sm">
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist text-xs text-ledgerpay-slate space-y-1.5 border border-ledgerpay-cloud">
                    <div class="flex justify-between">
                        <span>Deposit Amount:</span>
                        <strong class="text-ledgerpay-navy">Calculated above</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Gateway Fee:</span>
                        <strong class="text-ledgerpay-evergreen font-bold">₦0.00 (Zero Card Surcharge)</strong>
                    </div>
                    <div class="flex justify-between pt-1 border-t border-ledgerpay-cloud font-bold text-ledgerpay-navy">
                        <span>Settlement Time:</span>
                        <span>Instant (Secured via 3D Secure 2.0)</span>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition shadow-md flex items-center justify-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-ledgerpay-mint"></i>
                    <span>Authorize Card Deposit</span>
                </button>
            </form>
        </div>
    </div>
@endsection
