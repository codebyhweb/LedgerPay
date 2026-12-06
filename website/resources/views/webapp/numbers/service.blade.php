@extends('layouts.webapp')

@section('title', "Configure Service — {$service['name']} — Paytrel")

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider">
            <a href="{{ route('app.numbers.browse') }}" class="hover:text-paytrel-navy">Virtual Numbers</a>
            <span>/</span>
            <span class="text-paytrel-evergreen">Configure Service</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
            Configure {{ $service['name'] }}
        </h1>
        <p class="text-xs text-paytrel-steel">
            Destination: {{ $country['flag'] }} {{ $country['name'] }} ({{ $country['code'] }})
        </p>
    </div>

    <!-- Configuration Card -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-paytrel-fog shadow-sm space-y-6">
        <div class="flex items-center justify-between p-4 rounded-2xl bg-paytrel-mist border border-paytrel-fog">
            <div class="flex items-center gap-3">
                <span class="text-2xl">{{ $country['flag'] }}</span>
                <div>
                    <h3 class="font-bold text-xs font-sora text-paytrel-navy">{{ $service['name'] }}</h3>
                    <span class="text-[11px] text-paytrel-steel">{{ $country['name'] }} Carrier Routing</span>
                </div>
            </div>
            <div class="text-right">
                <span class="text-xs font-bold font-sora text-paytrel-navy">₦{{ number_format($price) }}</span>
                <span class="text-[10px] text-paytrel-steel block">30 days</span>
            </div>
        </div>

        <div class="space-y-3">
            <h4 class="text-xs font-bold uppercase tracking-wider text-paytrel-steel">Supported Features</h4>
            <div class="space-y-2 text-xs">
                <div class="flex items-center gap-2 text-paytrel-navy">
                    <i data-lucide="check" class="w-4 h-4 text-paytrel-evergreen"></i>
                    <span>Inbound SMS reception directly to Paytrel inbox</span>
                </div>
                <div class="flex items-center gap-2 text-paytrel-navy">
                    <i data-lucide="check" class="w-4 h-4 text-paytrel-evergreen"></i>
                    <span>Automatic OTP token detection and 1-click clipboard copy</span>
                </div>
                <div class="flex items-center gap-2 text-paytrel-navy">
                    <i data-lucide="check" class="w-4 h-4 text-paytrel-evergreen"></i>
                    <span>Auto-renew and lease extension options available anytime</span>
                </div>
            </div>
        </div>

        <div class="pt-2">
            <a href="{{ route('app.numbers.details', ['country' => $countryCode, 'service' => $serviceKey]) }}" class="w-full py-3 px-6 rounded-full bg-paytrel-navy text-white text-xs font-bold hover:bg-paytrel-navy700 transition flex items-center justify-center gap-2 shadow-md">
                <span>Proceed to Number Specifications</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-paytrel-mint"></i>
            </a>
        </div>
    </div>
</div>
@endsection
