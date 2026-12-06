@extends('layouts.webapp')

@section('title', 'Add Money — Paytrel')

@section('content')
    <div class="max-w-xl mx-auto space-y-7" x-data="{
        tab: 'bank',
        copied: false,
        copyDetails() {
            navigator.clipboard.writeText('Bank: {{ $user->partner_bank ?? 'Providus Bank' }}\nAccount: {{ $user->virtual_account_number ?? '8035550142' }}\nName: {{ $user->name }}');
            this.copied = true;
            setTimeout(() => this.copied = false, 3000);
        }
    }">
        <div>
            <a href="{{ route('app.wallet') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-paytrel-steel hover:text-paytrel-navy mb-2">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Back to Wallet</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
                Add Money
            </h1>
            <p class="text-xs text-paytrel-steel mt-0.5">
                Choose your preferred method to fund your Paytrel wallet.
            </p>
        </div>

        <!-- Method Tabs (Matching Brand DC Modal Add Money) -->
        <div class="flex p-1 bg-paytrel-cloud/80 rounded-full text-xs font-bold text-center">
            <button @click="tab = 'bank'"
                    :class="tab === 'bank' ? 'bg-paytrel-navy text-white shadow-sm' : 'text-paytrel-slate hover:text-paytrel-navy'"
                    class="flex-1 py-2.5 rounded-full transition">
                Bank Transfer
            </button>
            <button @click="tab = 'card'"
                    :class="tab === 'card' ? 'bg-paytrel-navy text-white shadow-sm' : 'text-paytrel-slate hover:text-paytrel-navy'"
                    class="flex-1 py-2.5 rounded-full transition">
                Debit Card
            </button>
            <button @click="tab = 'ussd'"
                    :class="tab === 'ussd' ? 'bg-paytrel-navy text-white shadow-sm' : 'text-paytrel-slate hover:text-paytrel-navy'"
                    class="flex-1 py-2.5 rounded-full transition">
                USSD Code
            </button>
        </div>

        <!-- Tab 1: Bank Transfer (Free, Dedicated Virtual Account) -->
        <div x-show="tab === 'bank'" class="bg-white rounded-3xl border border-paytrel-cloud p-6 sm:p-8 shadow-sm space-y-6">
            <div class="bg-paytrel-navy text-white rounded-2xl p-6 space-y-3 relative overflow-hidden">
                <div class="absolute right-0 top-3 space-y-1.5 opacity-20 pointer-events-none">
                    <div class="w-24 h-3 bg-white rounded-l-full"></div>
                    <div class="w-32 h-3 bg-paytrel-mint rounded-l-full"></div>
                </div>
                <span class="text-xs text-paytrel-fog uppercase tracking-wider font-semibold">Transfer to your dedicated account</span>
                <div class="text-3xl sm:text-4xl font-bold font-mono tracking-wider">
                    {{ $user->virtual_account_number ?? '803 555 0142' }}
                </div>
                <div class="text-xs text-paytrel-fog">
                    {{ $user->partner_bank ?? 'Providus Bank' }} • {{ $user->name }}
                </div>
            </div>

            <div class="space-y-3 text-xs text-paytrel-slate leading-relaxed">
                <div class="flex items-start gap-3">
                    <div class="w-6 h-6 rounded-full bg-paytrel-successBg text-paytrel-evergreen flex items-center justify-center shrink-0 mt-0.5">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    </div>
                    <div>
                        <strong>Free of charge:</strong> Zero transaction fees on virtual bank account deposits.
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-6 h-6 rounded-full bg-paytrel-successBg text-paytrel-evergreen flex items-center justify-center shrink-0 mt-0.5">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                    </div>
                    <div>
                        <strong>Instant credit:</strong> Send from GTBank, Zenith, Access, Kuda, OPay, or any bank app; your wallet balance updates within 60 seconds.
                    </div>
                </div>
            </div>

            <button @click="copyDetails"
                    class="w-full py-3.5 bg-paytrel-navy text-white rounded-full font-bold text-sm hover:bg-paytrel-navy700 transition flex items-center justify-center gap-2">
                <i data-lucide="copy" class="w-4 h-4"></i>
                <span x-text="copied ? 'Account Copied to Clipboard!' : 'Copy Account Details'"></span>
            </button>
        </div>

        <!-- Tab 2: Debit Card Funding -->
        <div x-show="tab === 'card'" x-cloak class="bg-white rounded-3xl border border-paytrel-cloud p-6 sm:p-8 shadow-sm space-y-6">
            <form action="{{ route('app.wallet.card-funding.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-paytrel-navy uppercase tracking-wider mb-2">
                        Amount to Fund (NGN)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 font-bold font-sora text-paytrel-navy">₦</span>
                        <input type="number" name="amount" min="100" max="500000" placeholder="5,000" required
                               class="w-full pl-9 pr-4 py-3 bg-white border border-paytrel-cloud rounded-2xl text-base font-bold font-mono text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-paytrel-navy uppercase tracking-wider mb-2">
                        Card Number
                    </label>
                    <input type="text" name="card_number" maxlength="19" placeholder="4242 •••• •••• 4242" required
                           class="w-full px-4 py-3 bg-white border border-paytrel-cloud rounded-2xl text-sm font-mono text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-paytrel-navy uppercase tracking-wider mb-2">
                            Expiry Date
                        </label>
                        <input type="text" name="expiry" placeholder="MM/YY" maxlength="5" required
                               class="w-full px-4 py-3 bg-white border border-paytrel-cloud rounded-2xl text-sm font-mono text-center text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-paytrel-navy uppercase tracking-wider mb-2">
                            CVV
                        </label>
                        <input type="password" name="cvv" placeholder="•••" maxlength="4" required
                               class="w-full px-4 py-3 bg-white border border-paytrel-cloud rounded-2xl text-sm font-mono text-center text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-paytrel-mist text-xs text-paytrel-steel flex items-center justify-between">
                    <span>Processing Fee:</span>
                    <strong class="text-paytrel-evergreen font-bold">₦0.00 (Promotional Waiver)</strong>
                </div>

                <button type="submit" class="w-full py-3.5 bg-paytrel-navy text-white rounded-full font-bold text-sm hover:bg-paytrel-navy700 transition">
                    Fund Wallet Now
                </button>
            </form>
        </div>

        <!-- Tab 3: USSD Code Funding -->
        <div x-show="tab === 'ussd'" x-cloak class="bg-white rounded-3xl border border-paytrel-cloud p-6 sm:p-8 shadow-sm space-y-6">
            <div class="space-y-2">
                <h3 class="text-base font-bold font-sora text-paytrel-navy">Dial Bank USSD Code</h3>
                <p class="text-xs text-paytrel-steel">
                    Dial your bank's transfer code on your registered phone number with your Providus virtual account.
                </p>
            </div>

            <div class="space-y-3">
                <div class="p-4 rounded-2xl bg-paytrel-mist/80 border border-paytrel-cloud flex items-center justify-between">
                    <div>
                        <div class="font-bold text-xs text-paytrel-navy">GTBank (*737*)</div>
                        <div class="font-mono text-xs text-paytrel-slate mt-0.5">*737*50*AMOUNT*{{ $user->virtual_account_number ?? '8035550142' }}#</div>
                    </div>
                    <span class="text-[11px] font-bold text-paytrel-evergreen">Active</span>
                </div>

                <div class="p-4 rounded-2xl bg-paytrel-mist/80 border border-paytrel-cloud flex items-center justify-between">
                    <div>
                        <div class="font-bold text-xs text-paytrel-navy">Zenith Bank (*966*)</div>
                        <div class="font-mono text-xs text-paytrel-slate mt-0.5">*966*AMOUNT*{{ $user->virtual_account_number ?? '8035550142' }}#</div>
                    </div>
                    <span class="text-[11px] font-bold text-paytrel-evergreen">Active</span>
                </div>

                <div class="p-4 rounded-2xl bg-paytrel-mist/80 border border-paytrel-cloud flex items-center justify-between">
                    <div>
                        <div class="font-bold text-xs text-paytrel-navy">Access Bank (*901*)</div>
                        <div class="font-mono text-xs text-paytrel-slate mt-0.5">*901*AMOUNT*{{ $user->virtual_account_number ?? '8035550142' }}#</div>
                    </div>
                    <span class="text-[11px] font-bold text-paytrel-evergreen">Active</span>
                </div>
            </div>
        </div>
    </div>
@endsection
