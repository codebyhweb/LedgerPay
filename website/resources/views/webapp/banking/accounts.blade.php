@extends('layouts.webapp')

@section('title', 'Bank Account Management — LedgerPay')

@section('content')
    <div class="space-y-7" x-data="{
        addModal: false,
        bankName: '',
        accountNumber: '',
        accountName: '',
        isResolving: false,
        resolveName() {
            if (this.accountNumber.length === 10 && this.bankName !== '') {
                this.isResolving = true;
                setTimeout(() => {
                    this.accountName = '{{ strtoupper($user->name) }}';
                    this.isResolving = false;
                }, 600);
            }
        }
    }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">Settlement Channels</span>
                <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                    Bank Accounts
                </h1>
                <p class="text-xs text-ledgerpay-steel mt-0.5">
                    Manage your linked commercial bank accounts and funding details.
                </p>
            </div>

            <button @click="addModal = true"
                    class="px-5 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-2 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Bank Account</span>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Funding Account Info Card (Navy #101D32) - Col 5 -->
            <div class="lg:col-span-5 bg-ledgerpay-navy text-white rounded-3xl p-7 space-y-5 relative overflow-hidden shadow-md">
                <div class="space-y-1">
                    <span class="text-xs text-ledgerpay-fog uppercase tracking-wider font-semibold">Your LedgerPay Funding Account</span>
                    <div class="text-3xl font-bold font-mono tracking-wider">
                        {{ $user->virtual_account_number ?? '803 555 0142' }}
                    </div>
                    <div class="text-xs text-ledgerpay-mint font-semibold">
                        {{ $user->partner_bank ?? 'Providus Bank' }} • {{ $user->name }}
                    </div>
                </div>

                <p class="text-xs text-ledgerpay-fog/90 leading-relaxed">
                    Transfer from any Nigerian bank to this account to fund your wallet. Bank transfer funding is always 100% free with 24/7 instant crediting.
                </p>

                <div class="pt-2 flex gap-3">
                    <button onclick="navigator.clipboard.writeText('{{ $user->virtual_account_number ?? '8035550142' }}'); alert('Account copied!');"
                            class="px-4 py-2 rounded-full bg-ledgerpay-mint text-ledgerpay-navy text-xs font-bold hover:bg-emerald-200 transition flex items-center gap-1.5">
                        <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                        <span>Copy Details</span>
                    </button>
                </div>
            </div>

            <!-- Verified Withdrawal Accounts List - Col 7 -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-ledgerpay-cloud p-6 sm:p-7 shadow-sm space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-ledgerpay-cloud">
                    <div>
                        <h3 class="font-bold font-sora text-base text-ledgerpay-navy">Withdrawal Bank Accounts</h3>
                        <p class="text-xs text-ledgerpay-steel mt-0.5">Your verified accounts for payouts.</p>
                    </div>
                    <span class="text-xs font-mono font-bold text-ledgerpay-slate bg-ledgerpay-mist px-2.5 py-1 rounded-full">
                        {{ $accounts->count() }} Linked
                    </span>
                </div>

                <div class="divide-y divide-ledgerpay-cloud">
                    @forelse($accounts as $acc)
                        <div class="py-4 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-2xl bg-ledgerpay-mist flex items-center justify-center font-bold text-ledgerpay-navy font-sora text-sm shrink-0">
                                    <i data-lucide="landmark" class="w-5 h-5 text-ledgerpay-slate"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-bold text-sm text-ledgerpay-navy font-sora">{{ $acc->bank_name }}</h4>
                                        @if($acc->is_primary)
                                            <span class="text-[10px] font-bold px-2 py-0.5 bg-ledgerpay-successBg text-ledgerpay-evergreen rounded-full">Primary</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-ledgerpay-steel font-mono mt-0.5">
                                        {{ $acc->account_number }} • {{ $acc->account_name }}
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('app.banking.accounts.destroy', $acc->id) }}" method="POST" onsubmit="return confirm('Remove this linked bank account?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-ledgerpay-steel hover:text-red-600 transition" title="Delete account">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="py-12 text-center text-xs text-ledgerpay-steel space-y-2">
                            <i data-lucide="landmark" class="w-8 h-8 mx-auto text-ledgerpay-fog"></i>
                            <p class="font-bold text-ledgerpay-navy">No withdrawal accounts linked yet</p>
                            <p>Add your commercial bank account to withdraw funds from your wallet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Add Bank Account Modal (Matches Modal Add Bank in Brand DC) -->
        <div x-show="addModal" x-cloak class="relative z-50" role="dialog" aria-modal="true">
            <div x-show="addModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="addModal = false"></div>
            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div x-show="addModal"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5 border border-ledgerpay-cloud">

                    <div class="flex items-center justify-between">
                        <h3 class="font-bold font-sora text-lg text-ledgerpay-navy">Add Bank Account</h3>
                        <button @click="addModal = false" class="w-8 h-8 rounded-full bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-steel hover:text-ledgerpay-navy">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form action="{{ route('app.banking.accounts.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                                Bank Name
                            </label>
                            <select name="bank_name" x-model="bankName" @change="resolveName" required
                                    class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xs font-medium text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                                <option value="">Select a Nigerian Bank...</option>
                                @foreach($supportedBanks as $b)
                                    <option value="{{ $b }}">{{ $b }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                                10-Digit Account Number
                            </label>
                            <input type="text" name="account_number" maxlength="10" x-model="accountNumber" @input="resolveName" placeholder="0123456789" required
                                   class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-base font-mono tracking-wider text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                        </div>

                        <!-- Real-time Account Name Enquiry Result -->
                        <div>
                            <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                                Account Name
                            </label>
                            <div class="relative">
                                <input type="text" name="account_name" x-model="accountName" placeholder="Account name will resolve automatically..." required
                                       class="w-full px-4 py-3 bg-ledgerpay-mist border border-ledgerpay-cloud rounded-2xl text-xs font-bold text-ledgerpay-navy focus:outline-none">
                                <span x-show="isResolving" class="absolute right-3.5 top-3.5 text-xs text-ledgerpay-steel">
                                    Checking...
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition">
                            Verify & Save Bank Account
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
