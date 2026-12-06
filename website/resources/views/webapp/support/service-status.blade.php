@extends('layouts.webapp')

@section('title', 'Service Status - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.support.help') }}" class="hover:text-ledgerpay-navy">Support</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Systems Health</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Service Status & Switch Health</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Live operational performance of the LedgerPay engine, interbank switches, and third-party telecom aggregators.</p>
        </div>

        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Live Telemetry · Updated Every 60s</span>
        </div>
    </div>

    @include('webapp.support._nav')

    <!-- Status Banner (Page 119: Service Status) -->
    <div class="p-6 md:p-8 rounded-3xl bg-emerald-600 text-white shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center shrink-0">
                <i data-lucide="check-circle-2" class="w-8 h-8 text-white"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold font-sora">All Systems Fully Operational</h2>
                <p class="text-xs text-white/80 mt-1">Interbank transfers, bill payments, and card issuances are executing with zero upstream outages.</p>
            </div>
        </div>

        <div class="flex items-center gap-6 text-center border-t md:border-t-0 md:border-l border-white/20 pt-4 md:pt-0 md:pl-6">
            <div>
                <span class="text-xs uppercase text-white/80 block">Average Latency</span>
                <span class="text-xl font-mono font-bold mt-0.5 block">115ms</span>
            </div>
            <div>
                <span class="text-xs uppercase text-white/80 block">30-Day Uptime</span>
                <span class="text-xl font-mono font-bold mt-0.5 block">99.98%</span>
            </div>
        </div>
    </div>

    <!-- Switch Components Grid -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm overflow-hidden">
        <div class="p-6 border-b border-ledgerpay-cloud">
            <h3 class="text-base font-bold font-sora text-ledgerpay-navy">Platform & Gateway Breakdown</h3>
            <p class="text-xs text-ledgerpay-steel mt-0.5">Independent health checks across core financial rails.</p>
        </div>

        <div class="divide-y divide-ledgerpay-cloud">
            @foreach($services as $srv)
            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-ledgerpay-mist/20 transition">
                <div class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-emerald-500 shrink-0"></span>
                    <div>
                        <div class="font-bold text-sm text-ledgerpay-navy">{{ $srv['name'] }}</div>
                        <div class="text-xs text-ledgerpay-steel">Response time: {{ $srv['latency'] }}</div>
                    </div>
                </div>

                <div class="flex items-center gap-4 text-xs">
                    <span class="text-ledgerpay-steel font-medium">Uptime: <strong class="text-ledgerpay-navy">{{ $srv['uptime'] }}</strong></span>
                    <span class="px-2.5 py-1 rounded-full font-bold bg-emerald-100 text-emerald-800">
                        {{ $srv['status'] }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Scheduled Maintenance Card -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy shrink-0">
            <i data-lucide="calendar" class="w-5 h-5 text-ledgerpay-steel"></i>
        </div>
        <div class="text-xs text-ledgerpay-steel leading-relaxed">
            <span class="font-bold text-ledgerpay-navy text-sm block">Upcoming Scheduled Maintenance</span>
            <div>No scheduled maintenance windows are planned for this week. Standard automated switch reconciliations execute daily at 02:00 WAT with zero customer downtime.</div>
        </div>
    </div>
</div>
@endsection
