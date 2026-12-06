@extends('layouts.webapp')

@section('title', 'Social Platforms — Social Boost — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.social.dashboard') }}" class="hover:text-ledgerpay-navy">Social Boost</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Platforms</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Supported Social Platforms
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Targeted distribution channels optimized for each platform's recommendation algorithms.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.social.catalogue') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="list" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>All Services</span>
            </a>
            <a href="{{ route('app.social.create-order') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>New Campaign</span>
            </a>
        </div>
    </div>

    <!-- Platform Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($platforms as $pName => $p)
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-ledgerpay-fog shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-6 group">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-white shadow-sm group-hover:scale-105 transition"
                             style="background-color: {{ $p['color'] }};">
                            <i data-lucide="{{ $p['icon'] }}" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[10px] px-2.5 py-1 rounded-full bg-emerald-50 text-ledgerpay-evergreen font-bold uppercase font-mono">
                            Compliant
                        </span>
                    </div>

                    <div>
                        <h2 class="font-sora font-bold text-xl text-ledgerpay-navy">{{ $p['name'] }}</h2>
                        <p class="text-xs text-ledgerpay-steel mt-0.5">{{ $p['tagline'] }}</p>
                    </div>

                    <!-- Services inside platform -->
                    <div class="space-y-2 pt-2 border-t border-ledgerpay-fog text-xs">
                        @foreach($p['services'] as $sKey => $s)
                            <div class="flex items-center justify-between py-1 text-ledgerpay-steel">
                                <span class="font-semibold text-ledgerpay-navy truncate max-w-[170px]">{{ $s['name'] }}</span>
                                <span class="font-mono text-[11px] font-bold text-ledgerpay-evergreen">₦{{ number_format($s['rate_per_1000']) }}/k</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-2 flex items-center gap-2">
                    <a href="{{ route('app.social.catalogue', ['platform' => $pName]) }}"
                       class="flex-1 py-2.5 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition">
                        View Packages
                    </a>
                    <a href="{{ route('app.social.create-order', ['platform' => $pName]) }}"
                       class="flex-1 py-2.5 text-center rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition shadow-sm">
                        Boost Now
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
