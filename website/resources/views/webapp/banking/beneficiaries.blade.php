@extends('layouts.webapp')

@section('title', 'Beneficiaries — LedgerPay')

@section('content')
    <div class="space-y-7" x-data="{
        addModal: false,
        benName: '',
        benAccount: '',
        benBank: 'Guaranty Trust Bank',
        benType: 'bank'
    }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">Directory</span>
                <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                    Saved Beneficiaries
                </h1>
                <p class="text-xs text-ledgerpay-steel mt-0.5">
                    Frequently used commercial bank accounts and LedgerPay tags for quick transfers.
                </p>
            </div>

            <button @click="addModal = true"
                    class="px-5 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-2 shadow-sm">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Add Beneficiary</span>
            </button>
        </div>

        <!-- Search Bar (Matching Brand DC Beneficiaries) -->
        <div class="bg-white p-4 rounded-3xl border border-ledgerpay-cloud shadow-sm flex items-center justify-between gap-4">
            <form action="{{ route('app.banking.beneficiaries') }}" method="GET" class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-ledgerpay-steel absolute left-4 top-3"></i>
                <input type="text" name="q" value="{{ $query }}" placeholder="Search saved people by name or account number..."
                       class="w-full pl-11 pr-4 py-2 bg-ledgerpay-mist border border-ledgerpay-cloud rounded-full text-xs text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
            </form>
            <span class="text-xs text-ledgerpay-steel font-medium whitespace-nowrap">
                {{ $beneficiaries->total() }} People Saved
            </span>
        </div>

        <!-- Beneficiaries Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($beneficiaries as $ben)
                <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-5 shadow-sm hover:border-ledgerpay-navy transition space-y-4 flex flex-col justify-between">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-ledgerpay-mint text-ledgerpay-navy font-bold font-sora text-sm flex items-center justify-center shrink-0">
                                {{ $ben->initials }}
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-bold text-sm text-ledgerpay-navy font-sora truncate">{{ $ben->name }}</h4>
                                <div class="text-xs text-ledgerpay-steel font-mono truncate">
                                    {{ $ben->bank_name }} • {{ $ben->account_number }}
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('app.banking.beneficiaries.destroy', $ben->id) }}" method="POST" onsubmit="return confirm('Remove beneficiary?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-ledgerpay-steel hover:text-red-600 transition" title="Delete">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>

                    <div class="pt-3 border-t border-ledgerpay-cloud flex items-center justify-between">
                        <span class="text-[11px] font-bold text-ledgerpay-steel uppercase">
                            {{ $ben->type === 'ledgerpay' ? 'LedgerPay Tag' : 'NIP Interbank' }}
                        </span>

                        @if($ben->type === 'ledgerpay')
                            <a href="{{ route('app.banking.ledgerpay-transfer') }}?tag={{ urlencode($ben->ledgerpay_tag ?? $ben->account_number) }}"
                               class="px-4 py-1.5 rounded-full bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5">
                                <i data-lucide="send" class="w-3.5 h-3.5"></i>
                                <span>Send</span>
                            </a>
                        @else
                            <a href="{{ route('app.banking.transfer') }}?account={{ $ben->account_number }}&bank={{ urlencode($ben->bank_name) }}"
                               class="px-4 py-1.5 rounded-full bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5">
                                <i data-lucide="send" class="w-3.5 h-3.5"></i>
                                <span>Send</span>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-3xl border border-ledgerpay-cloud p-12 text-center text-xs text-ledgerpay-steel space-y-2">
                    <i data-lucide="users" class="w-8 h-8 mx-auto text-ledgerpay-fog"></i>
                    <p class="font-bold text-ledgerpay-navy">No beneficiaries found</p>
                    <p>Save people you transfer money to regularly for faster checkout.</p>
                </div>
            @endforelse
        </div>

        @if($beneficiaries->hasPages())
            <div class="pt-2">
                {{ $beneficiaries->links() }}
            </div>
        @endif

        <!-- Add Beneficiary Modal -->
        <div x-show="addModal" x-cloak class="relative z-50" role="dialog" aria-modal="true">
            <div x-show="addModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="addModal = false"></div>
            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div x-show="addModal"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5 border border-ledgerpay-cloud">

                    <div class="flex items-center justify-between">
                        <h3 class="font-bold font-sora text-lg text-ledgerpay-navy">Add Beneficiary</h3>
                        <button @click="addModal = false" class="w-8 h-8 rounded-full bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-steel hover:text-ledgerpay-navy">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form action="{{ route('app.banking.beneficiaries.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                                Beneficiary Type
                            </label>
                            <select name="type" x-model="benType" required
                                    class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xs font-medium text-ledgerpay-navy">
                                <option value="bank">Commercial Bank Account</option>
                                <option value="ledgerpay">LedgerPay User (@Tag / Phone)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                                Full Name
                            </label>
                            <input type="text" name="name" x-model="benName" placeholder="e.g. Halima Bello" required
                                   class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xs font-medium text-ledgerpay-navy">
                        </div>

                        <div x-show="benType === 'bank'">
                            <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2">
                                Bank Name
                            </label>
                            <input type="text" name="bank_name" x-model="benBank" placeholder="e.g. Zenith Bank"
                                   class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xs font-medium text-ledgerpay-navy">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2" x-text="benType === 'bank' ? 'Account Number' : 'LedgerPay Tag or Phone'">
                                Account Number
                            </label>
                            <input type="text" name="account_number" x-model="benAccount" placeholder="e.g. 0112348899" required
                                   class="w-full px-4 py-3 bg-white border border-ledgerpay-cloud rounded-2xl text-xs font-mono text-ledgerpay-navy">
                        </div>

                        <button type="submit" class="w-full py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition">
                            Save Beneficiary
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
