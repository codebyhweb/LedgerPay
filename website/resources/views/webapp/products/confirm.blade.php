@extends('layouts.webapp')

@section('title', "Confirm Purchase — {$product->title} — LedgerPay")

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider">
            <a href="{{ route('app.products.details', $product->slug) }}" class="hover:text-ledgerpay-navy">{{ $product->title }}</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Confirm Checkout</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Review Order
        </h1>
        <p class="text-xs text-ledgerpay-steel">
            Confirm your purchase details and authorize instant issuance from your LedgerPay wallet.
        </p>
    </div>

    <!-- Checkout Card -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-6">
        <form method="POST" action="{{ route('app.products.process', $product->slug) }}" class="space-y-6">
            @csrf
            <input type="hidden" name="denomination" value="{{ $denomination }}">
            <input type="hidden" name="quantity" value="{{ $quantity }}">

            <!-- Order Line Items -->
            <div class="p-5 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog space-y-3 text-xs">
                <div class="flex items-center justify-between pb-3 border-b border-ledgerpay-fog/60">
                    <span class="text-ledgerpay-steel">Product Title</span>
                    <strong class="text-ledgerpay-navy font-sora">{{ $product->title }}</strong>
                </div>
                <div class="flex items-center justify-between pb-3 border-b border-ledgerpay-fog/60">
                    <span class="text-ledgerpay-steel">Unit Denomination</span>
                    <strong class="text-ledgerpay-navy font-mono">₦{{ number_format($denomination, 2) }}</strong>
                </div>
                <div class="flex items-center justify-between pb-3 border-b border-ledgerpay-fog/60">
                    <span class="text-ledgerpay-steel">Quantity</span>
                    <strong class="text-ledgerpay-navy">{{ $quantity }} unit{{ $quantity > 1 ? 's' : '' }}</strong>
                </div>
                <div class="flex items-center justify-between pb-3 border-b border-ledgerpay-fog/60">
                    <span class="text-ledgerpay-steel">Delivery Method</span>
                    <strong class="text-ledgerpay-evergreen uppercase font-mono">Instant {{ $product->delivery_type === 'instant_pin' ? 'e-PIN' : 'Voucher Code' }}</strong>
                </div>
                <div class="flex items-center justify-between pt-1">
                    <span class="font-bold uppercase tracking-wider text-ledgerpay-steel font-sora">Total Checkout Amount</span>
                    <span class="text-xl font-bold font-sora text-ledgerpay-navy">₦{{ number_format($totalAmount, 2) }}</span>
                </div>
            </div>

            <!-- Recipient Email -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Delivery Email Address</label>
                <input type="email" name="recipient_email" value="{{ old('recipient_email', $recipientEmail) }}" required
                       class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog text-sm font-semibold text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
                <span class="text-[10px] text-ledgerpay-steel">Your digital code and receipt will be emailed here upon checkout.</span>
            </div>

            <!-- Wallet Check -->
            <div class="flex items-center justify-between p-3.5 rounded-2xl bg-ledgerpay-mist/40 text-xs">
                <span class="text-ledgerpay-steel">Your Available Wallet Balance:</span>
                <span class="font-bold font-sora text-ledgerpay-navy">₦{{ number_format($user->wallet_balance, 2) }}</span>
            </div>

            @if($user->wallet_balance < $totalAmount)
                <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-2">
                    <div class="flex items-center gap-2 font-bold">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        <span>Insufficient Wallet Balance</span>
                    </div>
                    <p>You need ₦{{ number_format($totalAmount, 2) }} to complete this order.</p>
                    <a href="{{ route('app.wallet.fund') }}" class="inline-block px-4 py-1.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold">
                        Top Up Wallet &rarr;
                    </a>
                </div>
            @else
                <!-- Transaction PIN -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Enter 4-Digit Transaction PIN</label>
                    <input type="password" maxlength="4" name="transaction_pin" required placeholder="••••"
                           class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog text-center tracking-[0.5em] text-lg font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-ledgerpay-navy text-white font-bold font-sora text-xs hover:bg-ledgerpay-navy700 transition shadow-md flex items-center justify-center gap-2">
                    <i data-lucide="sparkles" class="w-4 h-4 text-ledgerpay-mint"></i>
                    <span>Authorize & Generate Code (₦{{ number_format($totalAmount, 2) }})</span>
                </button>
            @endif
        </form>
    </div>
</div>
@endsection
