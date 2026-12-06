@extends('layouts.webapp')

@section('title', 'Cable TV Dashboard — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-ledgerpay-navy">Dashboard</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Cable TV</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Cable TV Dashboard
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Instant subscription renewal and package upgrade for DStv, GOtv, and StarTimes decoders.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.services.electricity') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>Switch to Electricity</span>
            </a>
            <a href="{{ route('app.services.cable.subscribe') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="tv" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Subscribe TV</span>
            </a>
        </div>
    </div>

    <!-- Supported Providers Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($providers as $pKey => $pData)
            @php
                $badges = [
                    'DStv' => ['bg' => 'bg-blue-600', 'color' => 'text-blue-600'],
                    'GOtv' => ['bg' => 'bg-emerald-600', 'color' => 'text-emerald-600'],
                    'StarTimes' => ['bg' => 'bg-orange-600', 'color' => 'text-orange-600'],
                ];
                $b = $badges[$pKey] ?? ['bg' => 'bg-ledgerpay-navy', 'color' => 'text-ledgerpay-navy'];
            @endphp
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-ledgerpay-fog shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-6 group">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl {{ $b['bg'] }} text-white flex items-center justify-center font-bold font-sora text-sm shadow-sm group-hover:scale-105 transition">
                            <i data-lucide="tv" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[10px] px-2.5 py-1 rounded-full bg-emerald-50 text-ledgerpay-evergreen font-bold uppercase">
                            Instant Signal
                        </span>
                    </div>

                    <div>
                        <h3 class="font-sora font-bold text-lg text-ledgerpay-navy group-hover:text-ledgerpay-evergreen transition">{{ $pData['name'] }}</h3>
                        <p class="text-xs text-ledgerpay-steel">{{ count($pData['packages']) }} Available Subscription Bouquets</p>
                    </div>

                    <!-- Top 3 Packages Preview -->
                    <div class="space-y-2 pt-2 border-t border-ledgerpay-fog text-xs">
                        @foreach(array_slice($pData['packages'], 0, 3) as $pkg)
                            <div class="flex justify-between items-center text-ledgerpay-steel">
                                <span class="font-medium truncate max-w-[150px]">{{ $pkg['name'] }}</span>
                                <span class="font-mono font-bold text-ledgerpay-navy">₦{{ number_format($pkg['price'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('app.services.cable.subscribe', ['provider' => $pKey]) }}"
                   class="w-full py-3 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-sm">
                    <span>Manage & Subscribe</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Saved Decoders / Smartcards -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-ledgerpay-fog shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="bookmark" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <h3 class="font-sora font-bold text-base text-ledgerpay-navy">Saved Decoders & Smartcards ({{ $savedDecoders->count() }})</h3>
            </div>
            <a href="{{ route('app.services.cable.subscribe') }}" class="text-xs text-ledgerpay-evergreen font-bold hover:underline">+ New Smartcard</a>
        </div>

        @if($savedDecoders->isEmpty())
            <div class="py-8 text-center space-y-2">
                <i data-lucide="credit-card" class="w-8 h-8 text-ledgerpay-steel/40 mx-auto"></i>
                <p class="text-xs text-ledgerpay-steel">No saved decoders. When you renew a decoder and choose to save it, it will appear here for fast recharges.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($savedDecoders as $sd)
                    <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog flex items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-bold text-ledgerpay-navy">{{ $sd->customer_name }}</div>
                            <div class="text-[11px] font-mono text-ledgerpay-steel">{{ $sd->smartcard_number }} &bull; {{ $sd->provider }}</div>
                        </div>
                        <a href="{{ route('app.services.cable.subscribe', ['provider' => $sd->provider, 'smartcard' => $sd->smartcard_number]) }}"
                           class="px-3 py-1.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition">
                            Renew
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
