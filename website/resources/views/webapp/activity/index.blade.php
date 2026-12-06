@extends('layouts.webapp')

@section('title', 'Activity Overview & Transactions — Paytrel')

@section('content')
    <div class="space-y-7">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-paytrel-evergreen font-mono">Ledger</span>
                <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight mt-1">
                    Activity Overview
                </h1>
                <p class="text-xs text-paytrel-steel mt-0.5">
                    Real-time transaction history, categorized summaries and instant receipts.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('app.wallet.statements') }}" class="px-4 py-2.5 rounded-full bg-paytrel-navy text-white text-xs font-bold hover:bg-paytrel-navy700 transition flex items-center gap-2 shadow-sm">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Export Statement</span>
                </a>
            </div>
        </div>

        <!-- Metric Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-5 bg-white rounded-3xl border border-paytrel-cloud shadow-sm">
                <span class="text-xs text-paytrel-steel font-medium">Total Inflows</span>
                <div class="text-2xl font-bold font-sora text-paytrel-evergreen mt-1 font-mono">
                    +₦{{ number_format($totalInflow, 2) }}
                </div>
            </div>

            <div class="p-5 bg-white rounded-3xl border border-paytrel-cloud shadow-sm">
                <span class="text-xs text-paytrel-steel font-medium">Total Outflows</span>
                <div class="text-2xl font-bold font-sora text-paytrel-navy mt-1 font-mono">
                    -₦{{ number_format($totalOutflow, 2) }}
                </div>
            </div>

            <div class="p-5 bg-white rounded-3xl border border-paytrel-cloud shadow-sm">
                <span class="text-xs text-paytrel-steel font-medium">Total Records</span>
                <div class="text-2xl font-bold font-sora text-paytrel-slate mt-1 font-mono">
                    {{ number_format($totalCount) }} Transactions
                </div>
            </div>
        </div>

        <!-- Filter Controls (Matching Brand DC Transactions) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 flex-wrap">
            <div class="flex gap-2 overflow-x-auto pb-1 text-xs font-semibold">
                <a href="{{ route('app.activity', ['filter' => 'all', 'range' => $currentRange]) }}"
                   class="px-4 py-2 rounded-full transition {{ $currentFilter === 'all' ? 'bg-paytrel-navy text-white' : 'bg-white text-paytrel-steel border border-paytrel-cloud hover:text-paytrel-navy' }}">
                    All
                </a>
                <a href="{{ route('app.activity', ['filter' => 'transfers', 'range' => $currentRange]) }}"
                   class="px-4 py-2 rounded-full transition {{ $currentFilter === 'transfers' ? 'bg-paytrel-navy text-white' : 'bg-white text-paytrel-steel border border-paytrel-cloud hover:text-paytrel-navy' }}">
                    Bank Transfers
                </a>
                <a href="{{ route('app.activity', ['filter' => 'inflow', 'range' => $currentRange]) }}"
                   class="px-4 py-2 rounded-full transition {{ $currentFilter === 'inflow' ? 'bg-paytrel-navy text-white' : 'bg-white text-paytrel-steel border border-paytrel-cloud hover:text-paytrel-navy' }}">
                    Money In
                </a>
                <a href="{{ route('app.activity', ['filter' => 'bills', 'range' => $currentRange]) }}"
                   class="px-4 py-2 rounded-full transition {{ $currentFilter === 'bills' ? 'bg-paytrel-navy text-white' : 'bg-white text-paytrel-steel border border-paytrel-cloud hover:text-paytrel-navy' }}">
                    Bills & Utilities
                </a>
            </div>

            <!-- Range Selector -->
            <div class="flex items-center gap-1.5 text-xs">
                <span class="text-paytrel-steel">Range:</span>
                <a href="{{ route('app.activity', ['filter' => $currentFilter, 'range' => '7days']) }}"
                   class="px-2.5 py-1 rounded-lg {{ $currentRange === '7days' ? 'bg-paytrel-navy text-white font-bold' : 'text-paytrel-slate hover:bg-paytrel-mist' }}">
                    7D
                </a>
                <a href="{{ route('app.activity', ['filter' => $currentFilter, 'range' => '30days']) }}"
                   class="px-2.5 py-1 rounded-lg {{ $currentRange === '30days' ? 'bg-paytrel-navy text-white font-bold' : 'text-paytrel-slate hover:bg-paytrel-mist' }}">
                    30D
                </a>
                <a href="{{ route('app.activity', ['filter' => $currentFilter, 'range' => 'this_month']) }}"
                   class="px-2.5 py-1 rounded-lg {{ $currentRange === 'this_month' ? 'bg-paytrel-navy text-white font-bold' : 'text-paytrel-slate hover:bg-paytrel-mist' }}">
                    This Month
                </a>
            </div>
        </div>

        <!-- Transactions Table (Exact Brand DC Grid Layout) -->
        <div class="bg-white rounded-3xl border border-paytrel-cloud shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead>
                        <tr class="border-b border-paytrel-cloud bg-paytrel-mist/40 text-[11px] font-bold uppercase tracking-wider text-paytrel-steel">
                            <th class="py-3.5 px-6">Description</th>
                            <th class="py-3.5 px-4">Category</th>
                            <th class="py-3.5 px-4">Date</th>
                            <th class="py-3.5 px-4">Reference</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-6 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paytrel-cloud text-xs">
                        @forelse($transactions as $tx)
                            <tr onclick="window.location='{{ route('app.banking.receipt', $tx->reference) }}'"
                                class="hover:bg-paytrel-mist/50 transition cursor-pointer">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full {{ $tx->is_credit ? 'bg-paytrel-successBg text-paytrel-evergreen' : 'bg-paytrel-mist text-paytrel-navy' }} flex items-center justify-center shrink-0">
                                            @if($tx->is_credit)
                                                <i data-lucide="arrow-down-left" class="w-4 h-4"></i>
                                            @else
                                                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-sm text-paytrel-navy font-sora">{{ $tx->title }}</div>
                                            @if($tx->narration)
                                                <div class="text-[11px] text-paytrel-steel truncate max-w-xs">{{ $tx->narration }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-paytrel-slate font-medium">
                                    {{ $tx->category }}
                                </td>
                                <td class="py-4 px-4 text-paytrel-steel whitespace-nowrap">
                                    {{ $tx->created_at->format('d M, h:i A') }}
                                </td>
                                <td class="py-4 px-4 font-mono text-[11px] text-paytrel-steel">
                                    {{ $tx->reference }}
                                </td>
                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full {{ $tx->status === 'successful' ? 'bg-paytrel-successBg text-paytrel-evergreen' : ($tx->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                                        {{ ucfirst($tx->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <span class="font-bold text-sm font-sora font-mono {{ $tx->is_credit ? 'text-paytrel-evergreen' : 'text-paytrel-navy' }}">
                                        {{ $tx->is_credit ? '+' : '-' }}{{ $tx->formatted_amount }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-12 text-center text-paytrel-steel text-xs">
                                    No transactions match your selected filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="p-4 border-t border-paytrel-cloud">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
