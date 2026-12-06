@extends('layouts.webapp')

@section('title', 'Electricity Dashboard — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-ledgerpay-navy">Dashboard</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Utilities</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Electricity Dashboard
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Generate prepaid meter tokens and pay postpaid bills for all Nigerian DISCOs instantly.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.services.cable') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="tv" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>Switch to Cable TV</span>
            </a>
            <a href="{{ route('app.services.electricity.pay') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Pay Electricity</span>
            </a>
        </div>
    </div>

    <!-- Supported Electricity DISCOs Grid -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-sora font-bold text-base text-ledgerpay-navy">Select Distribution Company (DISCO)</h2>
            <span class="text-xs text-ledgerpay-steel font-semibold">8 Supported DISCOs Nationwide</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($discos as $code => $disco)
                <a href="{{ route('app.services.electricity.pay', ['disco' => $code]) }}"
                   class="bg-white rounded-3xl p-5 border border-ledgerpay-fog hover:border-ledgerpay-mint shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4 group">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200/50 flex items-center justify-center font-bold font-sora text-sm shadow-sm group-hover:scale-105 transition">
                            <i data-lucide="zap" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-50 text-ledgerpay-evergreen font-bold uppercase">Online</span>
                    </div>

                    <div class="space-y-1">
                        <h3 class="font-sora font-bold text-sm text-ledgerpay-navy group-hover:text-ledgerpay-evergreen transition">{{ $disco['name'] }}</h3>
                        <p class="text-[11px] text-ledgerpay-steel leading-snug">{{ $disco['coverage'] }}</p>
                    </div>

                    <div class="pt-3 border-t border-ledgerpay-fog flex items-center justify-between text-xs font-semibold text-ledgerpay-navy">
                        <span>Prepaid / Postpaid</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-ledgerpay-steel group-hover:text-ledgerpay-navy group-hover:translate-x-1 transition"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Saved Meters Section -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-ledgerpay-fog shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="bookmark" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <h3 class="font-sora font-bold text-base text-ledgerpay-navy">Saved Meters ({{ $savedMeters->count() }})</h3>
            </div>
            <a href="{{ route('app.services.electricity.pay') }}" class="text-xs text-ledgerpay-evergreen font-bold hover:underline">+ New Meter</a>
        </div>

        @if($savedMeters->isEmpty())
            <div class="py-8 text-center space-y-2">
                <i data-lucide="gauge" class="w-8 h-8 text-ledgerpay-steel/40 mx-auto"></i>
                <p class="text-xs text-ledgerpay-steel">No saved electricity meters yet. Your frequently recharged meters will appear here.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($savedMeters as $sm)
                    <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog flex items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-bold text-ledgerpay-navy">{{ $sm->customer_name }}</div>
                            <div class="text-[11px] font-mono text-ledgerpay-steel">{{ $sm->meter_number }} &bull; {{ $sm->disco_name }}</div>
                            <div class="text-[10px] text-ledgerpay-steel capitalize">{{ $sm->meter_type }}</div>
                        </div>
                        <a href="{{ route('app.services.electricity.pay', ['disco' => $sm->disco_name, 'meter' => $sm->meter_number, 'type' => $sm->meter_type]) }}"
                           class="px-3 py-1.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition">
                            Pay
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
