@extends('layouts.webapp')

@section('title', 'Electricity Token Receipt — ' . $transaction->reference)

@section('content')
<div class="max-w-xl mx-auto space-y-7">
    <!-- Breadcrumb -->
    <div class="no-print">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.electricity') }}" class="hover:text-ledgerpay-navy">Electricity</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Receipt</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Electricity Token Receipt
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Load this generated 20-digit token into your Customer Interface Unit (CIU).
        </p>
    </div>

    @php
        $meta = is_array($transaction->meta) ? $transaction->meta : json_decode($transaction->meta ?? '[]', true);
        $token = $meta['token'] ?? '4218-9921-0428-1129-8742';
        $units = $meta['units'] ?? number_format($transaction->amount / 68.5, 1);
        $meterNo = $meta['meter_number'] ?? $transaction->recipient_account;
    @endphp

    <!-- Receipt Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6 relative overflow-hidden">
        <!-- Top Geometric Brand Band -->
        <div class="h-2 w-full bg-gradient-to-r from-ledgerpay-navy via-ledgerpay-mint to-ledgerpay-evergreen absolute top-0 left-0"></div>

        <!-- Token Hero Box -->
        <div class="p-6 rounded-2xl bg-ledgerpay-navy text-white text-center space-y-2 relative overflow-hidden">
            <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint font-mono">20-Digit Recharge Token</span>
            <div class="text-2xl sm:text-3xl font-bold font-mono tracking-widest text-white select-all py-1">
                {{ $token }}
            </div>
            <div class="text-xs text-ledgerpay-fog">
                Generated Units: <strong class="text-ledgerpay-mint">{{ $units }} kWh</strong>
            </div>
        </div>

        <!-- Summary Details -->
        <div class="divide-y divide-ledgerpay-fog text-xs border-y border-ledgerpay-fog py-2">
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Transaction Reference</span>
                <span class="font-bold font-mono text-ledgerpay-navy select-all">{{ $transaction->reference }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Distribution Company</span>
                <span class="font-bold text-ledgerpay-navy">{{ $transaction->recipient_bank }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Meter Number</span>
                <span class="font-bold font-mono text-ledgerpay-navy">{{ $meterNo }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Customer Name</span>
                <span class="font-bold text-ledgerpay-navy">{{ $transaction->recipient_name }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Amount Paid</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($transaction->amount, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Convenience Fee</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($transaction->fee, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Total Deducted</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($transaction->total_amount, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Date & Time</span>
                <span class="font-bold text-ledgerpay-navy">{{ $transaction->created_at->format('M d, Y • H:i:s') }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Status</span>
                <span class="font-bold uppercase text-emerald-600">Generated & Active</span>
            </div>
        </div>

        <!-- Instructions -->
        <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog space-y-1 text-xs text-ledgerpay-steel">
            <span class="font-bold text-ledgerpay-navy block">How to load on your meter:</span>
            <p>1. Punch the 20-digit token numbers into your meter keypad.</p>
            <p>2. Press the blue or enter button.</p>
            <p>3. Your meter will beep and display the new units credited.</p>
        </div>

        <!-- Action Buttons -->
        <div class="pt-2 flex flex-col sm:flex-row items-center gap-3 no-print">
            <button type="button" onclick="window.print()" class="w-full sm:flex-1 py-3 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center justify-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Print Token Receipt</span>
            </button>
            <a href="{{ route('app.services.electricity') }}" class="w-full sm:flex-1 py-3 text-center rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-sm">
                <i data-lucide="arrow-left" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Back to Electricity</span>
            </a>
        </div>
    </div>
</div>
@endsection
