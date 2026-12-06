@extends('layouts.webapp')

@section('title', 'Transaction Management - Paytrel')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <span>Transactions</span>
                <span>/</span>
                <span class="text-paytrel-evergreen">All Records</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-paytrel-navy">Transaction Management</h1>
            <p class="text-sm text-paytrel-steel mt-0.5">Unified ledger across wallet, banking, bills, cards and digital products.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.transactions.download') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-paytrel-fog text-paytrel-navy text-sm font-semibold hover:bg-paytrel-mist transition shadow-sm">
                <i data-lucide="download" class="w-4 h-4 text-paytrel-steel"></i>
                <span>Export / Download</span>
            </a>
            <a href="{{ route('app.banking.transfer') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-paytrel-navy text-white text-sm font-semibold hover:bg-paytrel-navy700 transition shadow-sm">
                <i data-lucide="send" class="w-4 h-4 text-paytrel-mint"></i>
                <span>Send Money</span>
            </a>
        </div>
    </div>

    <!-- Quick Navigation Sub-Tabs (Pages 85, 88, 89, 90, 91) -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-paytrel-cloud scrollbar-none text-sm">
        <a href="{{ route('app.transactions.index') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-paytrel-navy text-white shadow-sm">
            All Transactions
        </a>
        <a href="{{ route('app.transactions.pending') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Pending <span class="ml-1 px-1.5 py-0.2 text-xs rounded-full bg-paytrel-warningBg text-paytrel-warning font-bold">{{ $pendingCount }}</span>
        </a>
        <a href="{{ route('app.transactions.failed') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Failed Purchases
        </a>
        <a href="{{ route('app.transactions.refunds') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Refunds & Reversals
        </a>
        <a href="{{ route('app.transactions.download') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Download Statements
        </a>
    </div>

    <!-- Metrics Banner -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-paytrel-fog shadow-sm">
            <span class="text-xs font-medium text-paytrel-steel uppercase">Total Volume</span>
            <div class="text-xl font-bold font-sora text-paytrel-navy mt-1">₦{{ number_format($totalVolume, 2) }}</div>
            <div class="text-[11px] text-paytrel-steel mt-0.5">All time debits & credits</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-paytrel-fog shadow-sm">
            <span class="text-xs font-medium text-paytrel-steel uppercase">Successful</span>
            <div class="text-xl font-bold font-sora text-paytrel-evergreen mt-1">{{ number_format($successfulCount) }}</div>
            <div class="text-[11px] text-paytrel-steel mt-0.5">Fully settled records</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-paytrel-fog shadow-sm">
            <span class="text-xs font-medium text-paytrel-steel uppercase">Pending</span>
            <div class="text-xl font-bold font-sora text-paytrel-warning mt-1">{{ number_format($pendingCount) }}</div>
            <div class="text-[11px] text-paytrel-steel mt-0.5">Awaiting switch callback</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-paytrel-fog shadow-sm">
            <span class="text-xs font-medium text-paytrel-steel uppercase">Failed / Reversed</span>
            <div class="text-xl font-bold font-sora text-paytrel-error mt-1">{{ number_format($failedCount) }}</div>
            <div class="text-[11px] text-paytrel-steel mt-0.5">Disputed or refunded</div>
        </div>
    </div>

    <!-- Filter Bar (Page 87: Transaction Filters) -->
    <div class="bg-white p-5 rounded-2xl border border-paytrel-fog shadow-sm">
        <form method="GET" action="{{ route('app.transactions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">Search</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3 top-3 text-paytrel-steel"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ref, beneficiary, title..." class="w-full pl-9 pr-3 py-2 text-sm rounded-xl border border-paytrel-fog focus:border-paytrel-navy focus:ring-0">
                </div>
            </div>

            <!-- Category -->
            <div>
                <label class="block text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">Product</label>
                <select name="category" class="w-full px-3 py-2 text-sm rounded-xl border border-paytrel-fog focus:border-paytrel-navy focus:ring-0 bg-white">
                    <option value="all">All Products</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 text-sm rounded-xl border border-paytrel-fog focus:border-paytrel-navy focus:ring-0 bg-white">
                    <option value="all">All Statuses</option>
                    <option value="successful" {{ request('status') === 'successful' ? 'selected' : '' }}>Successful</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="reversed" {{ request('status') === 'reversed' ? 'selected' : '' }}>Reversed</option>
                </select>
            </div>

            <!-- Type -->
            <div>
                <label class="block text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">Type</label>
                <select name="type" class="w-full px-3 py-2 text-sm rounded-xl border border-paytrel-fog focus:border-paytrel-navy focus:ring-0 bg-white">
                    <option value="all">All Types</option>
                    <option value="credit" {{ request('type') === 'credit' ? 'selected' : '' }}>Credit (In)</option>
                    <option value="debit" {{ request('type') === 'debit' ? 'selected' : '' }}>Debit (Out)</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-paytrel-navy text-white text-sm font-semibold hover:bg-paytrel-navy700 transition">
                    Filter
                </button>
                <a href="{{ route('app.transactions.index') }}" class="p-2 rounded-xl border border-paytrel-fog text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-mist transition" title="Clear Filters">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Transactions Table (Page 85: All Transactions) -->
    <div class="bg-white rounded-2xl border border-paytrel-fog shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-paytrel-mist border-b border-paytrel-cloud text-xs font-semibold text-paytrel-steel uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Transaction / Reference</th>
                        <th class="py-3.5 px-4">Product Category</th>
                        <th class="py-3.5 px-4">Channel / Recipient</th>
                        <th class="py-3.5 px-4">Amount</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paytrel-cloud">
                    @forelse($transactions as $tx)
                        <tr class="hover:bg-paytrel-mist/50 transition">
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-paytrel-navy text-sm">{{ $tx->title }}</div>
                                <div class="text-xs text-paytrel-steel flex items-center gap-2 mt-0.5 font-mono">
                                    <span>{{ $tx->reference }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $tx->created_at->format('d M Y, H:i') }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-paytrel-mist border border-paytrel-fog text-paytrel-navy">
                                    {{ $tx->category }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="text-xs font-medium text-paytrel-navy">{{ $tx->recipient_name ?: 'Paytrel System' }}</div>
                                <div class="text-[11px] text-paytrel-steel">{{ $tx->recipient_bank ? $tx->recipient_bank . ' · ' . $tx->recipient_account : ($tx->channel ?? 'Wallet') }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold text-sm {{ $tx->type === 'credit' ? 'text-paytrel-evergreen' : 'text-paytrel-navy' }}">
                                    {{ $tx->type === 'credit' ? '+' : '-' }}₦{{ number_format($tx->amount, 2) }}
                                </div>
                                @if($tx->fee > 0)
                                    <div class="text-[10px] text-paytrel-steel">Fee: ₦{{ number_format($tx->fee, 2) }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if($tx->status === 'successful')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-paytrel-successBg text-paytrel-evergreen">
                                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                        <span>Successful</span>
                                    </span>
                                @elseif($tx->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-paytrel-warningBg text-paytrel-warning">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                        <span>Pending</span>
                                    </span>
                                @elseif($tx->status === 'reversed')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-paytrel-cloud text-paytrel-slate">
                                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                                        <span>Reversed</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-paytrel-errorBg text-paytrel-error">
                                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                        <span>Failed</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('app.transactions.show', $tx->reference) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-paytrel-mist hover:bg-paytrel-cloud text-paytrel-navy transition">
                                    <span>Details</span>
                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-paytrel-steel">
                                <i data-lucide="file-question" class="w-10 h-10 mx-auto text-paytrel-fog mb-2"></i>
                                <div class="font-semibold text-paytrel-navy">No transactions found</div>
                                <div class="text-xs text-paytrel-steel mt-1">Try adjusting your search keywords or active filters.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="p-4 border-t border-paytrel-cloud bg-paytrel-mist flex items-center justify-between">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
