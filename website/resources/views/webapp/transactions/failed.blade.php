@extends('layouts.webapp')

@section('title', 'Failed Transactions - Paytrel')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.transactions.index') }}" class="hover:text-paytrel-navy">Transactions</a>
                <span>/</span>
                <span class="text-paytrel-error font-bold">Failed Purchases</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-paytrel-navy">Failed Transactions</h1>
            <p class="text-sm text-paytrel-steel mt-0.5">Failed purchases and available resolution actions including instant retry and dispute requests.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.support.ticket') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-paytrel-fog text-paytrel-error text-sm font-semibold hover:bg-red-50 transition shadow-sm">
                <i data-lucide="message-square" class="w-4 h-4"></i>
                <span>Open Resolution Ticket</span>
            </a>
        </div>
    </div>

    <!-- Quick Navigation Sub-Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-paytrel-cloud scrollbar-none text-sm">
        <a href="{{ route('app.transactions.index') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            All Transactions
        </a>
        <a href="{{ route('app.transactions.pending') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Pending
        </a>
        <a href="{{ route('app.transactions.failed') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-paytrel-navy text-white shadow-sm">
            Failed Purchases <span class="ml-1 px-1.5 py-0.2 text-xs rounded-full bg-paytrel-error text-white font-bold">{{ $transactions->total() }}</span>
        </a>
        <a href="{{ route('app.transactions.refunds') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Refunds & Reversals
        </a>
        <a href="{{ route('app.transactions.download') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud">
            Download Statements
        </a>
    </div>

    <!-- Resolution Info Banner -->
    <div class="p-4 rounded-2xl bg-red-50 border border-red-200 flex items-start gap-3">
        <i data-lucide="shield-alert" class="w-5 h-5 text-paytrel-error shrink-0 mt-0.5"></i>
        <div class="text-xs text-red-950 leading-relaxed">
            <span class="font-bold">Zero-Loss Policy:</span> When a bill purchase, card funding or transfer fails due to downstream switch timeouts or operator downtime, your funds are safely reserved. Debited funds that fail provider clearing are automatically reversed into your main wallet within 24 hours.
        </div>
    </div>

    <!-- Table of Failed Transactions -->
    <div class="bg-white rounded-2xl border border-paytrel-fog shadow-sm overflow-hidden">
        @if($transactions->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-paytrel-mist/40 text-paytrel-steel text-xs uppercase font-semibold border-b border-paytrel-cloud">
                        <th class="py-3 px-4">Transaction / Product</th>
                        <th class="py-3 px-4">Reference</th>
                        <th class="py-3 px-4">Recipient</th>
                        <th class="py-3 px-4">Amount</th>
                        <th class="py-3 px-4">Failed Date</th>
                        <th class="py-3 px-4 text-right">Available Resolution</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paytrel-cloud text-sm">
                    @foreach($transactions as $tx)
                    <tr class="hover:bg-paytrel-mist/20 transition">
                        <td class="py-3 px-4">
                            <div class="font-semibold text-paytrel-navy">{{ $tx->title }}</div>
                            <div class="text-xs text-paytrel-steel">{{ $tx->category }}</div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-mono text-xs font-semibold text-paytrel-steel">{{ $tx->reference }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="text-paytrel-navy font-medium">{{ $tx->recipient_name ?: 'System Service' }}</div>
                            @if($tx->recipient_account)
                                <div class="text-xs text-paytrel-steel">{{ $tx->recipient_account }}</div>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-bold font-sora text-paytrel-navy">₦{{ number_format($tx->amount, 2) }}</span>
                        </td>
                        <td class="py-3 px-4 text-xs text-paytrel-steel">
                            {{ $tx->created_at->format('M d, Y · h:i A') }}
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('app.banking.transfer') }}" class="px-3 py-1.5 rounded-lg bg-paytrel-navy text-white text-xs font-bold hover:bg-paytrel-navy700 transition flex items-center gap-1.5">
                                    <i data-lucide="refresh-ccw" class="w-3.5 h-3.5"></i>
                                    <span>Retry</span>
                                </a>
                                <a href="{{ route('app.support.ticket') }}" class="px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-paytrel-error text-xs font-bold hover:bg-red-100 transition flex items-center gap-1">
                                    <span>Dispute</span>
                                </a>
                                <a href="{{ route('app.transactions.show', $tx->reference) }}" class="px-3 py-1.5 rounded-lg bg-white border border-paytrel-fog text-xs font-semibold text-paytrel-navy hover:bg-paytrel-mist transition">
                                    Details
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-paytrel-cloud">
            {{ $transactions->links() }}
        </div>
        @else
        <div class="p-12 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-paytrel-mist flex items-center justify-center text-paytrel-steel mb-3">
                <i data-lucide="check-circle-2" class="w-7 h-7 text-paytrel-evergreen"></i>
            </div>
            <h3 class="text-base font-bold font-sora text-paytrel-navy">No Failed Transactions</h3>
            <p class="text-sm text-paytrel-steel mt-1 max-w-sm mx-auto">Your account has zero unresolved failed transactions.</p>
            <div class="mt-4">
                <a href="{{ route('app.transactions.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-paytrel-navy text-white text-xs font-semibold hover:bg-paytrel-navy700 transition">
                    View All Transactions
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
