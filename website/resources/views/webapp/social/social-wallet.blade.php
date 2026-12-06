@extends('layouts.webapp')

@section('title', 'Social Boost Wallet & Spend — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.social.dashboard') }}" class="hover:text-ledgerpay-navy">Social Boost</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Budget & Balance</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Campaign Wallet & Spend
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Overview of your available promotional budget, ongoing commitments, and campaign expenses.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.wallet.bank-transfer') }}" class="px-5 py-2.5 rounded-full bg-ledgerpay-mint text-ledgerpay-navy font-bold text-xs hover:bg-emerald-200 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>Top Up Balance</span>
            </a>
            <a href="{{ route('app.social.create-order') }}" class="px-5 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="sparkles" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Launch Campaign</span>
            </a>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Wallet Card -->
        <div class="bg-ledgerpay-navy text-white p-7 rounded-3xl relative overflow-hidden flex flex-col justify-between shadow-lg">
            <div class="space-y-1 relative z-10">
                <span class="text-xs text-ledgerpay-fog uppercase tracking-wider font-semibold">Available for Campaigns</span>
                <div class="text-3xl sm:text-4xl font-bold font-sora font-mono text-ledgerpay-mint">
                    ₦{{ number_format($user->wallet_balance, 2) }}
                </div>
                <p class="text-[11px] text-ledgerpay-fog pt-1">Primary LedgerPay wallet balance available for instant order authorization.</p>
            </div>
            <div class="pt-6 relative z-10">
                <a href="{{ route('app.wallet.bank-transfer') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-ledgerpay-mint hover:underline">
                    <span>Virtual Account Funding Details &rarr;</span>
                </a>
            </div>
        </div>

        <!-- Active Commitment Card -->
        <div class="bg-white p-7 rounded-3xl border border-ledgerpay-fog shadow-sm flex flex-col justify-between space-y-4">
            <div class="space-y-1">
                <span class="text-xs text-ledgerpay-steel uppercase tracking-wider font-semibold">In Active Fulfillment</span>
                <div class="text-3xl font-bold font-sora font-mono text-ledgerpay-navy">
                    ₦{{ number_format($activeCampaignsCost, 2) }}
                </div>
                <p class="text-[11px] text-ledgerpay-steel pt-1">Committed to campaigns currently being distributed across networks.</p>
            </div>
            <a href="{{ route('app.social.order-history', ['status' => 'processing']) }}" class="text-xs font-bold text-ledgerpay-evergreen hover:underline">
                View Active Orders &rarr;
            </a>
        </div>

        <!-- Total Marketing Spend Card -->
        <div class="bg-white p-7 rounded-3xl border border-ledgerpay-fog shadow-sm flex flex-col justify-between space-y-4">
            <div class="space-y-1">
                <span class="text-xs text-ledgerpay-steel uppercase tracking-wider font-semibold">Lifetime Marketing Spend</span>
                <div class="text-3xl font-bold font-sora font-mono text-ledgerpay-navy">
                    ₦{{ number_format($totalSpent, 2) }}
                </div>
                <p class="text-[11px] text-ledgerpay-steel pt-1">Total volume disbursed into content distribution campaigns.</p>
            </div>
            <a href="{{ route('app.social.order-history') }}" class="text-xs font-bold text-ledgerpay-navy hover:underline">
                Audit Campaign Records &rarr;
            </a>
        </div>
    </div>

    <!-- Recent Campaign Deductions -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-ledgerpay-fog shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-sora font-bold text-base text-ledgerpay-navy">Recent Campaign Orders</h3>
            <a href="{{ route('app.social.order-history') }}" class="text-xs text-ledgerpay-evergreen font-bold hover:underline">All History</a>
        </div>

        @if($recentOrders->isEmpty())
            <div class="py-8 text-center text-xs text-ledgerpay-steel">
                No orders funded from this wallet yet.
            </div>
        @else
            <div class="divide-y divide-ledgerpay-fog">
                @foreach($recentOrders as $ro)
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-ledgerpay-evergreen flex items-center justify-center font-bold text-xs">
                                <i data-lucide="sparkles" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-ledgerpay-navy">{{ $ro->platform }} &bull; {{ $ro->package_name }}</div>
                                <div class="text-[10px] text-ledgerpay-steel font-mono">{{ $ro->order_ref }} &bull; {{ $ro->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold font-mono text-ledgerpay-navy">₦{{ number_format($ro->amount, 2) }}</div>
                            <span class="text-[10px] font-bold uppercase text-emerald-600">{{ $ro->status }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
