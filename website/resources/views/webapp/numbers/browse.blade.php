@extends('layouts.webapp')

@section('title', 'Browse Virtual Numbers — LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.numbers.dashboard') }}" class="hover:text-ledgerpay-navy">Virtual Numbers</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Browse</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Browse Virtual Numbers
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Choose a country and supported service type to lease a private phone number.
            </p>
        </div>

        <a href="{{ route('app.numbers.inbox') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="inbox" class="w-4 h-4 text-ledgerpay-steel"></i>
            <span>Open SMS Inbox</span>
        </a>
    </div>

    <!-- Supported Countries Grid -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
        <h3 class="text-sm font-bold font-sora text-ledgerpay-navy">Select a Country Destination</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($countries as $code => $c)
                <div class="p-5 rounded-2xl border border-ledgerpay-fog hover:border-ledgerpay-navy/40 transition flex flex-col justify-between space-y-3 bg-ledgerpay-mist/30">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">{{ $c['flag'] }}</span>
                        <div>
                            <h4 class="font-bold text-xs font-sora text-ledgerpay-navy">{{ $c['name'] }}</h4>
                            <span class="text-[10px] font-mono text-ledgerpay-steel">{{ $c['code'] }} • {{ $c['available'] }} Available</span>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-between border-t border-ledgerpay-fog/60 pt-3">
                        <span class="font-bold text-xs text-ledgerpay-navy font-sora">₦{{ number_format($c['price']) }}</span>
                        <span class="text-[10px] text-ledgerpay-steel">/30-day lease</span>
                    </div>
                    <a href="{{ route('app.numbers.country', $code) }}" class="w-full py-2 text-center rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition">
                        Select {{ $c['name'] }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Supported Verification Services -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
        <h3 class="text-sm font-bold font-sora text-ledgerpay-navy">Supported Verification & Messaging Services</h3>
        <p class="text-xs text-ledgerpay-steel">All numbers provide reliable real-time inbound SMS receiving for these platforms:</p>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            @foreach($services as $key => $srv)
                <div class="p-3.5 rounded-2xl border border-ledgerpay-fog flex items-center justify-between bg-ledgerpay-mist/20">
                    <div>
                        <h4 class="font-bold text-xs text-ledgerpay-navy">{{ $srv['name'] }}</h4>
                        <span class="text-[10px] text-ledgerpay-steel">{{ $srv['badge'] }}</span>
                    </div>
                    <i data-lucide="check-circle" class="w-4 h-4 text-ledgerpay-evergreen shrink-0"></i>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
