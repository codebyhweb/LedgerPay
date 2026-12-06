@extends('layouts.webapp')

@section('title', 'Virtual Phone Numbers — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-ledgerpay-navy">Dashboard</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Virtual Numbers</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Virtual Phone Numbers
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Lease dedicated international virtual numbers for team messaging, online service logins and SMS authentication.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.numbers.inbox') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="message-square" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>SMS Inbox</span>
                @if($unreadCount > 0)
                    <span class="w-2 h-2 rounded-full bg-ledgerpay-mint"></span>
                @endif
            </a>
            <a href="{{ route('app.numbers.browse') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Get a Number</span>
            </a>
        </div>
    </div>

    <!-- Regulatory Compliance Banner (Strict PRD Compliance) -->
    <div class="p-4 rounded-2xl bg-ledgerpay-navy text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-md">
        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-ledgerpay-mint text-ledgerpay-navy">
                    Compliance & Acceptable Use
                </span>
                <span class="text-xs text-ledgerpay-fog font-semibold">Strict Law Enforcement Standards</span>
            </div>
            <h3 class="font-bold font-sora text-sm text-white">Authorized Communication & Verification Only</h3>
            <p class="text-xs text-ledgerpay-fog max-w-2xl leading-relaxed">
                LedgerPay virtual numbers are provided in accordance with global telecom carrier policies. These numbers must never be used to evade regulatory KYC, spoof identities, or bypass platform bans.
            </p>
        </div>
        <div class="shrink-0">
            <a href="{{ route('terms') }}" target="_blank" class="text-xs font-bold text-ledgerpay-mint hover:underline">
                Acceptable Use Policy &rarr;
            </a>
        </div>
    </div>

    <!-- Top Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-white border border-ledgerpay-fog shadow-sm space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-steel">Active Numbers</span>
            <div class="text-2xl font-bold font-sora text-ledgerpay-navy">
                {{ $activeNumbers->count() }}
            </div>
            <span class="text-[10px] text-ledgerpay-steel block">Currently receiving SMS</span>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-ledgerpay-fog shadow-sm space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-steel">Supported Countries</span>
            <div class="text-2xl font-bold font-sora text-ledgerpay-navy">
                {{ $totalCountries }} Countries
            </div>
            <span class="text-[10px] text-ledgerpay-steel block">{{ $totalStock }} numbers ready for instant lease</span>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-ledgerpay-fog shadow-sm space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-steel">Unread SMS Messages</span>
            <div class="text-2xl font-bold font-sora text-ledgerpay-evergreen">
                {{ $unreadCount }}
            </div>
            <span class="text-[10px] text-ledgerpay-steel block">Stored in your private inbox</span>
        </div>
    </div>

    <!-- Active Numbers Section -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold font-sora text-ledgerpay-navy">Your Active Leased Numbers</h3>
            <a href="{{ route('app.numbers.active') }}" class="text-xs font-bold text-ledgerpay-evergreen hover:underline">
                Manage Active Numbers &rarr;
            </a>
        </div>

        @if($activeNumbers->isEmpty())
            <div class="py-8 text-center space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist text-ledgerpay-steel flex items-center justify-center mx-auto">
                    <i data-lucide="smartphone" class="w-6 h-6"></i>
                </div>
                <h4 class="font-bold text-xs font-sora text-ledgerpay-navy">No Active Numbers</h4>
                <p class="text-xs text-ledgerpay-steel max-w-sm mx-auto">
                    Select a country and service to lease your first dedicated private number starting at ₦2,200/month.
                </p>
                <a href="{{ route('app.numbers.browse') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition">
                    <i data-lucide="plus" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                    <span>Browse Countries</span>
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($activeNumbers as $num)
                    <div class="p-4 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/40 space-y-3 hover:border-ledgerpay-navy/30 transition">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="text-2xl">{{ $num->flag_emoji }}</span>
                                <div>
                                    <h4 class="font-mono font-bold text-sm text-ledgerpay-navy">{{ $num->phone_number }}</h4>
                                    <span class="text-[10px] text-ledgerpay-steel">{{ $num->country_name }} • {{ $num->service_name }}</span>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-ledgerpay-evergreen">
                                Active
                            </span>
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1 border-t border-ledgerpay-fog/60">
                            <span class="text-ledgerpay-steel text-[11px]">
                                Expires in: <strong class="text-ledgerpay-navy">{{ $num->expires_at->diffForHumans(['parts' => 2]) }}</strong>
                            </span>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('app.numbers.inbox', $num->id) }}" class="px-3 py-1 rounded-lg bg-ledgerpay-navy text-white font-bold text-[11px] hover:bg-ledgerpay-navy700 transition flex items-center gap-1">
                                    <i data-lucide="inbox" class="w-3 h-3 text-ledgerpay-mint"></i>
                                    <span>Inbox</span>
                                </a>
                                <a href="{{ route('app.numbers.manage', $num->id) }}" class="px-2 py-1 rounded-lg bg-white border border-ledgerpay-fog text-ledgerpay-navy font-semibold text-[11px] hover:bg-ledgerpay-mist transition">
                                    Manage
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Country Catalog Quick Selection -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold font-sora text-ledgerpay-navy">Available Countries</h3>
            <a href="{{ route('app.numbers.browse') }}" class="text-xs font-bold text-ledgerpay-evergreen hover:underline">
                View Full Catalog &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($countries as $code => $c)
                <a href="{{ route('app.numbers.country', $code) }}" class="p-4 rounded-2xl border border-ledgerpay-fog hover:border-ledgerpay-navy/40 hover:bg-ledgerpay-mist/40 transition text-center space-y-1 block">
                    <span class="text-3xl block">{{ $c['flag'] }}</span>
                    <h4 class="font-bold text-xs font-sora text-ledgerpay-navy">{{ $c['name'] }}</h4>
                    <span class="text-[10px] font-mono text-ledgerpay-steel block">{{ $c['code'] }} • {{ $c['available'] }} in stock</span>
                    <span class="text-xs font-bold font-sora text-ledgerpay-evergreen block pt-1">From ₦{{ number_format($c['price']) }}/mo</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
