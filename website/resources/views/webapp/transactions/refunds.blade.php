@extends('layouts.webapp')

@section('title', 'Refunds & Reversals - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.transactions.index') }}" class="hover:text-ledgerpay-navy">Transactions</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Refunds & Reversals</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Refunds and Reversals</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Comprehensive audit log of returned funds, switch auto-reversals and resolved disputes.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.transactions.download') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-sm font-semibold hover:bg-ledgerpay-mist transition shadow-sm">
                <i data-lucide="download" class="w-4 h-4 text-ledgerpay-steel"></i>
                <span>Download Report</span>
            </a>
        </div>
    </div>

    <!-- Quick Navigation Sub-Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-ledgerpay-cloud scrollbar-none text-sm">
        <a href="{{ route('app.transactions.index') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            All Transactions
        </a>
        <a href="{{ route('app.transactions.pending') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Pending
        </a>
        <a href="{{ route('app.transactions.failed') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Failed Purchases
        </a>
        <a href="{{ route('app.transactions.refunds') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-ledgerpay-navy text-white shadow-sm">
            Refunds & Reversals <span class="ml-1 px-1.5 py-0.2 text-xs rounded-full bg-ledgerpay-mint text-ledgerpay-navy font-bold">{{ $transactions->total() }}</span>
        </a>
        <a href="{{ route('app.transactions.download') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Download Statements
        </a>
    </div>

    <!-- Explanatory Banner -->
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-start gap-3">
        <i data-lucide="check-check" class="w-5 h-5 text-ledgerpay-evergreen shrink-0 mt-0.5"></i>
        <div class="text-xs text-emerald-950 leading-relaxed">
            <span class="font-bold">Instant Credit Guarantee:</span> Whenever an upstream aggregator reports an unrecoverable failure for a debit or service, LedgerPay automatically credits your wallet balance. Reversals reflect immediately in your available balance without needing manual bank interventions.
        </div>
    </div>

    <!-- Table of Refunds & Reversals -->
    <div class="bg-white rounded-2xl border border-ledgerpay-fog shadow-sm overflow-hidden">
        @if($transactions->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-ledgerpay-mist/40 text-ledgerpay-steel text-xs uppercase font-semibold border-b border-ledgerpay-cloud">
                        <th class="py-3 px-4">Refund / Reversal Title</th>
                        <th class="py-3 px-4">Reference</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Amount Credited</th>
                        <th class="py-3 px-4">Reversal Date</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ledgerpay-cloud text-sm">
                    @foreach($transactions as $tx)
                    <tr class="hover:bg-ledgerpay-mist/20 transition">
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-emerald-100 text-ledgerpay-evergreen flex items-center justify-center shrink-0">
                                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                </div>
                                <div>
                                    <div class="font-semibold text-ledgerpay-navy">{{ $tx->title }}</div>
                                    <div class="text-xs text-ledgerpay-steel">{{ $tx->narration ?: 'Auto-reversal by settlement engine' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-mono text-xs font-semibold text-ledgerpay-steel">{{ $tx->reference }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-md bg-ledgerpay-mist text-ledgerpay-navy">
                                {{ $tx->category }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-bold font-sora text-ledgerpay-evergreen">+₦{{ number_format($tx->amount, 2) }}</span>
                        </td>
                        <td class="py-3 px-4 text-xs text-ledgerpay-steel">
                            {{ $tx->created_at->format('M d, Y · h:i A') }}
                        </td>
                        <td class="py-3 px-4 text-right">
                            <a href="{{ route('app.transactions.show', $tx->reference) }}" class="px-3 py-1.5 rounded-lg bg-white border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mist transition">
                                View Receipt
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-ledgerpay-cloud">
            {{ $transactions->links() }}
        </div>
        @else
        <div class="p-12 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-steel mb-3">
                <i data-lucide="history" class="w-7 h-7 text-ledgerpay-steel"></i>
            </div>
            <h3 class="text-base font-bold font-sora text-ledgerpay-navy">No Refunds or Reversals</h3>
            <p class="text-sm text-ledgerpay-steel mt-1 max-w-sm mx-auto">You have no refunded or reversed transactions recorded on your account.</p>
            <div class="mt-4">
                <a href="{{ route('app.transactions.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-semibold hover:bg-ledgerpay-navy700 transition">
                    Back to All Transactions
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
