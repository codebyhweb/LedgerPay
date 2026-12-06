@extends('layouts.webapp')

@section('title', 'Confirm ' . ucfirst($type) . ' Purchase — LedgerPay')

@section('content')
<div class="max-w-xl mx-auto space-y-7">
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ $type === 'airtime' ? route('app.services.airtime') : route('app.services.data') }}" class="hover:text-ledgerpay-navy">
                {{ ucfirst($type) }}
            </a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Confirmation</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Review Transaction Details
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Verify recipient and amount before final authorization.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6">
        <!-- Amount Hero Banner -->
        <div class="p-6 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog text-center space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-steel">Total Charge</span>
            <div class="text-3xl sm:text-4xl font-bold font-sora font-mono text-ledgerpay-navy">
                ₦{{ number_format($amount, 2) }}
            </div>
            <div class="text-[11px] text-ledgerpay-evergreen font-bold">Convenience Fee: ₦0.00 (Zero)</div>
        </div>

        <!-- Breakdown Table -->
        <div class="divide-y divide-ledgerpay-fog text-xs">
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Service Category</span>
                <span class="font-bold text-ledgerpay-navy capitalize">{{ $type }} Top-up</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Network Carrier</span>
                <span class="font-bold text-ledgerpay-navy">{{ $network }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Destination Phone</span>
                <span class="font-bold font-mono text-ledgerpay-navy">{{ $phone }}</span>
            </div>
            @if(isset($plan))
                <div class="py-3 flex justify-between">
                    <span class="text-ledgerpay-steel">Selected Plan</span>
                    <span class="font-bold text-ledgerpay-navy">{{ $plan['name'] }} ({{ $plan['data'] }})</span>
                </div>
                <div class="py-3 flex justify-between">
                    <span class="text-ledgerpay-steel">Validity</span>
                    <span class="font-bold text-ledgerpay-navy">{{ $plan['validity'] }}</span>
                </div>
            @endif
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Payment Method</span>
                <span class="font-bold text-ledgerpay-navy">LedgerPay Main Wallet</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Current Balance</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($user->wallet_balance, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Balance After Purchase</span>
                <span class="font-bold font-mono {{ ($user->wallet_balance - $amount) >= 0 ? 'text-ledgerpay-evergreen' : 'text-ledgerpay-error' }}">
                    ₦{{ number_format($user->wallet_balance - $amount, 2) }}
                </span>
            </div>
        </div>

        @if($user->wallet_balance < $amount)
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
                    <span>Insufficient funds to complete this order.</span>
                </div>
                <a href="{{ route('app.wallet.bank-transfer') }}" class="font-bold underline text-red-800">Fund Wallet</a>
            </div>
        @endif

        <form action="{{ $processRoute }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="network" value="{{ $network }}">
            <input type="hidden" name="phone" value="{{ $phone }}">
            <input type="hidden" name="amount" value="{{ $amount }}">
            @if(isset($plan))
                <input type="hidden" name="plan_id" value="{{ $plan['id'] }}">
            @endif
            <input type="hidden" name="save_phone" value="{{ $savePhone ? '1' : '0' }}">

            <div class="flex items-center gap-3 pt-2">
                <a href="{{ $type === 'airtime' ? route('app.services.airtime') : route('app.services.data') }}" class="flex-1 py-3.5 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition">
                    Cancel
                </a>
                <button type="submit" {{ $user->wallet_balance < $amount ? 'disabled' : '' }}
                        class="flex-1 py-3.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 disabled:opacity-50 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-md">
                    <i data-lucide="lock" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                    <span>Confirm & Pay ₦{{ number_format($amount, 2) }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
