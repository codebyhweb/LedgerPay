@extends('layouts.webapp')

@section('title', 'Transfer Money — LedgerPay')

@section('content')
    <div class="max-w-4xl mx-auto space-y-7" x-data="{
        bankName: '{{ request('bank', 'Guaranty Trust Bank') }}',
        accountNumber: '{{ request('account', '') }}',
        accountName: 'CHINEDU EMEKA NWOSU',
        amount: 45000,
        narration: '',
        fee: 10,
        saveBen: true,
        confirmModal: false,
        pinModal: false,
        pin: '',
        selectBen(name, acct, bank) {
            this.bankName = bank;
            this.accountNumber = acct;
            this.accountName = name;
        },
        openConfirm() {
            if (!this.accountNumber || !this.bankName || this.amount <= 0) {
                alert('Please enter complete bank and account details.');
                return;
            }
            this.confirmModal = true;
        },
        openPin() {
            this.confirmModal = false;
            this.pinModal = true;
        },
        pressKey(k) {
            if (this.pin.length < 4) {
                this.pin += k;
                if (this.pin.length === 4) {
                    document.getElementById('transferForm').submit();
                }
            }
        },
        deleteKey() {
            this.pin = this.pin.slice(0, -1);
        }
    }">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">Bank Transfers</span>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                Transfer to Bank Account
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Send money to any commercial bank in Nigeria with instant NIP clearance.
            </p>
        </div>

        <!-- Quick Beneficiaries Strip (Matching Brand DC benShort) -->
        @if($beneficiaries->isNotEmpty())
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Recent Beneficiaries</span>
                <div class="flex gap-3 overflow-x-auto pb-2">
                    @foreach($beneficiaries as $ben)
                        <button type="button" @click="selectBen('{{ $ben->name }}', '{{ $ben->account_number }}', '{{ $ben->bank_name }}')"
                                class="p-3 bg-white border border-ledgerpay-cloud rounded-2xl flex items-center gap-3 shrink-0 hover:border-ledgerpay-navy transition text-left">
                            <div class="w-9 h-9 rounded-full bg-ledgerpay-mint text-ledgerpay-navy font-bold font-sora text-xs flex items-center justify-center">
                                {{ $ben->initials }}
                            </div>
                            <div>
                                <div class="text-xs font-bold text-ledgerpay-navy">{{ explode(' ', $ben->name)[0] }}</div>
                                <div class="text-[10px] text-ledgerpay-steel font-mono">{{ $ben->bank_name }}</div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            <!-- Main Transfer Form (Matching Brand DC Transfers) - Col 7 -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-ledgerpay-cloud p-6 sm:p-8 shadow-sm space-y-5">
                <form id="transferForm" action="{{ route('app.banking.transfer.execute') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="account_name" :value="accountName">
                    <input type="hidden" name="pin" :value="pin">

                    <!-- Bank Selection -->
                    <div>
                        <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                            Recipient Bank
                        </label>
                        <select name="bank_name" x-model="bankName" required
                                class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xs font-medium text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                            @foreach($supportedBanks as $b)
                                <option value="{{ $b }}">{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Account Number -->
                    <div>
                        <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                            10-Digit Account Number
                        </label>
                        <input type="text" name="account_number" maxlength="10" x-model="accountNumber" placeholder="0234 567 891" required
                               class="w-full px-4 py-3 bg-white border-2 border-ledgerpay-navy rounded-2xl text-base font-mono tracking-wider font-bold text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">

                        <!-- Resolved Name Badge -->
                        <div class="mt-2 p-2.5 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen text-xs font-bold flex items-center gap-2">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span x-text="accountName"></span>
                        </div>
                    </div>

                    <!-- Amount & Note Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                                Amount (NGN)
                            </label>
                            <input type="number" name="amount" min="100" x-model="amount" placeholder="45,000" required
                                   class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-lg font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                                Remark / Note
                            </label>
                            <input type="text" name="narration" x-model="narration" placeholder="e.g. Rent contribution"
                                   class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xs font-medium text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                        </div>
                    </div>

                    <!-- Quick Amount Chips -->
                    <div class="flex gap-2 text-xs font-semibold">
                        <button type="button" @click="amount = 5000" class="px-3 py-1 bg-ledgerpay-mist hover:bg-ledgerpay-cloud rounded-lg text-ledgerpay-navy">₦5,000</button>
                        <button type="button" @click="amount = 10000" class="px-3 py-1 bg-ledgerpay-mist hover:bg-ledgerpay-cloud rounded-lg text-ledgerpay-navy">₦10,000</button>
                        <button type="button" @click="amount = 20000" class="px-3 py-1 bg-ledgerpay-mist hover:bg-ledgerpay-cloud rounded-lg text-ledgerpay-navy">₦20,000</button>
                        <button type="button" @click="amount = 45000" class="px-3 py-1 bg-ledgerpay-mist hover:bg-ledgerpay-cloud rounded-lg text-ledgerpay-navy">₦45,000</button>
                    </div>

                    <!-- Save as Beneficiary Option -->
                    <label class="flex items-center gap-2 pt-2 cursor-pointer text-xs font-semibold text-ledgerpay-navy">
                        <input type="checkbox" name="save_beneficiary" value="1" x-model="saveBen"
                               class="rounded border-ledgerpay-cloud text-ledgerpay-navy focus:ring-ledgerpay-evergreen">
                        <span>Save as beneficiary for future transfers</span>
                    </label>

                    <!-- Breakdown Box (Matching Brand DC Transfers) -->
                    <div class="p-4 rounded-2xl bg-ledgerpay-mist space-y-2 text-xs border border-ledgerpay-cloud">
                        <div class="flex justify-between text-ledgerpay-slate">
                            <span>Transfer Fee:</span>
                            <strong class="text-ledgerpay-navy font-mono">₦10.00</strong>
                        </div>
                        <div class="flex justify-between text-ledgerpay-slate">
                            <span>Settlement:</span>
                            <span class="text-ledgerpay-evergreen font-bold">Instant (NIP 24/7)</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-ledgerpay-cloud text-sm font-bold text-ledgerpay-navy">
                            <span>Total Debit:</span>
                            <span class="font-mono">₦<span x-text="(Number(amount) + 10).toLocaleString('en-US', {minimumFractionDigits: 2})"></span></span>
                        </div>
                    </div>

                    <button type="button" @click="openConfirm"
                            class="w-full py-4 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition shadow-md flex items-center justify-center gap-2">
                        <span>Continue to Authorization</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>

            <!-- Side Balance & Limits Guidance - Col 5 -->
            <div class="lg:col-span-5 space-y-5">
                <div class="p-6 rounded-3xl bg-ledgerpay-navy text-white space-y-3">
                    <span class="text-xs text-ledgerpay-fog uppercase font-semibold">Your Wallet Balance</span>
                    <div class="text-3xl font-bold font-sora font-mono">
                        ₦{{ number_format($user->wallet_balance ?? 184250, 2) }}
                    </div>
                    <div class="text-xs text-ledgerpay-mint pt-2 border-t border-ledgerpay-navy700">
                        Daily Limit: <strong>₦{{ number_format(($user->kyc_tier ?? 1) == 2 ? 500000 : 50000, 2) }}</strong>
                    </div>
                </div>

                <div class="p-6 rounded-3xl bg-white border border-ledgerpay-cloud space-y-3 text-xs text-ledgerpay-slate">
                    <h4 class="font-bold font-sora text-ledgerpay-navy">Instant Transfer Guarantee</h4>
                    <p class="leading-relaxed text-ledgerpay-steel">
                        All interbank transfers route over the Nigeria Inter-Bank Settlement System (NIBSS) Instant Payment switch. Receipts are generated in real-time.
                    </p>
                    <div class="pt-2 text-ledgerpay-navy font-semibold flex items-center gap-1.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                        <span>Protected by 4-digit Transaction PIN</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 1. Modal Confirm (Matching Brand DC Modal Confirm) -->
        <div x-show="confirmModal" x-cloak class="relative z-50" role="dialog" aria-modal="true">
            <div x-show="confirmModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="confirmModal = false"></div>
            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div x-show="confirmModal"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5 border border-ledgerpay-cloud">

                    <div class="flex items-center justify-between">
                        <h3 class="font-bold font-sora text-lg text-ledgerpay-navy">Confirm Transfer</h3>
                        <button @click="confirmModal = false" class="w-8 h-8 rounded-full bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-steel hover:text-ledgerpay-navy">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="text-center py-2 space-y-1">
                        <span class="text-xs text-ledgerpay-steel font-medium">You are sending</span>
                        <div class="text-3xl font-bold font-sora text-ledgerpay-navy font-mono">
                            ₦<span x-text="Number(amount).toLocaleString('en-US', {minimumFractionDigits: 2})"></span>
                        </div>
                    </div>

                    <div class="bg-ledgerpay-mist rounded-2xl p-4 space-y-2.5 text-xs">
                        <div class="flex justify-between text-ledgerpay-slate">
                            <span>Recipient:</span>
                            <strong class="text-ledgerpay-navy font-bold" x-text="accountName"></strong>
                        </div>
                        <div class="flex justify-between text-ledgerpay-slate">
                            <span>Bank:</span>
                            <span class="font-semibold text-ledgerpay-navy" x-text="bankName"></span>
                        </div>
                        <div class="flex justify-between text-ledgerpay-slate">
                            <span>Account Number:</span>
                            <span class="font-mono text-ledgerpay-navy" x-text="accountNumber"></span>
                        </div>
                        <div class="flex justify-between text-ledgerpay-slate">
                            <span>Transfer Fee:</span>
                            <span class="font-mono text-ledgerpay-navy">₦10.00</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-ledgerpay-cloud text-sm font-bold text-ledgerpay-navy">
                            <span>Total Debit:</span>
                            <span class="font-mono">₦<span x-text="(Number(amount) + 10).toLocaleString('en-US', {minimumFractionDigits: 2})"></span></span>
                        </div>
                    </div>

                    <p class="text-[11px] text-ledgerpay-steel leading-relaxed">
                        Please verify details carefully. Payments to bank accounts cannot be reversed once processed.
                    </p>

                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <button type="button" @click="confirmModal = false"
                                class="py-3 rounded-full bg-ledgerpay-mist text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-cloud transition">
                            Back
                        </button>
                        <button type="button" @click="openPin"
                                class="py-3 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition shadow-sm">
                            Authorize with PIN
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Modal PIN Pad (Matching Brand DC Modal PIN) -->
        <div x-show="pinModal" x-cloak class="relative z-50" role="dialog" aria-modal="true">
            <div x-show="pinModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="pinModal = false"></div>
            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div x-show="pinModal"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="bg-white rounded-3xl max-w-xs w-full p-6 shadow-2xl flex flex-col items-center gap-5 border border-ledgerpay-cloud">

                    <div class="w-full flex items-center justify-between">
                        <span class="font-bold font-sora text-base text-ledgerpay-navy">Enter PIN</span>
                        <button @click="pinModal = false" class="w-7 h-7 rounded-full bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-steel hover:text-ledgerpay-navy">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>

                    <p class="text-xs text-ledgerpay-steel text-center">
                        Enter your 4-digit transaction PIN to complete this transfer. (Demo code: <strong class="text-ledgerpay-evergreen">1234</strong>)
                    </p>

                    <!-- PIN 4 Dots -->
                    <div class="flex gap-4 justify-center py-2">
                        <template x-for="i in [0, 1, 2, 3]">
                            <span class="w-4 h-4 rounded-full border-2 border-ledgerpay-navy transition-all"
                                  :class="pin.length > i ? 'bg-ledgerpay-navy' : 'bg-transparent'"></span>
                        </template>
                    </div>

                    <!-- 3x4 Keypad -->
                    <div class="grid grid-cols-3 gap-2.5 w-full max-w-[240px]">
                        <template x-for="num in ['1', '2', '3', '4', '5', '6', '7', '8', '9', '', '0', '⌫']">
                            <button type="button"
                                    x-show="num !== ''"
                                    @click="num === '⌫' ? deleteKey() : pressKey(num)"
                                    class="h-14 rounded-2xl bg-ledgerpay-mist hover:bg-ledgerpay-cloud text-ledgerpay-navy font-bold font-sora text-xl flex items-center justify-center transition active:scale-95">
                                <span x-text="num"></span>
                            </button>
                        </template>
                    </div>

                    <button type="button" @click="pin='1234'; document.getElementById('transferForm').submit();"
                            class="text-xs font-bold text-ledgerpay-evergreen hover:underline">
                        Auto-fill Demo PIN (1234) & Submit
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
