@extends('layouts.webapp')

@section('title', 'Active Numbers — LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.numbers.dashboard') }}" class="hover:text-ledgerpay-navy">Virtual Numbers</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Active Numbers</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Active Numbers
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Manage your currently leased numbers, view days remaining, and configure renewals.
            </p>
        </div>

        <a href="{{ route('app.numbers.browse') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
            <span>Lease New Number</span>
        </a>
    </div>

    <!-- Active Numbers Grid -->
    @if($numbers->isEmpty())
        <div class="p-12 text-center rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-3">
            <i data-lucide="phone-off" class="w-10 h-10 text-ledgerpay-steel/40 mx-auto"></i>
            <h3 class="font-bold text-sm text-ledgerpay-navy font-sora">No Currently Active Numbers</h3>
            <p class="text-xs text-ledgerpay-steel max-w-sm mx-auto">
                You have no active leases. Browse available countries to get a new dedicated virtual number.
            </p>
            <a href="{{ route('app.numbers.browse') }}" class="inline-block px-5 py-2.5 rounded-full bg-ledgerpay-navy text-white text-xs font-bold">
                Browse Numbers
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($numbers as $num)
                <div class="p-5 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm flex flex-col justify-between space-y-4 hover:border-ledgerpay-navy/30 transition">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <span class="text-3xl">{{ $num->flag_emoji }}</span>
                            <div>
                                <h3 class="font-mono font-bold text-sm text-ledgerpay-navy">{{ $num->phone_number }}</h3>
                                <p class="text-xs text-ledgerpay-steel">{{ $num->country_name }} • {{ $num->service_name }}</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-ledgerpay-evergreen">
                            Active
                        </span>
                    </div>

                    <div class="flex items-baseline justify-between border-t border-b border-ledgerpay-fog/60 py-3 text-xs">
                        <div>
                            <span class="text-[10px] uppercase text-ledgerpay-steel block">Expires</span>
                            <strong class="font-sora text-ledgerpay-navy">{{ $num->expires_at->format('M d, Y') }}</strong>
                            <span class="text-[10px] text-ledgerpay-evergreen block">({{ $num->expires_at->diffForHumans() }})</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] uppercase text-ledgerpay-steel block">Auto-Renew</span>
                            <strong class="font-sora {{ $num->auto_renew ? 'text-ledgerpay-evergreen' : 'text-ledgerpay-steel' }}">
                                {{ $num->auto_renew ? 'Enabled' : 'Disabled' }}
                            </strong>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('app.numbers.inbox', $num->id) }}" class="flex-1 py-2 text-center rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition flex items-center justify-center gap-1.5">
                            <i data-lucide="inbox" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                            <span>Inbox</span>
                        </a>
                        <a href="{{ route('app.numbers.renew', $num->id) }}" class="flex-1 py-2 text-center rounded-xl bg-ledgerpay-mint text-ledgerpay-navy text-xs font-bold hover:bg-emerald-200 transition">
                            Renew (+30d)
                        </a>
                        <a href="{{ route('app.numbers.manage', $num->id) }}" class="p-2 rounded-xl border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist transition" title="Manage">
                            <i data-lucide="settings" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
