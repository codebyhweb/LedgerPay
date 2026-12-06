@extends('layouts.webapp')

@section('title', 'Main Wallet — LedgerPay')

@section('content')
    <div class="space-y-7">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">Central Account</span>
                <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                    Main Wallet
                </h1>
                <p class="text-xs text-ledgerpay-steel mt-0.5">
                    Your primary NGN balance, funding avenues, and linked bank accounts.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('app.wallet.add-money') }}" class="px-5 py-2.5 rounded-full bg-ledgerpay-mint text-ledgerpay-navy font-bold text-xs hover:bg-emerald-200 transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>+ Add Money</span>
                </a>
                <a href="{{ route('app.banking.transfer') }}" class="px-5 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Send to Bank</span>
                </a>
            </div>
        </div>

        <!-- Wallet Card & Funding Preview -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-7 bg-ledgerpay-navy text-white p-7 sm:p-8 rounded-3xl relative overflow-hidden flex flex-col justify-between shadow-lg">
                <!-- Background Geometric Bands -->
                <div class="absolute right-0 top-6 space-y-2 opacity-25 pointer-events-none select-none">
                    <div class="w-36 h-4 bg-ledgerpay-navy700 rounded-l-full"></div>
                    <div class="w-48 h-4 bg-white rounded-l-full"></div>
                    <div class="w-28 h-4 bg-ledgerpay-mint rounded-l-full"></div>
                </div>

                <div class="relative z-10 space-y-1.5">
                    <span class="text-xs text-ledgerpay-fog uppercase tracking-wider font-semibold">Total Wallet Balance</span>
                    <div class="text-4xl sm:text-5xl font-bold font-sora tracking-tight font-mono">
                        ₦{{ number_format($user->wallet_balance ?? 184250, 2) }}
                    </div>
                </div>

                <div class="relative z-10 pt-6 flex flex-wrap gap-2.5">
                    <a href="{{ route('app.wallet.bank-transfer') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full font-bold bg-ledgerpay-navy700 text-ledgerpay-mint hover:bg-ledgerpay-slate transition text-xs border border-ledgerpay-navy700">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                        <span>Bank Transfer Funding</span>
                    </a>
                    <a href="{{ route('app.wallet.card-funding') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full font-bold bg-ledgerpay-navy700 text-white hover:bg-ledgerpay-slate transition text-xs border border-ledgerpay-navy700">
                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                        <span>Card Top-up</span>
                    </a>
                    <a href="{{ route('app.wallet.withdraw') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full font-bold bg-ledgerpay-navy700 text-white hover:bg-ledgerpay-slate transition text-xs border border-ledgerpay-navy700">
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        <span>Withdraw</span>
                    </a>
                </div>
            </div>

            <!-- Virtual Funding Account Box -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-ledgerpay-cloud p-6 shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between text-xs mb-3">
                        <span class="font-bold text-ledgerpay-navy uppercase tracking-wider">Your Assigned Virtual Account</span>
                        <span class="font-bold text-ledgerpay-evergreen bg-ledgerpay-successBg px-2 py-0.5 rounded-full">Free Inflow</span>
                    </div>
                    <div class="text-2xl font-bold font-mono text-ledgerpay-navy tracking-wider">
                        {{ $user->virtual_account_number ?? '803 555 0142' }}
                    </div>
                    <div class="text-xs text-ledgerpay-steel mt-1">
                        Bank: <strong class="text-ledgerpay-navy">{{ $user->partner_bank ?? 'Providus Bank' }}</strong> • {{ $user->name }}
                    </div>
                </div>

                <div class="space-y-2 pt-2 border-t border-ledgerpay-cloud">
                    <p class="text-[11px] text-ledgerpay-steel leading-relaxed">
                        Funds transferred to this account reflect in your wallet within 60 seconds with ₦0 transfer charges.
                    </p>
                    <a href="{{ route('app.wallet.bank-transfer') }}" class="block text-center py-2.5 rounded-xl bg-ledgerpay-mist hover:bg-ledgerpay-cloud text-xs font-bold text-ledgerpay-navy transition">
                        View Complete Deposit Details &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Access Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Linked Withdrawal Banks -->
            <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold font-sora text-sm text-ledgerpay-navy">Withdrawal Accounts</h3>
                    <a href="{{ route('app.banking.accounts') }}" class="text-xs font-bold text-ledgerpay-evergreen hover:underline">Manage</a>
                </div>
                <div class="space-y-2.5">
                    @forelse($savedBanks as $bank)
                        <div class="p-3 rounded-2xl bg-ledgerpay-mist/70 flex items-center justify-between text-xs">
                            <div>
                                <div class="font-bold text-ledgerpay-navy">{{ $bank->bank_name }}</div>
                                <div class="text-ledgerpay-steel font-mono">{{ $bank->account_number }}</div>
                            </div>
                            @if($bank->is_primary)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-ledgerpay-successBg text-ledgerpay-evergreen">Primary</span>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-xs text-ledgerpay-steel">
                            No bank account added yet.
                        </div>
                    @endforelse
                </div>
                <a href="{{ route('app.banking.accounts') }}" class="block text-center text-xs font-bold text-ledgerpay-navy hover:underline pt-1">
                    + Add New Bank Account
                </a>
            </div>

            <!-- KYC Tier Limits -->
            <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 shadow-sm space-y-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-bold font-sora text-sm text-ledgerpay-navy">Account Limits</h3>
                        <span class="text-xs font-bold text-ledgerpay-evergreen font-mono">Tier {{ $user->kyc_tier ?? 1 }}</span>
                    </div>
                    <div class="text-xs text-ledgerpay-steel leading-relaxed">
                        Daily withdrawal limit is <strong>₦{{ number_format($currentLimit['daily'], 2) }}</strong>.
                        You have spent <strong>₦{{ number_format($todaySpent, 2) }}</strong> today.
                    </div>
                </div>
                <a href="{{ route('app.wallet.limits') }}" class="w-full py-2.5 rounded-xl border border-ledgerpay-cloud text-center text-xs font-bold text-ledgerpay-navy hover:bg-ledgerpay-mist transition">
                    View Tier Breakdown
                </a>
            </div>

            <!-- Download Statements -->
            <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 shadow-sm space-y-4 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold font-sora text-sm text-ledgerpay-navy mb-2">Statements & Records</h3>
                    <p class="text-xs text-ledgerpay-steel leading-relaxed">
                        Download tamper-evident stamped PDF or CSV account statements for tax, accounting, or visa applications.
                    </p>
                </div>
                <a href="{{ route('app.wallet.statements') }}" class="w-full py-2.5 rounded-xl bg-ledgerpay-navy text-white text-center text-xs font-bold hover:bg-ledgerpay-navy700 transition">
                    Generate Statement
                </a>
            </div>
        </div>
    </div>
@endsection
