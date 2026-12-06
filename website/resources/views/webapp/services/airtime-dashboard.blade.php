@extends('layouts.webapp')

@section('title', 'Airtime Top-up — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-ledgerpay-navy">Dashboard</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Airtime</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Airtime Dashboard
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Instant network recharge for all Nigerian carriers with zero convenience fees.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.services.data') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="wifi" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>Switch to Data</span>
            </a>
            <a href="{{ route('app.services.saved-phones') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="bookmark" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Saved Numbers</span>
            </a>
        </div>
    </div>

    <!-- Quick Recharge Networks & Action Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Main Recharge Form (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-ledgerpay-fog pb-4">
                <div>
                    <h2 class="font-sora font-bold text-lg text-ledgerpay-navy">Instant Airtime Purchase</h2>
                    <p class="text-xs text-ledgerpay-steel">Recharge directly using your LedgerPay wallet balance.</p>
                </div>
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-ledgerpay-evergreen border border-emerald-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-ledgerpay-evergreen animate-pulse"></span>
                    2% Cashback
                </span>
            </div>

            <form action="{{ route('app.services.airtime.confirm') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Network Selection Cards -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-3">1. Select Network Carrier</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($networks as $net)
                            @php
                                $colors = [
                                    'MTN' => ['bg' => 'bg-amber-400', 'text' => 'text-amber-950', 'border' => 'border-amber-300'],
                                    'Airtel' => ['bg' => 'bg-red-500', 'text' => 'text-white', 'border' => 'border-red-400'],
                                    'Glo' => ['bg' => 'bg-emerald-600', 'text' => 'text-white', 'border' => 'border-emerald-500'],
                                    '9mobile' => ['bg' => 'bg-lime-700', 'text' => 'text-white', 'border' => 'border-lime-600'],
                                ];
                                $c = $colors[$net] ?? ['bg' => 'bg-ledgerpay-navy', 'text' => 'text-white', 'border' => 'border-ledgerpay-navy'];
                            @endphp
                            <label class="cursor-pointer relative flex flex-col items-center p-4 rounded-2xl border-2 border-ledgerpay-fog hover:border-ledgerpay-mint transition has-[:checked]:border-ledgerpay-evergreen has-[:checked]:bg-emerald-50/50">
                                <input type="radio" name="network" value="{{ $net }}" class="sr-only" {{ $loop->first ? 'checked' : '' }}>
                                <div class="w-11 h-11 rounded-full {{ $c['bg'] }} {{ $c['text'] }} flex items-center justify-center font-bold font-sora text-xs shadow-sm mb-2">
                                    {{ $net }}
                                </div>
                                <span class="font-bold text-xs text-ledgerpay-navy">{{ $net }}</span>
                                <span class="text-[10px] text-ledgerpay-steel">Instant Top-up</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Phone Number -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-ledgerpay-navy">2. Phone Number</label>
                        @if($savedPhones->count() > 0)
                            <span class="text-[11px] text-ledgerpay-evergreen font-semibold">Or pick from saved below</span>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ledgerpay-steel">
                            <i data-lucide="phone" class="w-4 h-4"></i>
                        </div>
                        <input type="tel" name="phone" id="phone_input" placeholder="e.g. 08012345678" required
                               class="w-full pl-10 pr-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-sm font-semibold text-ledgerpay-navy placeholder:text-ledgerpay-steel/50">
                    </div>

                    <!-- Saved Quick Chips -->
                    @if($savedPhones->count() > 0)
                        <div class="flex flex-wrap gap-2 mt-2.5">
                            @foreach($savedPhones as $sp)
                                <button type="button" onclick="document.getElementById('phone_input').value='{{ $sp->phone }}'" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-ledgerpay-mist border border-ledgerpay-fog text-[11px] font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mint/30 transition">
                                    <span>{{ $sp->label ?: $sp->network }}</span>
                                    <span class="text-ledgerpay-steel font-mono">{{ $sp->phone }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Amount Selection -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">3. Amount (NGN)</label>
                    <div class="relative mb-3">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ledgerpay-navy font-bold font-mono text-sm">
                            ₦
                        </div>
                        <input type="number" name="amount" id="amount_input" min="50" max="50000" step="50" placeholder="1000" required
                               class="w-full pl-10 pr-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-base font-bold font-mono text-ledgerpay-navy placeholder:text-ledgerpay-steel/50">
                    </div>

                    <!-- Amount Quick Pills -->
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                        @foreach([100, 200, 500, 1000, 2000, 5000] as $preset)
                            <button type="button" onclick="document.getElementById('amount_input').value='{{ $preset }}'"
                                    class="py-2 px-3 rounded-xl border border-ledgerpay-fog bg-white hover:bg-ledgerpay-mint/30 hover:border-ledgerpay-mint text-xs font-bold font-mono text-ledgerpay-navy transition text-center">
                                ₦{{ number_format($preset) }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Save beneficiary checkbox -->
                <div class="flex items-center gap-2.5 pt-2">
                    <input type="checkbox" name="save_phone" id="save_phone" value="1" class="rounded border-ledgerpay-fog text-ledgerpay-evergreen focus:ring-ledgerpay-mint w-4 h-4">
                    <label for="save_phone" class="text-xs text-ledgerpay-steel select-none">
                        Save this phone number to beneficiaries for rapid 1-click recharges
                    </label>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-md">
                    <span>Continue to Confirmation</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-ledgerpay-mint"></i>
                </button>
            </form>
        </div>

        <!-- Sidebar / Info & Recent (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Wallet Balance Tile -->
            <div class="bg-ledgerpay-navy text-white p-6 rounded-3xl border border-ledgerpay-navy700 shadow-sm relative overflow-hidden">
                <div class="space-y-1 relative z-10">
                    <span class="text-xs text-ledgerpay-fog uppercase tracking-wider font-semibold">Available Wallet</span>
                    <div class="text-3xl font-bold font-sora font-mono text-ledgerpay-mint">
                        ₦{{ number_format($user->wallet_balance ?? 0, 2) }}
                    </div>
                    <p class="text-[11px] text-ledgerpay-fog pt-1">Deducted seamlessly upon confirmation.</p>
                </div>
                <div class="mt-4 pt-4 border-t border-ledgerpay-navy700 flex justify-between items-center text-xs relative z-10">
                    <a href="{{ route('app.wallet.bank-transfer') }}" class="text-ledgerpay-mint hover:underline font-semibold flex items-center gap-1">
                        <span>Top up wallet</span>
                        <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    </a>
                    <span class="text-ledgerpay-fog">Zero Fees</span>
                </div>
            </div>

            <!-- Recent Airtime Purchases -->
            <div class="bg-white rounded-3xl p-6 border border-ledgerpay-fog shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-sora font-bold text-sm text-ledgerpay-navy">Recent Recharges</h3>
                    <a href="{{ route('app.activity') }}" class="text-[11px] text-ledgerpay-evergreen font-bold hover:underline">All History</a>
                </div>

                @if($recentAirtime->isEmpty())
                    <div class="py-6 text-center space-y-2">
                        <i data-lucide="smartphone" class="w-8 h-8 text-ledgerpay-steel/40 mx-auto"></i>
                        <p class="text-xs text-ledgerpay-steel">No recent airtime purchases recorded yet.</p>
                    </div>
                @else
                    <div class="divide-y divide-ledgerpay-fog">
                        @foreach($recentAirtime as $tx)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-emerald-50 text-ledgerpay-evergreen flex items-center justify-center shrink-0">
                                        <i data-lucide="phone-call" class="w-4 h-4"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-ledgerpay-navy truncate">{{ $tx->title }}</div>
                                        <div class="text-[10px] text-ledgerpay-steel">{{ $tx->created_at->format('M d, H:i') }}</div>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="text-xs font-bold font-mono text-ledgerpay-navy">₦{{ number_format($tx->amount, 2) }}</div>
                                    <span class="text-[9px] font-bold uppercase text-emerald-600">Delivered</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Guarantee Card -->
            <div class="p-5 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-fog space-y-2">
                <div class="flex items-center gap-2 text-ledgerpay-navy font-bold text-xs">
                    <i data-lucide="shield-check" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                    <span>LedgerPay Instant Guarantee</span>
                </div>
                <p class="text-[11px] text-ledgerpay-steel leading-relaxed">
                    Airtime is delivered directly through direct Telco SS7 links in under 3 seconds. Unfulfilled attempts are auto-refunded to your wallet immediately.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
