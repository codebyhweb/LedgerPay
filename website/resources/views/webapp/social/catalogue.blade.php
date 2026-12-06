@extends('layouts.webapp')

@section('title', 'Service Catalogue — Social Boost — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.social.dashboard') }}" class="hover:text-ledgerpay-navy">Social Boost</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Catalogue</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Service Catalogue & Pricing
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Transparent per-unit pricing, guaranteed delivery speeds, and platform compliance terms.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.social.create-order') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="sparkles" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Launch Boost Order</span>
            </a>
        </div>
    </div>

    <!-- Platform Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
        <a href="{{ route('app.social.catalogue') }}"
           class="px-5 py-2.5 rounded-full font-bold text-xs transition shrink-0 {{ !request('platform') || request('platform') === 'All' ? 'bg-ledgerpay-navy text-white' : 'bg-white border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist' }}">
            All Platforms ({{ count($allServices) }})
        </a>
        @foreach($platforms as $pName => $p)
            <a href="{{ route('app.social.catalogue', ['platform' => $pName]) }}"
               class="px-5 py-2.5 rounded-full font-bold text-xs transition flex items-center gap-2 shrink-0 {{ request('platform') === $pName ? 'bg-ledgerpay-navy text-white' : 'bg-white border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist' }}">
                <span>{{ $pName }}</span>
                <span class="text-[10px] opacity-75">({{ count($p['services']) }})</span>
            </a>
        @endforeach
    </div>

    <!-- Catalogue Table / Cards -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm overflow-hidden">
        <div class="p-6 border-b border-ledgerpay-fog flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-sora font-bold text-base text-ledgerpay-navy">Available Promotional Packages</h2>
                <p class="text-xs text-ledgerpay-steel">Safe drip feed or instant propagation based on carrier algorithm.</p>
            </div>
            <span class="text-xs font-semibold text-ledgerpay-steel font-mono">Real-time Rates</span>
        </div>

        <div class="divide-y divide-ledgerpay-fog">
            @php
                $servicesToShow = request('platform') && isset($platforms[request('platform')])
                    ? array_filter($allServices, fn($s) => $s['platform'] === request('platform'))
                    : $allServices;
            @endphp

            @foreach($servicesToShow as $svc)
                <div class="p-5 sm:p-6 hover:bg-ledgerpay-mist/40 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1.5 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-ledgerpay-mist border border-ledgerpay-fog text-ledgerpay-navy">
                                {{ $svc['platform'] }}
                            </span>
                            <span class="text-xs text-ledgerpay-evergreen font-bold flex items-center gap-1">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                Policy Safe
                            </span>
                        </div>
                        <h3 class="font-sora font-bold text-base text-ledgerpay-navy">{{ $svc['name'] }}</h3>
                        <div class="flex flex-wrap items-center gap-3 text-xs text-ledgerpay-steel">
                            <span>Speed: <strong class="text-ledgerpay-navy">{{ $svc['speed'] }}</strong></span>
                            <span>&bull;</span>
                            <span>Min: <strong class="text-ledgerpay-navy font-mono">{{ number_format($svc['min']) }}</strong></span>
                            <span>&bull;</span>
                            <span>Max: <strong class="text-ledgerpay-navy font-mono">{{ number_format($svc['max']) }}</strong></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-5 pt-3 sm:pt-0 border-t sm:border-0 border-ledgerpay-fog">
                        <div class="text-left sm:text-right">
                            <span class="text-[10px] uppercase font-semibold text-ledgerpay-steel block">Rate per 1,000</span>
                            <span class="font-mono font-bold text-base text-ledgerpay-navy">₦{{ number_format($svc['rate'], 2) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('app.social.service-details', ['platform' => $svc['platform'], 'service' => $svc['key']]) }}"
                               class="p-2 rounded-full border border-ledgerpay-fog text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-white transition" title="Details">
                                <i data-lucide="info" class="w-4 h-4"></i>
                            </a>
                            <a href="{{ route('app.social.create-order', ['platform' => $svc['platform'], 'service' => $svc['key']]) }}"
                               class="px-4 py-2 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition shadow-sm">
                                Order Now
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
