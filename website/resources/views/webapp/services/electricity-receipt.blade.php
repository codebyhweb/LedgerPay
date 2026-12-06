@extends('layouts.webapp')

@section('title', 'Electricity Token Receipt — ' . $transaction->reference)

@section('content')
<div class="max-w-xl mx-auto space-y-7">
    <!-- Breadcrumb -->
    <div class="no-print">
        <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.electricity') }}" class="hover:text-paytrel-navy">Electricity</a>
            <span>/</span>
            <span class="text-paytrel-evergreen">Receipt</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
            Electricity Token Receipt
        </h1>
        <p class="text-xs text-paytrel-steel mt-0.5">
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
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-paytrel-fog shadow-sm space-y-6 relative overflow-hidden">
        <!-- Top Geometric Brand Band -->
        <div class="h-2 w-full bg-gradient-to-r from-paytrel-navy via-paytrel-mint to-paytrel-evergreen absolute top-0 left-0"></div>

        <!-- Token Hero Box -->
        <div class="p-6 rounded-2xl bg-paytrel-navy text-white text-center space-y-2 relative overflow-hidden">
            <span class="text-xs font-bold uppercase tracking-widest text-paytrel-mint font-mono">20-Digit Recharge Token</span>
            <div class="text-2xl sm:text-3xl font-bold font-mono tracking-widest text-white select-all py-1">
                {{ $token }}
            </div>
            <div class="text-xs text-paytrel-fog">
                Generated Units: <strong class="text-paytrel-mint">{{ $units }} kWh</strong>
            </div>
        </div>

        <!-- Summary Details -->
        <div class="divide-y divide-paytrel-fog text-xs border-y border-paytrel-fog py-2">
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Transaction Reference</span>
                <span class="font-bold font-mono text-paytrel-navy select-all">{{ $transaction->reference }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Distribution Company</span>
                <span class="font-bold text-paytrel-navy">{{ $transaction->recipient_bank }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Meter Number</span>
                <span class="font-bold font-mono text-paytrel-navy">{{ $meterNo }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Customer Name</span>
                <span class="font-bold text-paytrel-navy">{{ $transaction->recipient_name }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Amount Paid</span>
                <span class="font-bold font-mono text-paytrel-navy">₦{{ number_format($transaction->amount, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Convenience Fee</span>
                <span class="font-bold font-mono text-paytrel-navy">₦{{ number_format($transaction->fee, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Total Deducted</span>
                <span class="font-bold font-mono text-paytrel-navy">₦{{ number_format($transaction->total_amount, 2) }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Date & Time</span>
                <span class="font-bold text-paytrel-navy">{{ $transaction->created_at->format('M d, Y • H:i:s') }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-paytrel-steel">Status</span>
                <span class="font-bold uppercase text-emerald-600">Generated & Active</span>
            </div>
        </div>

        <!-- Instructions -->
        <div class="p-4 rounded-2xl bg-paytrel-mist border border-paytrel-fog space-y-1 text-xs text-paytrel-steel">
            <span class="font-bold text-paytrel-navy block">How to load on your meter:</span>
            <p>1. Punch the 20-digit token numbers into your meter keypad.</p>
            <p>2. Press the blue or enter button.</p>
            <p>3. Your meter will beep and display the new units credited.</p>
        </div>

        <!-- Action Buttons -->
        <div class="pt-2 flex flex-col sm:flex-row items-center gap-3 no-print">
            <button type="button" onclick="window.print()" class="w-full sm:flex-1 py-3 text-center rounded-full border border-paytrel-fog text-paytrel-navy font-bold text-xs hover:bg-paytrel-mist transition flex items-center justify-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Print Token Receipt</span>
            </button>
            <a href="{{ route('app.services.electricity') }}" class="w-full sm:flex-1 py-3 text-center rounded-full bg-paytrel-navy hover:bg-paytrel-navy700 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-sm">
                <i data-lucide="arrow-left" class="w-4 h-4 text-paytrel-mint"></i>
                <span>Back to Electricity</span>
            </a>
        </div>
    </div>
</div>
@endsection
