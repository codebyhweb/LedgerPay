@extends('layouts.webapp')

@section('title', 'Bank Transfer Funding — LedgerPay')

@section('content')
    <div class="max-w-2xl mx-auto space-y-7" x-data="{
        copied: false,
        copyNumber() {
            navigator.clipboard.writeText('{{ $user->virtual_account_number ?? '8035550142' }}');
            this.copied = true;
            setTimeout(() => this.copied = false, 3000);
        }
    }">
        <div>
            <a href="{{ route('app.wallet') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ledgerpay-steel hover:text-ledgerpay-navy mb-2">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Back to Wallet</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Bank Transfer Funding
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Your dedicated Providus Bank virtual account details for instant wallet top-up.
            </p>
        </div>

        <!-- Dedicated Account Card -->
        <div class="bg-ledgerpay-navy text-white rounded-3xl p-7 sm:p-8 space-y-6 relative overflow-hidden shadow-xl">
            <div class="absolute right-0 top-6 space-y-2 opacity-20 pointer-events-none">
                <div class="w-40 h-4 bg-ledgerpay-navy700 rounded-l-full"></div>
                <div class="w-56 h-4 bg-white rounded-l-full"></div>
                <div class="w-32 h-4 bg-ledgerpay-mint rounded-l-full"></div>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-widest text-ledgerpay-mint font-bold">Assigned Virtual Account</span>
                <span class="text-xs bg-ledgerpay-navy700 px-3 py-1 rounded-full text-ledgerpay-fog font-medium">Auto-credited</span>
            </div>

            <div class="space-y-1">
                <span class="text-xs text-ledgerpay-fog uppercase">Account Number</span>
                <div class="text-4xl sm:text-5xl font-bold font-mono tracking-wider">
                    {{ $user->virtual_account_number ?? '803 555 0142' }}
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-2 border-t border-ledgerpay-navy700 text-xs">
                <div>
                    <span class="text-ledgerpay-fog block">Partner Bank</span>
                    <strong class="text-sm font-bold text-white">{{ $user->partner_bank ?? 'Providus Bank' }}</strong>
                </div>
                <div>
                    <span class="text-ledgerpay-fog block">Account Name</span>
                    <strong class="text-sm font-bold text-white">{{ $user->name }}</strong>
                </div>
            </div>

            <button @click="copyNumber" class="w-full py-3.5 bg-ledgerpay-mint text-ledgerpay-navy font-bold text-sm rounded-full hover:bg-emerald-200 transition flex items-center justify-center gap-2 shadow-sm">
                <i data-lucide="copy" class="w-4 h-4"></i>
                <span x-text="copied ? 'Account Number Copied!' : 'Copy Account Number'"></span>
            </button>
        </div>

        <!-- Step-by-Step Instructions -->
        <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="font-bold font-sora text-base text-ledgerpay-navy">How to fund your wallet via bank transfer</h3>

            <div class="space-y-4 text-xs text-ledgerpay-slate">
                <div class="flex items-start gap-4">
                    <div class="w-7 h-7 rounded-full bg-ledgerpay-mist text-ledgerpay-navy font-bold font-sora flex items-center justify-center shrink-0">
                        1
                    </div>
                    <div class="space-y-0.5">
                        <strong class="text-ledgerpay-navy text-sm font-sora">Open your bank app or USSD</strong>
                        <p class="text-ledgerpay-steel leading-relaxed">Log in to GTBank, Zenith, Access, Kuda, Moniepoint, OPay or any other financial institution.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-7 h-7 rounded-full bg-ledgerpay-mist text-ledgerpay-navy font-bold font-sora flex items-center justify-center shrink-0">
                        2
                    </div>
                    <div class="space-y-0.5">
                        <strong class="text-ledgerpay-navy text-sm font-sora">Select {{ $user->partner_bank ?? 'Providus Bank' }}</strong>
                        <p class="text-ledgerpay-steel leading-relaxed">Choose {{ $user->partner_bank ?? 'Providus Bank' }} as destination and paste account number <span class="font-mono font-bold text-ledgerpay-navy">{{ $user->virtual_account_number ?? '803 555 0142' }}</span>.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-7 h-7 rounded-full bg-ledgerpay-mist text-ledgerpay-navy font-bold font-sora flex items-center justify-center shrink-0">
                        3
                    </div>
                    <div class="space-y-0.5">
                        <strong class="text-ledgerpay-navy text-sm font-sora">Confirm beneficiary name</strong>
                        <p class="text-ledgerpay-steel leading-relaxed">Verify that the account resolves to <span class="font-bold text-ledgerpay-navy">{{ $user->name }}</span> before sending.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-7 h-7 rounded-full bg-ledgerpay-mist text-ledgerpay-navy font-bold font-sora flex items-center justify-center shrink-0">
                        4
                    </div>
                    <div class="space-y-0.5">
                        <strong class="text-ledgerpay-navy text-sm font-sora">Instant auto-credit</strong>
                        <p class="text-ledgerpay-steel leading-relaxed">Your wallet balance will update immediately with ₦0 transfer charges and you will receive an in-app alert.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
