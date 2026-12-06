@extends('layouts.webapp')

@section('title', 'Overview — LedgerPay Customer Web App')

@section('content')
    <div class="space-y-7" x-data="{
        balanceHidden: false,
        copyAccount() {
            navigator.clipboard.writeText('{{ $user->virtual_account_number ?? '8035550142' }}');
            alert('Virtual account number copied!');
        }
    }">
        <!-- Welcome Greeting & Assigned Virtual Account -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">Overview</span>
                <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                    Good morning, {{ explode(' ', $user->name ?? 'Adaeze')[0] }}
                </h1>
                <p class="text-xs text-ledgerpay-steel mt-0.5">
                    Your personal financial overview is calm and up-to-date.
                </p>
            </div>

            <!-- Virtual Funding Account Pill -->
            <div class="p-3.5 bg-white rounded-2xl border border-ledgerpay-cloud shadow-sm flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                    </div>
                    <div class="text-xs">
                        <div class="text-ledgerpay-steel font-medium">LedgerPay Funding Account:</div>
                        <div class="font-bold font-mono text-ledgerpay-navy text-sm">
                            {{ $user->virtual_account_number ?? '803 555 0142' }}
                            <span class="text-[11px] font-normal text-ledgerpay-steel font-sans">({{ $user->partner_bank ?? 'Providus Bank' }})</span>
                        </div>
                    </div>
                </div>
                <button @click="copyAccount" title="Copy account number" class="px-2.5 py-1.5 rounded-lg bg-ledgerpay-mist text-ledgerpay-navy text-xs font-semibold hover:bg-ledgerpay-cloud transition flex items-center gap-1">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span>Copy</span>
                </button>
            </div>
        </div>

        <!-- Main Cards Grid: Balance Card + Cashflow Analytics -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Wallet Balance Card (Brand Navy #101D32) - Col 7 -->
            <div class="lg:col-span-7 bg-ledgerpay-navy text-white p-7 sm:p-8 rounded-3xl relative overflow-hidden flex flex-col justify-between shadow-lg min-h-[220px]">
                <!-- Brand Geometric Arc Strips in #1E2D47 and #A7F3D0 -->
                <div class="absolute right-0 top-6 space-y-2 opacity-25 pointer-events-none select-none">
                    <div class="w-36 h-4 bg-ledgerpay-navy700 rounded-l-full"></div>
                    <div class="w-48 h-4 bg-white rounded-l-full"></div>
                    <div class="w-28 h-4 bg-ledgerpay-mint rounded-l-full"></div>
                </div>

                <div class="relative z-10 space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-ledgerpay-fog uppercase tracking-wider font-semibold">Wallet balance</span>
                        <button @click="balanceHidden = !balanceHidden" class="text-xs text-ledgerpay-mint font-semibold hover:underline flex items-center gap-1">
                            <span x-text="balanceHidden ? 'Show balance' : 'Hide balance'"></span>
                        </button>
                    </div>

                    <div class="text-3xl sm:text-4xl lg:text-5xl font-bold font-sora tracking-tight">
                        <span x-show="!balanceHidden">₦{{ number_format($user->wallet_balance ?? 184250, 2) }}</span>
                        <span x-show="balanceHidden">₦ ••••••••</span>
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="relative z-10 pt-6 flex flex-wrap gap-2.5">
                    <a href="{{ route('app.wallet.add-money') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-bold bg-ledgerpay-mint text-ledgerpay-navy hover:bg-emerald-200 transition font-sora text-xs shadow-sm">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Add money</span>
                    </a>

                    <a href="{{ route('app.banking.transfer') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-bold bg-ledgerpay-navy700 text-white hover:bg-ledgerpay-slate transition font-sora text-xs border border-ledgerpay-navy700">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Transfer</span>
                    </a>

                    <a href="{{ route('products.bills') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-bold bg-ledgerpay-navy700 text-white hover:bg-ledgerpay-slate transition font-sora text-xs border border-ledgerpay-navy700">
                        <i data-lucide="layout-grid" class="w-4 h-4"></i>
                        <span>Pay bills</span>
                    </a>
                </div>
            </div>

            <!-- Cashflow Analytics Cards - Col 5 -->
            <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                <div class="p-5 bg-white rounded-3xl border border-ledgerpay-cloud shadow-sm flex flex-col justify-between">
                    <span class="text-xs text-ledgerpay-steel font-medium">Money in · Nov</span>
                    <div class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-evergreen mt-2 font-mono">
                        +₦{{ number_format($moneyIn, 2) }}
                    </div>
                </div>

                <div class="p-5 bg-white rounded-3xl border border-ledgerpay-cloud shadow-sm flex flex-col justify-between">
                    <span class="text-xs text-ledgerpay-steel font-medium">Money out · Nov</span>
                    <div class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mt-2 font-mono">
                        -₦{{ number_format($moneyOut, 2) }}
                    </div>
                </div>

                <!-- Spend Distribution Bar -->
                <div class="col-span-2 p-5 bg-white rounded-3xl border border-ledgerpay-cloud shadow-sm space-y-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-ledgerpay-navy">Monthly Outflow Breakdown</span>
                        <span class="text-ledgerpay-steel">Transfers • Power • Data</span>
                    </div>
                    <div class="flex h-3 rounded-full overflow-hidden bg-ledgerpay-cloud">
                        <span class="w-[52%] bg-ledgerpay-navy" title="Bank Transfers"></span>
                        <span class="w-[22%] bg-ledgerpay-slate" title="Power / DISCO"></span>
                        <span class="w-[14%] bg-ledgerpay-evergreen" title="Airtime / Data"></span>
                        <span class="w-[12%] bg-ledgerpay-mint" title="Cable TV"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product & Feature Shortcuts -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <a href="{{ route('app.banking.transfer') }}" class="p-4 bg-white rounded-2xl border border-ledgerpay-cloud hover:border-ledgerpay-evergreen transition shadow-sm flex flex-col justify-between space-y-2 group">
                <div class="w-9 h-9 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center group-hover:scale-105 transition">
                    <i data-lucide="send" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="text-xs font-bold text-ledgerpay-navy font-sora">Bank Transfer</div>
                    <div class="text-[10px] text-ledgerpay-steel">Send to any bank</div>
                </div>
            </a>

            <a href="{{ route('app.services.airtime') }}" class="p-4 bg-white rounded-2xl border border-ledgerpay-cloud hover:border-ledgerpay-evergreen transition shadow-sm flex flex-col justify-between space-y-2 group">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-900 flex items-center justify-center group-hover:scale-105 transition">
                    <i data-lucide="phone" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="text-xs font-bold text-ledgerpay-navy font-sora">Buy Airtime</div>
                    <div class="text-[10px] text-ledgerpay-steel">Zero fee top-up</div>
                </div>
            </a>

            <a href="{{ route('app.services.data') }}" class="p-4 bg-white rounded-2xl border border-ledgerpay-cloud hover:border-ledgerpay-evergreen transition shadow-sm flex flex-col justify-between space-y-2 group">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center group-hover:scale-105 transition">
                    <i data-lucide="wifi" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="text-xs font-bold text-ledgerpay-navy font-sora">Data Bundles</div>
                    <div class="text-[10px] text-ledgerpay-steel">Instant provisioning</div>
                </div>
            </a>

            <a href="{{ route('app.services.electricity') }}" class="p-4 bg-white rounded-2xl border border-ledgerpay-cloud hover:border-ledgerpay-evergreen transition shadow-sm flex flex-col justify-between space-y-2 group">
                <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-800 flex items-center justify-center group-hover:scale-105 transition">
                    <i data-lucide="zap" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="text-xs font-bold text-ledgerpay-navy font-sora">Electricity</div>
                    <div class="text-[10px] text-ledgerpay-steel">20-digit tokens</div>
                </div>
            </a>

            <a href="{{ route('app.services.cable') }}" class="p-4 bg-white rounded-2xl border border-ledgerpay-cloud hover:border-ledgerpay-evergreen transition shadow-sm flex flex-col justify-between space-y-2 group">
                <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center group-hover:scale-105 transition">
                    <i data-lucide="tv" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="text-xs font-bold text-ledgerpay-navy font-sora">Cable TV</div>
                    <div class="text-[10px] text-ledgerpay-steel">DStv, GOtv, StarTimes</div>
                </div>
            </a>

            <a href="{{ route('app.social.dashboard') }}" class="p-4 bg-white rounded-2xl border border-ledgerpay-cloud hover:border-ledgerpay-evergreen transition shadow-sm flex flex-col justify-between space-y-2 group">
                <div class="w-9 h-9 rounded-xl bg-pink-100 text-pink-700 flex items-center justify-center group-hover:scale-105 transition">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="text-xs font-bold text-ledgerpay-navy font-sora">Social Boost</div>
                    <div class="text-[10px] text-ledgerpay-steel">Organic creator reach</div>
                </div>
            </a>
        </div>

        <!-- Recent Transactions Activity -->
        <div class="bg-white rounded-3xl border border-ledgerpay-cloud shadow-sm overflow-hidden">
            <div class="p-6 border-b border-ledgerpay-cloud flex items-center justify-between">
                <div>
                    <h3 class="font-bold font-sora text-base text-ledgerpay-navy">Recent Transactions</h3>
                    <p class="text-xs text-ledgerpay-steel mt-0.5">Real-time settlement status directly from the switch.</p>
                </div>

                <a href="{{ route('app.activity') }}" class="text-xs font-bold text-ledgerpay-evergreen hover:underline flex items-center gap-1">
                    <span>View all transactions</span>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="divide-y divide-ledgerpay-cloud">
                @forelse($recentTransactions as $tx)
                    <a href="{{ route('app.banking.receipt', $tx->reference) }}" class="p-5 sm:px-6 flex items-center justify-between gap-4 hover:bg-ledgerpay-mist/40 transition">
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
                                <div class="text-xs text-ledgerpay-steel">{{ $tx->category }} • {{ $tx->created_at->format('d M, h:i A') }}</div>
                            </div>
                        </div>

                        <div class="text-right">
                            <div class="font-bold font-sora text-sm {{ $tx->is_credit ? 'text-ledgerpay-evergreen' : 'text-ledgerpay-navy' }}">
                                {{ $tx->is_credit ? '+' : '-' }}{{ $tx->formatted_amount }}
                            </div>
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-ledgerpay-evergreen bg-ledgerpay-successBg px-2 py-0.5 rounded-full mt-0.5">
                                <i data-lucide="check" class="w-3 h-3"></i>
                                <span>{{ ucfirst($tx->status) }}</span>
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="p-12 text-center text-ledgerpay-steel text-xs">
                        No transactions recorded yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
