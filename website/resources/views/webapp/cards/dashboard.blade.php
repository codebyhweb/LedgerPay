@extends('layouts.webapp')

@section('title', 'Virtual Cards Dashboard — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-ledgerpay-navy">Dashboard</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Virtual Cards</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Virtual Cards Dashboard
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Issue instant multi-currency Visa and Mastercard virtual cards for global subscriptions, advertising, and online shopping.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.cards.manage') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="layers" class="w-4 h-4 text-ledgerpay-steel"></i>
                <span>Manage Cards ({{ $cards->count() }})</span>
            </a>
            <a href="{{ route('app.cards.create') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Create Virtual Card</span>
            </a>
        </div>
    </div>

    <!-- Regulatory Issuer Disclaimer -->
    <div class="p-3.5 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog/60 flex items-center gap-3 text-xs text-ledgerpay-steel">
        <div class="w-7 h-7 rounded-full bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center shrink-0">
            <i data-lucide="shield-check" class="w-4 h-4"></i>
        </div>
        <p class="flex-1">
            <strong>Issuer Notice:</strong> Card issuing, supported currencies, funding thresholds, and withdrawals operate in partnership with licensed global issuer networks and are subject to regulatory compliance.
        </p>
    </div>

    @if($cards->isEmpty())
        <!-- Empty State -->
        <div class="p-10 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm text-center max-w-xl mx-auto space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-ledgerpay-mint/30 text-ledgerpay-evergreen flex items-center justify-center mx-auto">
                <i data-lucide="credit-card" class="w-8 h-8"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold font-sora text-ledgerpay-navy">No Virtual Cards Yet</h3>
                <p class="text-xs text-ledgerpay-steel max-w-sm mx-auto mt-1">
                    Get an instant USD or NGN card to pay for Apple, Netflix, AWS, Google Ads, and Facebook Ads without international limits.
                </p>
            </div>
            <div>
                <a href="{{ route('app.cards.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition shadow">
                    <i data-lucide="plus" class="w-4 h-4 text-ledgerpay-mint"></i>
                    <span>Create Your First Card</span>
                </a>
            </div>
        </div>
    @else
        <!-- Dashboard Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Active Card Showcase (Left 1 Col) -->
            <div class="lg:col-span-1 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Primary Active Card</h2>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $activeCard->status === 'active' ? 'bg-emerald-100 text-ledgerpay-evergreen' : 'bg-amber-100 text-amber-800' }}">
                        {{ ucfirst($activeCard->status) }}
                    </span>
                </div>

                <!-- 3D Card Skin -->
                <div class="relative rounded-3xl p-6 text-white shadow-xl overflow-hidden {{ $activeCard->brand === 'VISA' ? 'bg-gradient-to-br from-[#101D32] via-[#1a2d4d] to-[#0a1320]' : 'bg-gradient-to-br from-[#241332] via-[#3d1e4e] to-[#120a1c]' }} border border-white/10">
                    <div class="absolute -right-10 -bottom-10 w-44 h-44 rounded-full bg-ledgerpay-mint/10 blur-2xl pointer-events-none"></div>

                    <div class="flex items-center justify-between relative z-10">
                        <div class="flex items-center gap-2">
                            <span class="font-sora font-extrabold tracking-tight text-white text-lg">ledgerpay</span>
                            <span class="text-[10px] font-mono uppercase px-2 py-0.5 rounded bg-white/15 text-ledgerpay-mint">{{ $activeCard->currency }} VIRTUAL</span>
                        </div>
                        <span class="text-xs font-bold tracking-widest uppercase font-mono text-white/90">
                            {{ $activeCard->brand }}
                        </span>
                    </div>

                    <!-- EMV Chip & Contactless -->
                    <div class="mt-6 flex items-center justify-between relative z-10">
                        <div class="w-10 h-7 rounded-md bg-amber-300/80 border border-amber-200 flex items-center justify-center">
                            <div class="w-6 h-4 border-t border-b border-amber-600/50"></div>
                        </div>
                        <i data-lucide="wifi" class="w-5 h-5 text-white/70 rotate-90"></i>
                    </div>

                    <!-- Card Number -->
                    <div class="mt-6 relative z-10">
                        <p class="font-mono text-lg tracking-[0.2em] font-semibold text-white/95">
                            {{ $activeCard->masked_pan }}
                        </p>
                    </div>

                    <!-- Footer Info -->
                    <div class="mt-6 flex items-end justify-between relative z-10">
                        <div>
                            <span class="text-[9px] uppercase tracking-wider text-ledgerpay-fog/70 block">Cardholder</span>
                            <span class="font-sora text-xs font-bold tracking-wide text-white uppercase">{{ $activeCard->cardholder_name }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[9px] uppercase tracking-wider text-ledgerpay-fog/70 block">Expires</span>
                            <span class="font-mono text-xs font-bold text-white">{{ $activeCard->expiry_month }}/{{ substr($activeCard->expiry_year, -2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Active Card Quick Actions -->
                <div class="grid grid-cols-2 gap-2 pt-2">
                    <a href="{{ route('app.cards.details', $activeCard->id) }}" class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-2xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition shadow-sm">
                        <i data-lucide="eye" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                        <span>Reveal & Details</span>
                    </a>
                    <a href="{{ route('app.cards.fund', $activeCard->id) }}" class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-2xl bg-ledgerpay-mint text-ledgerpay-navy text-xs font-bold hover:bg-emerald-200 transition shadow-sm">
                        <i data-lucide="arrow-down-left" class="w-3.5 h-3.5 text-ledgerpay-navy"></i>
                        <span>Fund Card</span>
                    </a>
                    <form method="POST" action="{{ route('app.cards.freeze', $activeCard->id) }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-xs font-semibold hover:bg-ledgerpay-mist transition">
                            <i data-lucide="{{ $activeCard->status === 'active' ? 'snowflake' : 'sun' }}" class="w-3.5 h-3.5 text-sky-600"></i>
                            <span>{{ $activeCard->status === 'active' ? 'Freeze Card' : 'Unfreeze Card' }}</span>
                        </button>
                    </form>
                    <a href="{{ route('app.cards.withdraw', $activeCard->id) }}" class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-xs font-semibold hover:bg-ledgerpay-mist transition">
                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-ledgerpay-steel"></i>
                        <span>Sweep to Wallet</span>
                    </a>
                </div>
            </div>

            <!-- Stats & Other Cards Carousel (Right 2 Cols) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Summary Metrics Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-5 rounded-2xl bg-white border border-ledgerpay-fog shadow-sm space-y-1">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-steel">Total USD Balance</span>
                        <div class="text-2xl font-bold font-sora text-ledgerpay-navy">
                            ${{ number_format($totalUsdBalance, 2) }}
                        </div>
                        <span class="text-[10px] text-ledgerpay-steel block">
                            ≈ ₦{{ number_format($totalUsdBalance * $usdExchangeRate, 2) }} (at ₦{{ number_format($usdExchangeRate) }}/$)
                        </span>
                    </div>

                    <div class="p-5 rounded-2xl bg-white border border-ledgerpay-fog shadow-sm space-y-1">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-steel">Monthly Spend</span>
                        <div class="text-2xl font-bold font-sora text-ledgerpay-navy">
                            ${{ number_format($monthlySpend, 2) }}
                        </div>
                        <span class="text-[10px] text-ledgerpay-steel block">
                            Current calendar cycle
                        </span>
                    </div>

                    <div class="p-5 rounded-2xl bg-white border border-ledgerpay-fog shadow-sm space-y-1">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-steel">Active Cards</span>
                        <div class="text-2xl font-bold font-sora text-ledgerpay-evergreen">
                            {{ $cards->where('status', 'active')->count() }} / {{ $cards->count() }}
                        </div>
                        <span class="text-[10px] text-ledgerpay-steel block">
                            Visa & Mastercard pool
                        </span>
                    </div>
                </div>

                <!-- All Cards Mini Strip -->
                <div class="p-5 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold font-sora text-ledgerpay-navy">Your Issued Cards</h3>
                        <a href="{{ route('app.cards.manage') }}" class="text-xs font-bold text-ledgerpay-evergreen hover:underline">
                            View All &rarr;
                        </a>
                    </div>

                    <div class="space-y-3">
                        @foreach($cards as $c)
                            <div class="p-4 rounded-2xl border border-ledgerpay-fog hover:border-ledgerpay-navy/30 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-ledgerpay-mist/40">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ $c->brand === 'VISA' ? 'VISA' : 'MC' }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-xs text-ledgerpay-navy font-sora">{{ $c->cardholder_name }}</span>
                                            <span class="text-[10px] px-1.5 py-0.5 rounded font-mono uppercase bg-white border border-ledgerpay-fog text-ledgerpay-steel">
                                                {{ $c->currency }} • {{ $c->card_id }}
                                            </span>
                                        </div>
                                        <span class="text-xs font-mono text-ledgerpay-steel">{{ $c->masked_pan }} (Exp: {{ $c->expiry_month }}/{{ substr($c->expiry_year, -2) }})</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-4">
                                    <div class="text-right">
                                        <div class="font-bold text-sm font-sora text-ledgerpay-navy">
                                            {{ $c->currency === 'USD' ? '$' : '₦' }}{{ number_format($c->balance, 2) }}
                                        </div>
                                        <span class="text-[10px] font-semibold {{ $c->status === 'active' ? 'text-ledgerpay-evergreen' : 'text-amber-700' }}">
                                            ● {{ ucfirst($c->status) }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <a href="{{ route('app.cards.details', $c->id) }}" class="p-2 rounded-lg bg-white border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist transition" title="View Details">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                        <a href="{{ route('app.cards.fund', $c->id) }}" class="p-2 rounded-lg bg-white border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist transition" title="Fund Card">
                                            <i data-lucide="plus" class="w-4 h-4"></i>
                                        </a>
                                        <a href="{{ route('app.cards.settings', $c->id) }}" class="p-2 rounded-lg bg-white border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist transition" title="Settings">
                                            <i data-lucide="settings" class="w-4 h-4"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Recent Transactions Box -->
                <div class="p-5 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold font-sora text-ledgerpay-navy">Recent Card Activity</h3>
                        <a href="{{ route('app.cards.transactions') }}" class="text-xs font-bold text-ledgerpay-evergreen hover:underline">
                            Full Activity Log &rarr;
                        </a>
                    </div>

                    @if($recentTransactions->isEmpty())
                        <div class="py-8 text-center text-xs text-ledgerpay-steel">
                            No card spending transactions yet. Use your card online at any Visa/Mastercard merchant!
                        </div>
                    @else
                        <div class="divide-y divide-ledgerpay-fog">
                            @foreach($recentTransactions as $tx)
                                <div class="py-3 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy shrink-0">
                                            <i data-lucide="shopping-bag" class="w-4 h-4 text-ledgerpay-steel"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-xs text-ledgerpay-navy font-sora">{{ $tx->merchant_name }}</p>
                                            <span class="text-[10px] text-ledgerpay-steel">{{ $tx->merchant_category ?? 'Online Merchant' }} • {{ $tx->created_at->format('M d, H:i') }}</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-xs font-mono text-ledgerpay-navy">
                                            {{ $tx->currency === 'USD' ? '$' : '₦' }}{{ number_format($tx->amount, 2) }}
                                        </div>
                                        <span class="text-[10px] font-semibold {{ $tx->status === 'successful' ? 'text-ledgerpay-evergreen' : 'text-ledgerpay-error' }}">
                                            {{ ucfirst($tx->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
