@extends('layouts.webapp')

@section('title', 'Cable TV Receipt — ' . $transaction->reference)

@section('content')
<div class="max-w-xl mx-auto space-y-7">
    <!-- Breadcrumb -->
    <div class="no-print">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.cable') }}" class="hover:text-ledgerpay-navy">Cable TV</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Receipt</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Subscription Receipt
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Confirmation of payment and decoder reactivation.
        </p>
    </div>

    <!-- Receipt Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6 relative overflow-hidden">
        <!-- Top Geometric Brand Band -->
        <div class="h-2 w-full bg-gradient-to-r from-ledgerpay-navy via-ledgerpay-mint to-ledgerpay-evergreen absolute top-0 left-0"></div>

        <!-- Success Header -->
        <div class="text-center pt-2 space-y-2">
            <div class="w-14 h-14 rounded-full bg-emerald-100 text-ledgerpay-evergreen flex items-center justify-center mx-auto shadow-sm">
                <i data-lucide="tv" class="w-8 h-8"></i>
            </div>
            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-ledgerpay-evergreen border border-emerald-200">
                Subscription Renewed
            </span>
            <div class="text-3xl sm:text-4xl font-bold font-sora font-mono text-ledgerpay-navy">
                ₦{{ number_format($transaction->total_amount, 2) }}
            </div>
            <p class="text-xs text-ledgerpay-steel">{{ $transaction->title }}</p>
        </div>

        <!-- Details Grid -->
        <div class="divide-y divide-ledgerpay-fog text-xs border-y border-ledgerpay-fog py-2">
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Transaction Reference</span>
                <span class="font-bold font-mono text-ledgerpay-navy select-all">{{ $transaction->reference }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Provider</span>
                <span class="font-bold text-ledgerpay-navy">{{ $transaction->recipient_bank }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Smartcard / IUC</span>
                <span class="font-bold font-mono text-ledgerpay-navy">{{ $transaction->recipient_account }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Subscriber Name</span>
                <span class="font-bold text-ledgerpay-navy">{{ $transaction->recipient_name }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Subscription Cost</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($transaction->amount, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Convenience Fee</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($transaction->fee, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Date & Time</span>
                <span class="font-bold text-ledgerpay-navy">{{ $transaction->created_at->format('M d, Y • H:i:s') }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Status</span>
                <span class="font-bold uppercase text-emerald-600">Reactivated & Active</span>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog space-y-1 text-xs text-ledgerpay-steel">
            <span class="font-bold text-ledgerpay-navy block">Viewing signal not showing?</span>
            <p>Ensure your decoder is powered ON. If channel remains scrambled after 5 minutes, send "RESET &lt;IUC&gt;" to 30333 (for DStv/GOtv) to refresh your signal.</p>
        </div>

        <!-- Action Buttons -->
        <div class="pt-2 flex flex-col sm:flex-row items-center gap-3 no-print">
            <button type="button" onclick="window.print()" class="w-full sm:flex-1 py-3 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center justify-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Print Receipt</span>
            </button>
            <a href="{{ route('app.services.cable') }}" class="w-full sm:flex-1 py-3 text-center rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-sm">
                <i data-lucide="arrow-left" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Back to Cable TV</span>
            </a>
        </div>
    </div>
</div>
@endsection
