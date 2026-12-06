@extends('layouts.webapp')

@section('title', 'Pending Transactions - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.transactions.index') }}" class="hover:text-ledgerpay-navy">Transactions</a>
                <span>/</span>
                <span class="text-amber-600 font-bold">Pending Confirmation</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Pending Transactions</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Transactions awaiting switch provider callback or interbank clearing settlement.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.transactions.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-sm font-semibold hover:bg-ledgerpay-mist transition shadow-sm">
                <i data-lucide="list" class="w-4 h-4 text-ledgerpay-steel"></i>
                <span>All Transactions</span>
            </a>
        </div>
    </div>

    <!-- Quick Navigation Sub-Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-ledgerpay-cloud scrollbar-none text-sm">
        <a href="{{ route('app.transactions.index') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            All Transactions
        </a>
        <a href="{{ route('app.transactions.pending') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-ledgerpay-navy text-white shadow-sm">
            Pending <span class="ml-1 px-1.5 py-0.2 text-xs rounded-full bg-amber-500 text-white font-bold">{{ $transactions->total() }}</span>
        </a>
        <a href="{{ route('app.transactions.failed') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Failed Purchases
        </a>
        <a href="{{ route('app.transactions.refunds') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Refunds & Reversals
        </a>
        <a href="{{ route('app.transactions.download') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Download Statements
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-ledgerpay-mint/30 border border-ledgerpay-evergreen/30 text-ledgerpay-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-ledgerpay-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('info'))
        <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-sm font-medium flex items-center gap-3">
            <i data-lucide="info" class="w-5 h-5 text-blue-600 shrink-0"></i>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    <!-- Alert Box -->
    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-start gap-3">
        <i data-lucide="clock" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5"></i>
        <div class="text-xs text-amber-900 leading-relaxed">
            <span class="font-bold">Automated Recheck:</span> Most pending transactions settle within 5 to 15 minutes once the upstream switch acknowledges value delivery. If value is unconfirmed after 24 hours, funds automatically reverse back to your wallet. You can click <strong>Recheck Status</strong> below to ping the clearing switch manually.
        </div>
    </div>

    <!-- Table of Pending Transactions -->
    <div class="bg-white rounded-2xl border border-ledgerpay-fog shadow-sm overflow-hidden">
        @if($transactions->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-ledgerpay-mist/40 text-ledgerpay-steel text-xs uppercase font-semibold border-b border-ledgerpay-cloud">
                        <th class="py-3 px-4">Transaction / Product</th>
                        <th class="py-3 px-4">Reference</th>
                        <th class="py-3 px-4">Recipient</th>
                        <th class="py-3 px-4">Amount</th>
                        <th class="py-3 px-4">Initiated</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ledgerpay-cloud text-sm">
                    @foreach($transactions as $tx)
                    <tr class="hover:bg-ledgerpay-mist/20 transition">
                        <td class="py-3 px-4">
                            <div class="font-semibold text-ledgerpay-navy">{{ $tx->title }}</div>
                            <div class="text-xs text-ledgerpay-steel">{{ $tx->category }}</div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-mono text-xs font-semibold text-ledgerpay-steel">{{ $tx->reference }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="text-ledgerpay-navy font-medium">{{ $tx->recipient_name ?: 'LedgerPay System' }}</div>
                            @if($tx->recipient_account)
                                <div class="text-xs text-ledgerpay-steel">{{ $tx->recipient_account }}</div>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-bold font-sora text-ledgerpay-navy">₦{{ number_format($tx->amount, 2) }}</span>
                        </td>
                        <td class="py-3 px-4 text-xs text-ledgerpay-steel">
                            {{ $tx->created_at->diffForHumans() }}
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <form method="POST" action="{{ route('app.transactions.pending.recheck', $tx->reference) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-600 text-white text-xs font-bold hover:bg-amber-700 transition flex items-center gap-1.5 shadow-xs">
                                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                                        <span>Recheck</span>
                                    </button>
                                </form>
                                <a href="{{ route('app.transactions.show', $tx->reference) }}" class="px-3 py-1.5 rounded-lg bg-white border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mist transition">
                                    Details
                                </a>
                            </div>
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
                <i data-lucide="check-circle" class="w-7 h-7 text-ledgerpay-evergreen"></i>
            </div>
            <h3 class="text-base font-bold font-sora text-ledgerpay-navy">No Pending Transactions</h3>
            <p class="text-sm text-ledgerpay-steel mt-1 max-w-sm mx-auto">All your transactions have been settled by upstream clearing switches.</p>
            <div class="mt-4">
                <a href="{{ route('app.transactions.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-semibold hover:bg-ledgerpay-navy700 transition">
                    View All Transactions
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
