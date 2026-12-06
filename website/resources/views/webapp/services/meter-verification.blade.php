@extends('layouts.webapp')

@section('title', 'Meter Verification — LedgerPay')

@section('content')
<div class="max-w-xl mx-auto space-y-7">
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.electricity') }}" class="hover:text-ledgerpay-navy">Electricity</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Meter Validation</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Meter Verification Details
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Confirmed identity records linked with the electricity distribution company.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6">
        <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200">
            <div class="w-10 h-10 rounded-full bg-ledgerpay-evergreen text-white flex items-center justify-center shrink-0">
                <i data-lucide="check" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="text-xs font-bold text-ledgerpay-evergreen uppercase tracking-wider">Meter Active & Verified</span>
                <p class="text-xs text-ledgerpay-navy font-semibold">Account status is in good standing with {{ $disco }}.</p>
            </div>
        </div>

        <div class="divide-y divide-ledgerpay-fog text-xs">
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Distribution Company</span>
                <span class="font-bold text-ledgerpay-navy">{{ $disco }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Meter Number</span>
                <span class="font-bold font-mono text-ledgerpay-navy">{{ $meterNumber }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Registered Customer</span>
                <span class="font-bold text-ledgerpay-navy">{{ $customerName }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Service Address</span>
                <span class="font-bold text-ledgerpay-navy text-right max-w-[260px]">{{ $address }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-ledgerpay-steel">Minimum Purchase</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦1,000.00</span>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <a href="{{ route('app.services.electricity') }}" class="flex-1 py-3 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition">
                Back to Dashboard
            </a>
            <a href="{{ route('app.services.electricity.pay', ['disco' => $disco, 'meter' => $meterNumber]) }}" class="flex-1 py-3 text-center rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition shadow-sm">
                Proceed to Payment
            </a>
        </div>
    </div>
</div>
@endsection
