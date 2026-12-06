@extends('layouts.webapp')

@section('title', 'Data Bundles — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-ledgerpay-navy">Dashboard</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Internet Data</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Data Dashboard
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Browse, compare and activate SME and direct data packages instantly across all carriers.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.services.airtime') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="smartphone" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>Switch to Airtime</span>
            </a>
            <a href="{{ route('app.services.data.buy') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-mint text-ledgerpay-navy font-bold text-xs hover:bg-emerald-200 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>Instant Buy Data</span>
            </a>
        </div>
    </div>

    <!-- Carrier Tabs & Available Plans -->
    <div x-data="{ activeNetwork: 'MTN' }" class="space-y-6">
        <!-- Carrier Selection Pills -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
            @foreach($networks as $net)
                @php
                    $colors = [
                        'MTN' => 'bg-amber-400 text-amber-950',
                        'Airtel' => 'bg-red-500 text-white',
                        'Glo' => 'bg-emerald-600 text-white',
                        '9mobile' => 'bg-lime-700 text-white',
                    ];
                @endphp
                <button type="button" @click="activeNetwork = '{{ $net }}'"
                        :class="activeNetwork === '{{ $net }}' ? 'border-ledgerpay-navy bg-ledgerpay-navy text-white shadow-sm' : 'border-ledgerpay-fog bg-white text-ledgerpay-navy hover:bg-ledgerpay-mist'"
                        class="px-5 py-2.5 rounded-full border font-bold text-xs transition flex items-center gap-2.5 shrink-0">
                    <span class="w-2.5 h-2.5 rounded-full {{ $colors[$net] ?? 'bg-ledgerpay-mint' }}"></span>
                    <span>{{ $net }} Data</span>
                </button>
            @endforeach
        </div>

        <!-- Plans Grid per Network -->
        @foreach($dataPlans as $net => $plans)
            <div x-show="activeNetwork === '{{ $net }}'" x-cloak class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-sora font-bold text-lg text-ledgerpay-navy">{{ $net }} Broadband & Mobile Bundles</h2>
                        <p class="text-xs text-ledgerpay-steel">Instant provisioning directly to your SIM.</p>
                    </div>
                    <span class="text-xs font-semibold text-ledgerpay-steel">{{ count($plans) }} Plans Available</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($plans as $p)
                        <div class="bg-white rounded-3xl p-6 border border-ledgerpay-fog shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4 relative overflow-hidden group">
                            <!-- Background accent glow -->
                            <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-ledgerpay-mint/10 rounded-full group-hover:scale-150 transition pointer-events-none"></div>

                            <div class="space-y-2 relative z-10">
                                <div class="flex items-center justify-between">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-ledgerpay-mist text-ledgerpay-steel border border-ledgerpay-fog">
                                        {{ $p['validity'] }}
                                    </span>
                                    <span class="text-xs font-bold text-ledgerpay-evergreen flex items-center gap-1">
                                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                        Instant
                                    </span>
                                </div>
                                <h3 class="font-sora font-bold text-xl text-ledgerpay-navy">{{ $p['data'] }}</h3>
                                <p class="text-xs text-ledgerpay-steel font-medium">{{ $p['name'] }}</p>
                            </div>

                            <div class="pt-4 border-t border-ledgerpay-fog flex items-center justify-between relative z-10">
                                <div>
                                    <span class="text-[10px] text-ledgerpay-steel uppercase font-semibold block">Price</span>
                                    <span class="font-mono font-bold text-lg text-ledgerpay-navy">₦{{ number_format($p['price'], 2) }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('app.services.data.details', $p['id']) }}" class="p-2 rounded-full border border-ledgerpay-fog text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-mist transition" title="Plan Details">
                                        <i data-lucide="info" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('app.services.data.buy', ['plan' => $p['id'], 'network' => $net]) }}" class="px-4 py-2 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition flex items-center gap-1 shadow-sm">
                                        <span>Buy</span>
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Recent Data Purchases -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-ledgerpay-fog shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-sora font-bold text-base text-ledgerpay-navy">Recent Data Bundle Purchases</h3>
            <a href="{{ route('app.activity') }}" class="text-xs text-ledgerpay-evergreen font-bold hover:underline">View All</a>
        </div>

        @if($recentData->isEmpty())
            <div class="py-8 text-center space-y-2">
                <i data-lucide="wifi-off" class="w-8 h-8 text-ledgerpay-steel/40 mx-auto"></i>
                <p class="text-xs text-ledgerpay-steel">No recent data purchases recorded yet.</p>
            </div>
        @else
            <div class="divide-y divide-ledgerpay-fog">
                @foreach($recentData as $tx)
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-emerald-50 text-ledgerpay-evergreen flex items-center justify-center shrink-0">
                                <i data-lucide="wifi" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-ledgerpay-navy">{{ $tx->title }}</div>
                                <div class="text-[10px] text-ledgerpay-steel">{{ $tx->description }} &bull; {{ $tx->created_at->format('M d, Y H:i') }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold font-mono text-ledgerpay-navy">₦{{ number_format($tx->amount, 2) }}</div>
                            <span class="text-[10px] font-bold text-emerald-600 uppercase">Success</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
