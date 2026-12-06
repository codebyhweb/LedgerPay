@extends('layouts.webapp')

@section('title', "Terminate Card — {$card->card_id} — LedgerPay")

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider">
            <a href="{{ route('app.cards.details', $card->id) }}" class="hover:text-ledgerpay-navy">{{ $card->card_id }}</a>
            <span>/</span>
            <span class="text-red-600">Close Card</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Permanently Terminate Card
        </h1>
        <p class="text-xs text-ledgerpay-steel">
            Close your {{ $card->brand }} {{ $card->currency }} card ({{ $card->masked_pan }}).
        </p>
    </div>

    <!-- Warning Banner -->
    <div class="p-5 rounded-3xl bg-red-50 border border-red-200 text-red-900 space-y-2">
        <div class="flex items-center gap-2">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-600"></i>
            <h3 class="font-bold text-sm font-sora">Permanent Action Warning</h3>
        </div>
        <p class="text-xs text-red-700 leading-relaxed">
            Terminating this card cannot be undone. All recurring subscriptions (e.g. Netflix, Spotify, AWS) linked to this card number will fail immediately.
        </p>
    </div>

    <!-- Balance Sweep Details -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
        <div class="flex items-center justify-between text-xs">
            <span class="text-ledgerpay-steel">Remaining Card Balance</span>
            <strong class="text-base font-bold font-sora text-ledgerpay-navy">
                {{ $card->currency === 'USD' ? '$' : '₦' }}{{ number_format($card->balance, 2) }}
            </strong>
        </div>

        @if($card->balance > 0)
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-ledgerpay-evergreen space-y-1">
                <div class="flex items-center justify-between font-bold">
                    <span>Automatic Wallet Sweep:</span>
                    <span>₦{{ number_format($card->currency === 'USD' ? ($card->balance * $usdExchangeRate) : $card->balance, 2) }}</span>
                </div>
                <p class="text-[11px] text-emerald-800">
                    Your unspent card balance will be converted and credited directly back into your LedgerPay Naira wallet upon termination.
                </p>
            </div>
        @endif

        <form method="POST" action="{{ route('app.cards.terminate.confirm', $card->id) }}" class="space-y-6 pt-2">
            @csrf

            <!-- Checkbox confirmation -->
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="confirm_termination" value="1" required class="w-4 h-4 mt-0.5 rounded text-red-600 focus:ring-red-600 border-ledgerpay-fog">
                <span class="text-xs text-ledgerpay-steel font-medium">
                    I understand that this card will be permanently deleted and cannot be reactivated or recovered.
                </span>
            </label>

            <!-- PIN authorization -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Enter 4-Digit Transaction PIN</label>
                <input type="password" maxlength="4" name="transaction_pin" required placeholder="••••"
                       class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog text-center tracking-[0.5em] text-lg font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-red-600">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <a href="{{ route('app.cards.details', $card->id) }}" class="flex-1 py-3 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy text-xs font-bold hover:bg-ledgerpay-mist transition">
                    Keep Card Active
                </a>
                <button type="submit" class="flex-1 py-3 rounded-full bg-red-600 text-white font-bold text-xs hover:bg-red-700 transition shadow-md flex items-center justify-center gap-1.5">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Confirm Termination</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
