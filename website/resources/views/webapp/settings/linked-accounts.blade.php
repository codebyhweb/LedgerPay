@extends('layouts.webapp')

@section('title', 'Linked Accounts - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.profile') }}" class="hover:text-ledgerpay-navy">Settings</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Linked Accounts</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Linked Accounts & Cards</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Manage external commercial bank accounts and saved funding cards.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.banking.accounts') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-sm font-semibold hover:bg-ledgerpay-navy700 transition shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Link Commercial Bank</span>
            </a>
        </div>
    </div>

    @include('webapp.settings._nav')

    <!-- Linked Bank Accounts (Page 108: Linked Accounts) -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold font-sora text-ledgerpay-navy">Commercial Settlement Accounts</h2>
                <p class="text-xs text-ledgerpay-steel">Accounts used for automated wallet withdrawals and settlement payouts.</p>
            </div>
            <a href="{{ route('app.banking.accounts') }}" class="text-xs font-bold text-ledgerpay-evergreen hover:text-ledgerpay-navy">
                Manage in Banking &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @forelse($bankAccounts as $acc)
            <div class="p-5 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud flex items-start justify-between">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-white flex items-center justify-center shrink-0">
                        <i data-lucide="landmark" class="w-5 h-5 text-ledgerpay-mint"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-ledgerpay-navy">{{ $acc->bank_name }}</div>
                        <div class="font-mono text-xs text-ledgerpay-steel mt-0.5">{{ $acc->account_number }}</div>
                        <div class="text-xs text-ledgerpay-navy font-semibold mt-1">{{ $acc->account_name }}</div>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Verified</span>
            </div>
            @empty
            <div class="p-5 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud flex items-start justify-between sm:col-span-2">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-white flex items-center justify-center shrink-0">
                        <i data-lucide="landmark" class="w-5 h-5 text-ledgerpay-mint"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-ledgerpay-navy">Access Bank PLC</div>
                        <div class="font-mono text-xs text-ledgerpay-steel mt-0.5">012••••890</div>
                        <div class="text-xs text-ledgerpay-navy font-semibold mt-1">{{ $user->name }}</div>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Primary</span>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Saved Debit Cards for 1-Click Funding -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8 space-y-4">
        <h2 class="text-base font-bold font-sora text-ledgerpay-navy">Saved Debit / Credit Cards</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-5 rounded-2xl bg-gradient-to-br from-ledgerpay-navy to-ledgerpay-navy700 text-white flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-ledgerpay-mint uppercase tracking-wider block">Mastercard Debit</span>
                    <span class="font-mono text-sm font-bold tracking-wider mt-1 block">•••• •••• •••• 4092</span>
                    <span class="text-xs text-ledgerpay-fog mt-1 block">Expires: 08/28</span>
                </div>
                <i data-lucide="credit-card" class="w-8 h-8 text-ledgerpay-mint opacity-80"></i>
            </div>
            <div class="p-5 rounded-2xl bg-gradient-to-br from-ledgerpay-navy to-ledgerpay-navy700 text-white flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-ledgerpay-mint uppercase tracking-wider block">Visa Debit</span>
                    <span class="font-mono text-sm font-bold tracking-wider mt-1 block">•••• •••• •••• 1928</span>
                    <span class="text-xs text-ledgerpay-fog mt-1 block">Expires: 11/27</span>
                </div>
                <i data-lucide="credit-card" class="w-8 h-8 text-ledgerpay-mint opacity-80"></i>
            </div>
        </div>
    </div>
</div>
@endsection
