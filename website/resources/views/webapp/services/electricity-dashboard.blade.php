@extends('layouts.webapp')

@section('title', 'Electricity Dashboard — Paytrel')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-paytrel-navy">Dashboard</a>
                <span>/</span>
                <span class="text-paytrel-evergreen">Utilities</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
                Electricity Dashboard
            </h1>
            <p class="text-xs text-paytrel-steel mt-0.5">
                Generate prepaid meter tokens and pay postpaid bills for all Nigerian DISCOs instantly.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.services.cable') }}" class="px-4 py-2.5 rounded-full bg-white border border-paytrel-fog text-paytrel-navy font-bold text-xs hover:bg-paytrel-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="tv" class="w-4 h-4 text-paytrel-evergreen"></i>
                <span>Switch to Cable TV</span>
            </a>
            <a href="{{ route('app.services.electricity.pay') }}" class="px-4 py-2.5 rounded-full bg-paytrel-navy text-white font-bold text-xs hover:bg-paytrel-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="zap" class="w-4 h-4 text-paytrel-mint"></i>
                <span>Pay Electricity</span>
            </a>
        </div>
    </div>

    <!-- Supported Electricity DISCOs Grid -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-sora font-bold text-base text-paytrel-navy">Select Distribution Company (DISCO)</h2>
            <span class="text-xs text-paytrel-steel font-semibold">8 Supported DISCOs Nationwide</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($discos as $code => $disco)
                <a href="{{ route('app.services.electricity.pay', ['disco' => $code]) }}"
                   class="bg-white rounded-3xl p-5 border border-paytrel-fog hover:border-paytrel-mint shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4 group">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200/50 flex items-center justify-center font-bold font-sora text-sm shadow-sm group-hover:scale-105 transition">
                            <i data-lucide="zap" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-50 text-paytrel-evergreen font-bold uppercase">Online</span>
                    </div>

                    <div class="space-y-1">
                        <h3 class="font-sora font-bold text-sm text-paytrel-navy group-hover:text-paytrel-evergreen transition">{{ $disco['name'] }}</h3>
                        <p class="text-[11px] text-paytrel-steel leading-snug">{{ $disco['coverage'] }}</p>
                    </div>

                    <div class="pt-3 border-t border-paytrel-fog flex items-center justify-between text-xs font-semibold text-paytrel-navy">
                        <span>Prepaid / Postpaid</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-paytrel-steel group-hover:text-paytrel-navy group-hover:translate-x-1 transition"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Saved Meters Section -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-paytrel-fog shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="bookmark" class="w-4 h-4 text-paytrel-evergreen"></i>
                <h3 class="font-sora font-bold text-base text-paytrel-navy">Saved Meters ({{ $savedMeters->count() }})</h3>
            </div>
            <a href="{{ route('app.services.electricity.pay') }}" class="text-xs text-paytrel-evergreen font-bold hover:underline">+ New Meter</a>
        </div>

        @if($savedMeters->isEmpty())
            <div class="py-8 text-center space-y-2">
                <i data-lucide="gauge" class="w-8 h-8 text-paytrel-steel/40 mx-auto"></i>
                <p class="text-xs text-paytrel-steel">No saved electricity meters yet. Your frequently recharged meters will appear here.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($savedMeters as $sm)
                    <div class="p-4 rounded-2xl bg-paytrel-mist border border-paytrel-fog flex items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-bold text-paytrel-navy">{{ $sm->customer_name }}</div>
                            <div class="text-[11px] font-mono text-paytrel-steel">{{ $sm->meter_number }} &bull; {{ $sm->disco_name }}</div>
                            <div class="text-[10px] text-paytrel-steel capitalize">{{ $sm->meter_type }}</div>
                        </div>
                        <a href="{{ route('app.services.electricity.pay', ['disco' => $sm->disco_name, 'meter' => $sm->meter_number, 'type' => $sm->meter_type]) }}"
                           class="px-3 py-1.5 rounded-full bg-paytrel-navy hover:bg-paytrel-navy700 text-white font-bold text-xs transition">
                            Pay
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
