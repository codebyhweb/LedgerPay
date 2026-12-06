@extends('layouts.webapp')

@section('title', 'Withdraw Funds — LedgerPay')

@section('content')
    <div class="max-w-xl mx-auto space-y-7">
        <div>
            <a href="{{ route('app.wallet') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ledgerpay-steel hover:text-ledgerpay-navy mb-2">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Back to Wallet</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Withdraw Money
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Transfer your wallet balance directly to your personal bank account.
            </p>
        </div>

        <!-- Available Balance Notice -->
        <div class="p-5 rounded-2xl bg-ledgerpay-navy text-white flex items-center justify-between">
            <div>
                <span class="text-xs text-ledgerpay-fog">Available for Withdrawal</span>
                <div class="text-2xl font-bold font-sora font-mono">
                    ₦{{ number_format($user->wallet_balance ?? 184250, 2) }}
                </div>
            </div>
            <a href="{{ route('app.wallet.limits') }}" class="text-xs text-ledgerpay-mint font-semibold hover:underline">
                Tier Limits &rarr;
            </a>
        </div>

        <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 sm:p-8 shadow-sm space-y-6">
            <form action="{{ route('app.wallet.withdraw.submit') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Destination Account Selector -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold text-ledgerpay-navy uppercase tracking-wider">
                            Destination Bank Account
                        </label>
                        <a href="{{ route('app.banking.accounts') }}" class="text-xs text-ledgerpay-evergreen font-bold hover:underline">
                            + Add new
                        </a>
                    </div>

                    @if($savedBanks->isNotEmpty())
                        <div class="space-y-2.5">
                            @foreach($savedBanks as $bank)
                                <label class="p-4 rounded-2xl border border-ledgerpay-cloud hover:border-ledgerpay-navy cursor-pointer flex items-center justify-between transition">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="bank_account_id" value="{{ $bank->id }}" {{ $loop->first ? 'checked' : '' }}
                                               class="w-4 h-4 text-ledgerpay-navy focus:ring-ledgerpay-evergreen">
                                        <div>
                                            <div class="font-bold text-sm text-ledgerpay-navy font-sora">{{ $bank->bank_name }}</div>
                                            <div class="text-xs text-ledgerpay-steel font-mono">{{ $bank->account_number }} • {{ $bank->account_name }}</div>
                                        </div>
                                    </div>
                                    @if($bank->is_primary)
                                        <span class="text-[10px] font-bold px-2 py-0.5 bg-ledgerpay-successBg text-ledgerpay-evergreen rounded-full">Primary</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    @else
                        <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-center justify-between">
                            <span>You must link a verified Nigerian bank account before withdrawing.</span>
                            <a href="{{ route('app.banking.accounts') }}" class="font-bold underline ml-2">Add Bank</a>
                        </div>
                    @endif
                </div>

                <!-- Withdrawal Amount -->
                <div>
                    <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                        Withdrawal Amount (NGN)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 font-bold font-sora text-ledgerpay-navy text-lg">₦</span>
                        <input type="number" name="amount" min="500" max="{{ $user->wallet_balance ?? 184250 }}" placeholder="20,000" required
                               class="w-full pl-9 pr-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xl font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen shadow-sm">
                    </div>
                    <div class="flex justify-between items-center text-[11px] text-ledgerpay-steel mt-2">
                        <span>Min: ₦500.00</span>
                        <button type="button" onclick="document.querySelector('input[name=amount]').value={{ floor($user->wallet_balance ?? 0) }}" class="font-bold text-ledgerpay-evergreen hover:underline">
                            Withdraw Full Balance
                        </button>
                    </div>
                </div>

                <!-- Summary Breakdown -->
                <div class="p-4 rounded-2xl bg-ledgerpay-mist text-xs text-ledgerpay-slate space-y-1.5 border border-ledgerpay-cloud">
                    <div class="flex justify-between">
                        <span>Settlement Transfer Fee:</span>
                        <strong class="text-ledgerpay-navy font-mono">₦10.00</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Processing Time:</span>
                        <strong class="text-ledgerpay-evergreen">Instant (NIP Interbank Switch)</strong>
                    </div>
                </div>

                <button type="submit" {{ $savedBanks->isEmpty() ? 'disabled' : '' }}
                        class="w-full py-4 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition shadow-md disabled:opacity-50 flex items-center justify-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Confirm & Withdraw Funds</span>
                </button>
            </form>
        </div>
    </div>
@endsection
