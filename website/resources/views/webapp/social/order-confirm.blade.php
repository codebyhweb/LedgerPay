@extends('layouts.webapp')

@section('title', 'Confirm Boost Campaign — LedgerPay')

@section('content')
<div class="max-w-xl mx-auto space-y-7">
    <!-- Breadcrumb -->
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.social.dashboard') }}" class="hover:text-ledgerpay-navy">Social Boost</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Confirmation</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Confirm Campaign Order
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Please verify your target URL and campaign parameters before wallet deduction.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6">
        <!-- Amount Hero -->
        <div class="p-6 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog text-center space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-steel">Campaign Budget</span>
            <div class="text-3xl sm:text-4xl font-bold font-sora font-mono text-ledgerpay-navy">
                ₦{{ number_format($amount, 2) }}
            </div>
            <div class="text-[11px] text-ledgerpay-evergreen font-bold">Policy-Compliant Promotional Distribution</div>
        </div>

        <!-- Order Breakdown -->
        <div class="divide-y divide-ledgerpay-fog text-xs">
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Platform</span>
                <span class="font-bold text-ledgerpay-navy">{{ $platform }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Service Package</span>
                <span class="font-bold text-ledgerpay-navy">{{ $serviceName }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Target Destination URL</span>
                <span class="font-bold font-mono text-ledgerpay-navy truncate max-w-[240px] select-all" title="{{ $targetUrl }}">{{ $targetUrl }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Promotional Volume</span>
                <span class="font-bold font-mono text-ledgerpay-navy">{{ number_format($quantity) }} Units</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Pacing & Speed</span>
                <span class="font-bold text-ledgerpay-navy">{{ $speed }}</span>
            </div>
            @if(!empty($notes))
                <div class="py-3 flex justify-between">
                    <span class="text-ledgerpay-steel">Custom Instructions</span>
                    <span class="font-semibold text-ledgerpay-navy text-right max-w-[240px]">{{ $notes }}</span>
                </div>
            @endif
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Payment Method</span>
                <span class="font-bold text-ledgerpay-navy">LedgerPay Main Wallet</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Current Wallet Balance</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($user->wallet_balance, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Balance After Order</span>
                <span class="font-bold font-mono {{ ($user->wallet_balance - $amount) >= 0 ? 'text-ledgerpay-evergreen' : 'text-ledgerpay-error' }}">
                    ₦{{ number_format($user->wallet_balance - $amount, 2) }}
                </span>
            </div>
        </div>

        @if($user->wallet_balance < $amount)
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
                    <span>Your wallet balance is insufficient for this campaign.</span>
                </div>
                <a href="{{ route('app.wallet.bank-transfer') }}" class="font-bold underline text-red-800">Top Up Wallet</a>
            </div>
        @endif

        <form action="{{ route('app.social.process-order') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="platform" value="{{ $platform }}">
            <input type="hidden" name="service" value="{{ $service }}">
            <input type="hidden" name="target_url" value="{{ $targetUrl }}">
            <input type="hidden" name="quantity" value="{{ $quantity }}">
            <input type="hidden" name="amount" value="{{ $amount }}">
            <input type="hidden" name="notes" value="{{ $notes }}">

            <div class="flex items-center gap-3 pt-2">
                <a href="{{ route('app.social.create-order', ['platform' => $platform, 'service' => $service]) }}"
                   class="flex-1 py-3.5 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition">
                    Modify Order
                </a>
                <button type="submit" {{ $user->wallet_balance < $amount ? 'disabled' : '' }}
                        class="flex-1 py-3.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 disabled:opacity-50 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-md">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                    <span>Authorize Campaign ₦{{ number_format($amount, 2) }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
