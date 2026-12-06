@extends('layouts.webapp')

@section('title', 'Manage Cards — LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.cards.dashboard') }}" class="hover:text-ledgerpay-navy">Virtual Cards</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Manage</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Card Management
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Active, frozen, blocked and expired cards in your LedgerPay account.
            </p>
        </div>

        <a href="{{ route('app.cards.create') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
            <span>Create New Card</span>
        </a>
    </div>

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 border-b border-ledgerpay-fog pb-3 overflow-x-auto">
        <a href="{{ route('app.cards.manage', ['status' => 'all']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ $currentStatus === 'all' ? 'bg-ledgerpay-navy text-white' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy' }}">
            All Cards ({{ \App\Models\VirtualCard::where('user_id', auth()->id())->count() }})
        </a>
        <a href="{{ route('app.cards.manage', ['status' => 'active']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ $currentStatus === 'active' ? 'bg-emerald-600 text-white' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy' }}">
            Active
        </a>
        <a href="{{ route('app.cards.manage', ['status' => 'frozen']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ $currentStatus === 'frozen' ? 'bg-sky-600 text-white' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy' }}">
            Frozen
        </a>
        <a href="{{ route('app.cards.manage', ['status' => 'blocked']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ $currentStatus === 'blocked' ? 'bg-red-600 text-white' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy' }}">
            Blocked
        </a>
        <a href="{{ route('app.cards.manage', ['status' => 'terminated']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ $currentStatus === 'terminated' ? 'bg-zinc-700 text-white' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy' }}">
            Terminated
        </a>
    </div>

    <!-- Card Table / List -->
    @if($cards->isEmpty())
        <div class="p-12 text-center rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-3">
            <i data-lucide="credit-card" class="w-10 h-10 text-ledgerpay-steel/40 mx-auto"></i>
            <p class="text-xs text-ledgerpay-steel">No {{ $currentStatus !== 'all' ? $currentStatus : '' }} cards found.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($cards as $c)
                <div class="p-5 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm flex flex-col justify-between space-y-4 hover:border-ledgerpay-navy/30 transition">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold text-xs shrink-0">
                                {{ $c->brand === 'VISA' ? 'VISA' : 'MC' }}
                            </div>
                            <div>
                                <h3 class="font-bold text-xs font-sora text-ledgerpay-navy uppercase">{{ $c->cardholder_name }}</h3>
                                <p class="text-xs font-mono text-ledgerpay-steel">{{ $c->masked_pan }} • {{ $c->card_id }}</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $c->status === 'active' ? 'bg-emerald-100 text-ledgerpay-evergreen' : ($c->status === 'frozen' ? 'bg-sky-100 text-sky-800' : 'bg-red-100 text-red-700') }}">
                            {{ ucfirst($c->status) }}
                        </span>
                    </div>

                    <div class="flex items-baseline justify-between border-t border-b border-ledgerpay-fog/60 py-3 text-xs">
                        <div>
                            <span class="text-[10px] uppercase text-ledgerpay-steel block">Available</span>
                            <strong class="text-base font-bold font-sora text-ledgerpay-navy">{{ $c->currency === 'USD' ? '$' : '₦' }}{{ number_format($c->balance, 2) }}</strong>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] uppercase text-ledgerpay-steel block">Expires</span>
                            <strong class="font-mono text-ledgerpay-navy">{{ $c->expiry_month }}/{{ substr($c->expiry_year, -2) }}</strong>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('app.cards.details', $c->id) }}" class="flex-1 py-2 text-center rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition">
                            Details
                        </a>
                        @if($c->status === 'active')
                            <a href="{{ route('app.cards.fund', $c->id) }}" class="flex-1 py-2 text-center rounded-xl bg-ledgerpay-mint text-ledgerpay-navy text-xs font-bold hover:bg-emerald-200 transition">
                                Fund
                            </a>
                        @endif
                        @if($c->status !== 'terminated')
                            <form method="POST" action="{{ route('app.cards.freeze', $c->id) }}">
                                @csrf
                                <button type="submit" class="p-2 rounded-xl border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist transition" title="{{ $c->status === 'active' ? 'Freeze' : 'Unfreeze' }}">
                                    <i data-lucide="{{ $c->status === 'active' ? 'snowflake' : 'sun' }}" class="w-4 h-4 text-sky-600"></i>
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('app.cards.settings', $c->id) }}" class="p-2 rounded-xl border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist transition" title="Settings">
                            <i data-lucide="settings" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
