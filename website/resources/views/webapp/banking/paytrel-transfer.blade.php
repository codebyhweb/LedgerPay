@extends('layouts.webapp')

@section('title', 'LedgerPay-to-LedgerPay Transfer — LedgerPay')

@section('content')
    <div class="max-w-xl mx-auto space-y-7" x-data="{
        tag: '{{ request('tag', '@babatunde') }}',
        amount: 5000,
        narration: '',
        pin: '1234',
        resolvedName: 'Babatunde Adeleke',
        resolveTag() {
            if (this.tag.includes('babatunde')) {
                this.resolvedName = 'Babatunde Adeleke';
            } else {
                this.resolvedName = 'LedgerPay Verified Customer (' + this.tag + ')';
            }
        }
    }">
        <div>
            <a href="{{ route('app.banking.transfer') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ledgerpay-steel hover:text-ledgerpay-navy mb-2">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Bank Transfers</span>
            </a>
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                        LedgerPay @Tag Transfer
                    </h1>
                    <p class="text-xs text-ledgerpay-steel mt-0.5">
                        Send money instantly to other LedgerPay users. 100% free with zero network charges.
                    </p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-ledgerpay-successBg text-ledgerpay-evergreen">
                    ₦0.00 Fee
                </span>
            </div>
        </div>

        <!-- Available Balance Pill -->
        <div class="p-4 rounded-2xl bg-ledgerpay-navy text-white flex items-center justify-between">
            <span class="text-xs text-ledgerpay-fog">Available Balance:</span>
            <span class="font-bold font-sora font-mono text-lg">₦{{ number_format($user->wallet_balance ?? 184250, 2) }}</span>
        </div>

        <!-- LedgerPay Transfer Form -->
        <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 sm:p-8 shadow-sm space-y-5">
            <form action="{{ route('app.banking.ledgerpay-transfer.execute') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Recipient Tag or Phone -->
                <div>
                    <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                        Recipient LedgerPay Tag or Phone Number
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 font-bold text-ledgerpay-steel">@</span>
                        <input type="text" name="ledgerpay_tag" x-model="tag" @input="resolveTag" placeholder="username or phone" required
                               class="w-full pl-9 pr-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-sm font-semibold text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    </div>

                    <!-- Resolved Name -->
                    <div class="mt-2 p-2.5 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen text-xs font-bold flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        <span x-text="resolvedName"></span>
                    </div>
                </div>

                <!-- Amount -->
                <div>
                    <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                        Transfer Amount (NGN)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 font-bold font-sora text-ledgerpay-navy">₦</span>
                        <input type="number" name="amount" min="50" x-model="amount" placeholder="5,000" required
                               class="w-full pl-9 pr-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xl font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    </div>
                </div>

                <!-- Remark -->
                <div>
                    <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                        Note / Narration (Optional)
                    </label>
                    <input type="text" name="narration" x-model="narration" placeholder="e.g. Lunch money"
                           class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xs font-medium text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>

                <!-- PIN -->
                <div>
                    <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                        4-Digit Transaction PIN
                    </label>
                    <input type="password" name="pin" x-model="pin" maxlength="4" placeholder="••••" required
                           class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-center font-mono text-xl tracking-widest text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    <div class="text-[11px] text-ledgerpay-steel mt-1 text-center">
                        Demo PIN: <strong class="text-ledgerpay-evergreen">1234</strong>
                    </div>
                </div>

                <!-- Breakdown -->
                <div class="p-3.5 rounded-2xl bg-ledgerpay-mist text-xs text-ledgerpay-slate space-y-1.5 border border-ledgerpay-cloud">
                    <div class="flex justify-between">
                        <span>Fee:</span>
                        <strong class="text-ledgerpay-evergreen font-bold">₦0.00 (Zero Fee Intra-Transfer)</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Speed:</span>
                        <strong class="text-ledgerpay-navy">Instant Internal Ledger Settlement</strong>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition shadow-md flex items-center justify-center gap-2">
                    <i data-lucide="send" class="w-4 h-4 text-ledgerpay-mint"></i>
                    <span>Send Instantly</span>
                </button>
            </form>
        </div>
    </div>
@endsection
