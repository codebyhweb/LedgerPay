@extends('layouts.webapp')

@section('title', 'Wallet Overview — LedgerPay')

@section('content')
    <div class="space-y-7" x-data="{
        copyDetails() {
            navigator.clipboard.writeText('Bank: {{ $user->partner_bank ?? 'Providus Bank' }}\nAccount Number: {{ $user->virtual_account_number ?? '8035550142' }}\nAccount Name: {{ $user->name }}');
            alert('Funding account details copied to clipboard!');
        }
    }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">Wallet</span>
                <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                    Wallet Overview
                </h1>
                <p class="text-xs text-ledgerpay-steel mt-0.5">
                    Available balance, limit status, and dedicated funding account.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('app.wallet.add-money') }}" class="px-5 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Add Money</span>
                </a>
                <a href="{{ route('app.wallet.withdraw') }}" class="px-5 py-2.5 rounded-full bg-white border border-ledgerpay-cloud text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    <span>Withdraw</span>
                </a>
            </div>
        </div>

        <!-- 3-Card Balances & Limits Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Available Balance -->
            <div class="bg-ledgerpay-navy text-white p-6 rounded-3xl relative overflow-hidden flex flex-col justify-between shadow-md">
                <div class="space-y-1">
                    <span class="text-xs text-ledgerpay-fog uppercase tracking-wider font-semibold">Available Balance</span>
                    <div class="text-3xl font-bold font-sora tracking-tight font-mono">
                        ₦{{ number_format($user->wallet_balance ?? 184250, 2) }}
                    </div>
                </div>
                <div class="pt-6 flex items-center justify-between text-xs text-ledgerpay-mint font-semibold">
                    <span>Instant Settlement</span>
                    <span>100% Liquid</span>
                </div>
            </div>

            <!-- Ledger / Pending Balance -->
            <div class="bg-white p-6 rounded-3xl border border-ledgerpay-cloud shadow-sm flex flex-col justify-between">
                <div class="space-y-1">
                    <span class="text-xs text-ledgerpay-steel uppercase tracking-wider font-semibold">Pending Clearances</span>
                    <div class="text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight font-mono">
                        ₦0.00
                    </div>
                </div>
                <div class="pt-6 text-xs text-ledgerpay-steel">
                    No unsettled cards or pending holds.
                </div>
            </div>

            <!-- KYC Tier & Daily Limit -->
            <div class="bg-white p-6 rounded-3xl border border-ledgerpay-cloud shadow-sm flex flex-col justify-between space-y-4">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-ledgerpay-navy">Tier {{ $tier }} Daily Cap</span>
                    <span class="text-ledgerpay-steel font-mono">₦{{ number_format($todaySpent, 2) }} / ₦{{ number_format($currentLimit['daily'], 2) }}</span>
                </div>

                <div class="space-y-1.5">
                    <div class="h-2.5 rounded-full bg-ledgerpay-cloud overflow-hidden">
                        <div class="h-full bg-ledgerpay-evergreen rounded-full transition-all duration-500" style="width: {{ $limitPercentage }}%"></div>
                    </div>
                    <div class="flex justify-between text-[11px] text-ledgerpay-steel">
                        <span>{{ $limitPercentage }}% used today</span>
                        <a href="{{ route('app.wallet.limits') }}" class="font-bold text-ledgerpay-evergreen hover:underline">View Limits &rarr;</a>
                    </div>
                </div>

                <div class="pt-2 border-t border-ledgerpay-cloud flex items-center justify-between text-xs">
                    <span class="text-ledgerpay-steel">Max Wallet Balance:</span>
                    <span class="font-bold text-ledgerpay-navy font-mono">₦{{ number_format($currentLimit['max_balance'], 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Assigned Virtual Account Card (Brand DC Layout) -->
        <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 sm:p-8 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
            <div class="md:col-span-8 space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-ledgerpay-successBg text-ledgerpay-evergreen">
                    <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                    <span>Dedicated Funding Account</span>
                </div>
                <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">
                    Transfer from any bank app to fund your wallet instantly
                </h3>
                <p class="text-xs text-ledgerpay-steel leading-relaxed max-w-xl">
                    Every LedgerPay customer is allocated a reserved virtual account backed by Providus Bank.
                    Inflows are processed 24/7 with zero fees and immediate credit notifications.
                </p>

                <div class="pt-2 flex flex-wrap gap-4 text-xs font-medium text-ledgerpay-slate">
                    <div class="flex items-center gap-1.5">
                        <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                        <span>Instant Auto-Credit</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                        <span>NDIC Insured Partner</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <i data-lucide="percent" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                        <span>₦0.00 Deposit Fee</span>
                    </div>
                </div>
            </div>

            <div class="md:col-span-4 bg-ledgerpay-mist border border-ledgerpay-cloud p-5 rounded-2xl space-y-4">
                <div class="space-y-1">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-ledgerpay-steel">Account Number</span>
                    <div class="text-2xl font-bold font-mono text-ledgerpay-navy tracking-wider">
                        {{ $user->virtual_account_number ?? '803 555 0142' }}
                    </div>
                </div>

                <div class="space-y-1 text-xs">
                    <div class="text-ledgerpay-steel">Bank: <strong class="text-ledgerpay-navy font-semibold">{{ $user->partner_bank ?? 'Providus Bank' }}</strong></div>
                    <div class="text-ledgerpay-steel">Beneficiary: <strong class="text-ledgerpay-navy font-semibold">{{ $user->name }}</strong></div>
                </div>

                <button @click="copyDetails" class="w-full py-2.5 bg-ledgerpay-navy text-white rounded-xl text-xs font-bold hover:bg-ledgerpay-navy700 transition flex items-center justify-center gap-2">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span>Copy Account Details</span>
                </button>
            </div>
        </div>

        <!-- Recent Wallet Inflows & Outflows -->
        <div class="bg-white rounded-3xl border border-ledgerpay-cloud shadow-sm overflow-hidden">
            <div class="p-6 border-b border-ledgerpay-cloud flex items-center justify-between">
                <div>
                    <h3 class="font-bold font-sora text-base text-ledgerpay-navy">Wallet Transactions</h3>
                    <p class="text-xs text-ledgerpay-steel mt-0.5">Real-time ledger updates for your wallet.</p>
                </div>
                <a href="{{ route('app.activity') }}" class="text-xs font-bold text-ledgerpay-evergreen hover:underline">
                    View Statement History &rarr;
                </a>
            </div>

            <div class="divide-y divide-ledgerpay-cloud">
                @forelse($recentTransactions as $tx)
                    <div class="p-5 sm:px-6 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-2xl {{ $tx->is_credit ? 'bg-ledgerpay-successBg text-ledgerpay-evergreen' : 'bg-ledgerpay-mist text-ledgerpay-navy' }} flex items-center justify-center shrink-0">
                                @if($tx->is_credit)
                                    <i data-lucide="arrow-down-left" class="w-5 h-5"></i>
                                @else
                                    <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                                @endif
                            </div>

                            <div>
                                <div class="font-bold text-sm text-ledgerpay-navy font-sora">{{ $tx->title }}</div>
                                <div class="text-xs text-ledgerpay-steel">{{ $tx->category }} • Ref: {{ $tx->reference }}</div>
                            </div>
                        </div>

                        <div class="text-right">
                            <div class="font-bold font-sora text-sm {{ $tx->is_credit ? 'text-ledgerpay-evergreen' : 'text-ledgerpay-navy' }}">
                                {{ $tx->is_credit ? '+' : '-' }}{{ $tx->formatted_amount }}
                            </div>
                            <span class="text-[11px] text-ledgerpay-steel">{{ $tx->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-ledgerpay-steel text-xs">
                        No transactions recorded yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
