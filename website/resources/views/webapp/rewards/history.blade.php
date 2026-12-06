@extends('layouts.webapp')

@section('title', 'Rewards History - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.rewards.dashboard') }}" class="hover:text-ledgerpay-navy">Rewards</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Rewards History</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Rewards History & Ledger</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Auditable history of all referral bonuses, cashback accruals and promotional credits.</p>
        </div>
    </div>

    <!-- Sub-Tabs Navigation -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-ledgerpay-cloud scrollbar-none text-sm">
        <a href="{{ route('app.rewards.dashboard') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Overview
        </a>
        <a href="{{ route('app.rewards.referral') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Referral Programme
        </a>
        <a href="{{ route('app.rewards.referrals') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Referral History
        </a>
        <a href="{{ route('app.rewards.promo-codes') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Promo Codes
        </a>
        <a href="{{ route('app.rewards.offers') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Special Offers
        </a>
        <a href="{{ route('app.rewards.history') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-ledgerpay-navy text-white shadow-sm">
            Rewards Ledger
        </a>
    </div>

    <!-- Ledger Table (Page 97: Rewards History) -->
    <div class="bg-white rounded-2xl border border-ledgerpay-fog shadow-sm overflow-hidden">
        <div class="p-5 border-b border-ledgerpay-cloud flex items-center justify-between">
            <h2 class="text-base font-bold font-sora text-ledgerpay-navy">Complete Rewards Ledger</h2>
            <span class="text-xs text-ledgerpay-steel">Total {{ count($ledger) }} entries recorded</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-ledgerpay-mist/40 text-ledgerpay-steel text-xs uppercase font-semibold border-b border-ledgerpay-cloud">
                        <th class="py-3 px-4">Event / Description</th>
                        <th class="py-3 px-4">Reward Type</th>
                        <th class="py-3 px-4">Reference</th>
                        <th class="py-3 px-4">Date & Time</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Amount Credited</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ledgerpay-cloud text-sm">
                    @foreach($ledger as $row)
                    <tr class="hover:bg-ledgerpay-mist/20 transition">
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-ledgerpay-navy">{{ $row['title'] }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-ledgerpay-mist text-ledgerpay-navy">
                                {{ $row['type'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-mono text-xs text-ledgerpay-steel">
                            {{ $row['ref'] }}
                        </td>
                        <td class="py-3.5 px-4 text-xs text-ledgerpay-steel">
                            {{ $row['date'] }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-100 text-emerald-800">
                                {{ $row['status'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <span class="font-bold font-sora text-ledgerpay-evergreen">{{ $row['amount'] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
