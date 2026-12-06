@extends('layouts.webapp')

@section('title', 'Card Transactions — Paytrel')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.cards.dashboard') }}" class="hover:text-paytrel-navy">Virtual Cards</a>
                <span>/</span>
                <span class="text-paytrel-evergreen">Transactions</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
                Card Transactions
            </h1>
            <p class="text-xs text-paytrel-steel mt-0.5">
                Audit log of all online authorizations, subscriptions, POS debits and declines across your virtual cards.
            </p>
        </div>

        <a href="{{ route('app.cards.dashboard') }}" class="px-4 py-2.5 rounded-full bg-white border border-paytrel-fog text-paytrel-navy font-bold text-xs hover:bg-paytrel-mist transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="arrow-left" class="w-4 h-4 text-paytrel-steel"></i>
            <span>Cards Dashboard</span>
        </a>
    </div>

    <!-- Filters Strip -->
    <div class="p-4 rounded-2xl bg-white border border-paytrel-fog shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('app.cards.transactions') }}" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <!-- Search -->
            <div class="relative flex-1 sm:w-64">
                <i data-lucide="search" class="w-4 h-4 text-paytrel-steel absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search merchant or ref..."
                       class="w-full pl-9 pr-4 py-2 rounded-xl border border-paytrel-fog text-xs font-medium text-paytrel-navy focus:outline-none focus:border-paytrel-navy">
            </div>

            <!-- Card Filter -->
            <select name="id" class="px-3 py-2 rounded-xl border border-paytrel-fog text-xs font-semibold text-paytrel-navy focus:outline-none focus:border-paytrel-navy">
                <option value="">All Virtual Cards</option>
                @foreach($cards as $c)
                    <option value="{{ $c->id }}" {{ (string)request('id', $selectedCard?->id) === (string)$c->id ? 'selected' : '' }}>
                        {{ $c->brand }} • {{ $c->masked_pan }} ({{ $c->card_id }})
                    </option>
                @endforeach
            </select>

            <!-- Status Filter -->
            <select name="status" class="px-3 py-2 rounded-xl border border-paytrel-fog text-xs font-semibold text-paytrel-navy focus:outline-none focus:border-paytrel-navy">
                <option value="">All Statuses</option>
                <option value="successful" {{ request('status') === 'successful' ? 'selected' : '' }}>Successful</option>
                <option value="declined" {{ request('status') === 'declined' ? 'selected' : '' }}>Declined</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            </select>

            <button type="submit" class="px-4 py-2 rounded-xl bg-paytrel-navy text-white text-xs font-bold hover:bg-paytrel-navy700 transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="p-6 rounded-3xl bg-white border border-paytrel-fog shadow-sm space-y-4">
        @if($transactions->isEmpty())
            <div class="py-12 text-center space-y-2">
                <i data-lucide="receipt" class="w-10 h-10 text-paytrel-steel/40 mx-auto"></i>
                <h3 class="font-bold text-sm text-paytrel-navy font-sora">No Card Transactions Found</h3>
                <p class="text-xs text-paytrel-steel">Transactions made using your virtual cards will be recorded here in real-time.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-paytrel-fog text-paytrel-steel uppercase text-[10px] font-bold">
                            <th class="pb-3">Date & Ref</th>
                            <th class="pb-3">Merchant</th>
                            <th class="pb-3">Card</th>
                            <th class="pb-3">Category / City</th>
                            <th class="pb-3 text-right">Amount</th>
                            <th class="pb-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paytrel-fog/60">
                        @foreach($transactions as $tx)
                            <tr class="hover:bg-paytrel-mist/40 transition">
                                <td class="py-3.5">
                                    <span class="font-bold text-paytrel-navy block">{{ $tx->created_at->format('M d, Y') }}</span>
                                    <span class="text-[10px] font-mono text-paytrel-steel">{{ $tx->reference }}</span>
                                </td>
                                <td class="py-3.5">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-paytrel-mist flex items-center justify-center text-paytrel-navy shrink-0">
                                            <i data-lucide="shopping-cart" class="w-3.5 h-3.5 text-paytrel-steel"></i>
                                        </div>
                                        <div>
                                            <span class="font-bold text-paytrel-navy">{{ $tx->merchant_name }}</span>
                                            @if($tx->decline_reason)
                                                <span class="text-[10px] text-red-600 block">{{ $tx->decline_reason }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5">
                                    <span class="font-mono text-paytrel-navy font-semibold">{{ $tx->virtualCard?->masked_pan ?? 'Card' }}</span>
                                    <span class="text-[10px] text-paytrel-steel block">{{ $tx->virtualCard?->brand }} ({{ $tx->virtualCard?->currency }})</span>
                                </td>
                                <td class="py-3.5 text-paytrel-steel">
                                    <span>{{ $tx->merchant_category ?? 'General' }}</span>
                                    @if($tx->merchant_city)
                                        <span class="text-[10px] text-paytrel-steel/70 block">{{ $tx->merchant_city }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 text-right">
                                    <span class="font-mono font-bold text-paytrel-navy text-sm block">
                                        {{ $tx->currency === 'USD' ? '$' : '₦' }}{{ number_format($tx->amount, 2) }}
                                    </span>
                                    @if($tx->billing_currency !== $tx->currency)
                                        <span class="text-[10px] font-mono text-paytrel-steel">
                                            Billed: {{ $tx->billing_currency === 'USD' ? '$' : '₦' }}{{ number_format($tx->billing_amount, 2) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 text-right">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $tx->status === 'successful' ? 'bg-emerald-100 text-paytrel-evergreen' : ($tx->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-paytrel-error') }}">
                                        {{ ucfirst($tx->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-paytrel-fog">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
