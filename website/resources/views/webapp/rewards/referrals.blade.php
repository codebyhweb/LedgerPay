@extends('layouts.webapp')

@section('title', 'Referral History - Paytrel')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.rewards.dashboard') }}" class="hover:text-paytrel-navy">Rewards</a>
                <span>/</span>
                <span class="text-paytrel-evergreen font-bold">Referral History</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-paytrel-navy">Referral History</h1>
            <p class="text-sm text-paytrel-steel mt-0.5">Track every user who registered with your code and view payout qualification statuses.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.rewards.referral') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-paytrel-navy text-white text-sm font-semibold hover:bg-paytrel-navy700 transition shadow-sm">
                <i data-lucide="user-plus" class="w-4 h-4 text-paytrel-mint"></i>
                <span>Invite New Friends</span>
            </a>
        </div>
    </div>

    <!-- Sub-Tabs Navigation -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-paytrel-cloud scrollbar-none text-sm">
        <a href="{{ route('app.rewards.dashboard') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Overview
        </a>
        <a href="{{ route('app.rewards.referral') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Referral Programme
        </a>
        <a href="{{ route('app.rewards.referrals') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-paytrel-navy text-white shadow-sm">
            Referral History
        </a>
        <a href="{{ route('app.rewards.promo-codes') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Promo Codes
        </a>
        <a href="{{ route('app.rewards.offers') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Special Offers
        </a>
        <a href="{{ route('app.rewards.history') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Rewards Ledger
        </a>
    </div>

    <!-- Summary Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-paytrel-fog shadow-sm">
            <span class="text-xs font-semibold uppercase text-paytrel-steel">Total Invited</span>
            <div class="text-2xl font-bold font-sora text-paytrel-navy mt-1">{{ count($referrals) }} Friends</div>
            <p class="text-xs text-paytrel-steel mt-0.5">Joined using your personal code</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-paytrel-fog shadow-sm">
            <span class="text-xs font-semibold uppercase text-paytrel-steel">Total Bonuses Paid</span>
            <div class="text-2xl font-bold font-sora text-paytrel-evergreen mt-1">₦8,500.00</div>
            <p class="text-xs text-paytrel-steel mt-0.5">Credited straight to your wallet</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-paytrel-fog shadow-sm">
            <span class="text-xs font-semibold uppercase text-paytrel-steel">Awaiting Minimum Fund</span>
            <div class="text-2xl font-bold font-sora text-amber-600 mt-1">1 Friend</div>
            <p class="text-xs text-paytrel-steel mt-0.5">Needs ₦2,000 first deposit to qualify</p>
        </div>
    </div>

    <!-- Table of Invited Users -->
    <div class="bg-white rounded-2xl border border-paytrel-fog shadow-sm overflow-hidden">
        <div class="p-5 border-b border-paytrel-cloud flex items-center justify-between">
            <h2 class="text-base font-bold font-sora text-paytrel-navy">Invited Contacts & Statuses</h2>
            <span class="text-xs text-paytrel-steel">Updated live from referral ledger</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-paytrel-mist/40 text-paytrel-steel text-xs uppercase font-semibold border-b border-paytrel-cloud">
                        <th class="py-3 px-4">Friend / Contact</th>
                        <th class="py-3 px-4">Joined Date</th>
                        <th class="py-3 px-4">Wallet Funded</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Referral Reward</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paytrel-cloud text-sm">
                    @foreach($referrals as $ref)
                    <tr class="hover:bg-paytrel-mist/20 transition">
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-paytrel-navy">{{ $ref['name'] }}</div>
                            <div class="text-xs text-paytrel-steel font-mono">{{ $ref['phone'] }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-paytrel-steel">
                            {{ $ref['joined_at'] }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-paytrel-navy">
                            {{ $ref['funded'] }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $ref['status'] === 'Rewarded' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $ref['status'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <span class="font-bold font-sora {{ $ref['status'] === 'Rewarded' ? 'text-paytrel-evergreen' : 'text-paytrel-steel' }}">
                                {{ $ref['bonus'] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
