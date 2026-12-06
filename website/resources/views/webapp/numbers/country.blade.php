@extends('layouts.webapp')

@section('title', "Choose Service for {$country['name']} — Paytrel")

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider">
            <a href="{{ route('app.numbers.browse') }}" class="hover:text-paytrel-navy">Countries</a>
            <span>/</span>
            <span class="text-paytrel-evergreen">{{ $country['name'] }}</span>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-3xl">{{ $country['flag'] }}</span>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
                {{ $country['name'] }} Virtual Numbers
            </h1>
        </div>
        <p class="text-xs text-paytrel-steel">
            Country dialing prefix: <strong class="font-mono text-paytrel-navy">{{ $country['code'] }}</strong> • Current pool stock: <strong class="text-paytrel-evergreen">{{ $country['available'] }} numbers available</strong>
        </p>
    </div>

    <!-- Country Switcher Pills -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2">
        @foreach($countries as $cCode => $cData)
            <a href="{{ route('app.numbers.country', $cCode) }}" class="px-3 py-1.5 rounded-full text-xs font-bold transition flex items-center gap-1.5 shrink-0 {{ $selectedCode === $cCode ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white border border-paytrel-fog text-paytrel-steel hover:text-paytrel-navy' }}">
                <span>{{ $cData['flag'] }}</span>
                <span>{{ $cData['name'] }}</span>
            </a>
        @endforeach
    </div>

    <!-- Select Service -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-paytrel-fog shadow-sm space-y-5">
        <h3 class="text-sm font-bold font-sora text-paytrel-navy">Choose Targeted Service</h3>
        <p class="text-xs text-paytrel-steel">
            Select the verification service you plan to use with this {{ $country['name'] }} number.
        </p>

        <div class="space-y-3">
            @foreach($services as $sKey => $sVal)
                @php
                    $calculatedPrice = round($country['price'] * $sVal['multiplier'], 2);
                @endphp
                <a href="{{ route('app.numbers.details', ['country' => $selectedCode, 'service' => $sKey]) }}" class="p-4 rounded-2xl border border-paytrel-fog hover:border-paytrel-navy/40 hover:bg-paytrel-mist/40 transition flex items-center justify-between gap-4 block">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-paytrel-mist flex items-center justify-center text-paytrel-navy shrink-0 font-bold">
                            <i data-lucide="{{ $sKey === 'whatsapp' ? 'message-circle' : ($sKey === 'telegram' ? 'send' : 'shield-check') }}" class="w-5 h-5 text-paytrel-evergreen"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs font-sora text-paytrel-navy">{{ $sVal['name'] }}</h4>
                            <span class="text-[11px] text-paytrel-steel">{{ $sVal['badge'] }}</span>
                        </div>
                    </div>

                    <div class="text-right">
                        <div class="font-bold text-sm font-sora text-paytrel-navy">
                            ₦{{ number_format($calculatedPrice) }}
                        </div>
                        <span class="text-[10px] text-paytrel-steel">30-day rental</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
