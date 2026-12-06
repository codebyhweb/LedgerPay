@extends('layouts.webapp')

@section('title', 'Confirm Cable TV Subscription — LedgerPay')

@section('content')
<div class="max-w-xl mx-auto space-y-7">
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.cable') }}" class="hover:text-ledgerpay-navy">Cable TV</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Confirmation</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Review TV Subscription
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Confirm your decoder details before payment authorization.
        </p>
    </div>

    @php
        $amount = (float)($details['amount'] ?? 0);
        $fee = 100.00;
        $totalDebit = $amount + $fee;
    @endphp

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6">
        <!-- Amount Hero -->
        <div class="p-6 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog text-center space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-steel">Total Charge</span>
            <div class="text-3xl sm:text-4xl font-bold font-sora font-mono text-ledgerpay-navy">
                ₦{{ number_format($totalDebit, 2) }}
            </div>
            <div class="text-[11px] text-ledgerpay-steel">Subscription ₦{{ number_format($amount, 2) }} + ₦100 convenience fee</div>
        </div>

        <!-- Breakdown -->
        <div class="divide-y divide-ledgerpay-fog text-xs">
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Television Provider</span>
                <span class="font-bold text-ledgerpay-navy">{{ $details['provider'] ?? 'DStv' }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Smartcard / IUC Number</span>
                <span class="font-bold font-mono text-ledgerpay-navy">{{ $details['smartcard_number'] ?? '' }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Subscriber Name</span>
                <span class="font-bold text-ledgerpay-navy">{{ $details['customer_name'] ?? 'OKAFOR FAMILY' }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Package / Bouquet</span>
                <span class="font-bold text-ledgerpay-navy">{{ $details['package_name'] ?? '' }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Payment Method</span>
                <span class="font-bold text-ledgerpay-navy">LedgerPay Main Wallet</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Current Wallet Balance</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($user->wallet_balance, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Balance After Payment</span>
                <span class="font-bold font-mono {{ ($user->wallet_balance - $totalDebit) >= 0 ? 'text-ledgerpay-evergreen' : 'text-ledgerpay-error' }}">
                    ₦{{ number_format($user->wallet_balance - $totalDebit, 2) }}
                </span>
            </div>
        </div>

        @if($user->wallet_balance < $totalDebit)
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
                    <span>Insufficient funds in your wallet.</span>
                </div>
                <a href="{{ route('app.wallet.bank-transfer') }}" class="font-bold underline text-red-800">Top Up Wallet</a>
            </div>
        @endif

        <form action="{{ route('app.services.cable.process') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="provider" value="{{ $details['provider'] ?? 'DStv' }}">
            <input type="hidden" name="smartcard_number" value="{{ $details['smartcard_number'] ?? '' }}">
            <input type="hidden" name="package_name" value="{{ $details['package_name'] ?? '' }}">
            <input type="hidden" name="amount" value="{{ $details['amount'] ?? 0 }}">
            <input type="hidden" name="customer_name" value="{{ $details['customer_name'] ?? 'OKAFOR FAMILY' }}">
            <input type="hidden" name="save_decoder" value="{{ $details['save_decoder'] ?? '1' }}">

            <div class="flex items-center gap-3 pt-2">
                <a href="{{ route('app.services.cable.subscribe', ['provider' => $details['provider'] ?? 'DStv']) }}" class="flex-1 py-3.5 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition">
                    Back to Edit
                </a>
                <button type="submit" {{ $user->wallet_balance < $totalDebit ? 'disabled' : '' }}
                        class="flex-1 py-3.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 disabled:opacity-50 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-md">
                    <i data-lucide="lock" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                    <span>Confirm & Pay ₦{{ number_format($totalDebit, 2) }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
