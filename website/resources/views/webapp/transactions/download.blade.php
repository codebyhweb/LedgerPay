@extends('layouts.webapp')

@section('title', 'Download Transactions & Statements - LedgerPay')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.transactions.index') }}" class="hover:text-ledgerpay-navy">Transactions</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Download Statements</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Download Statements & Reports</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Generate exportable audit-ready transaction records and stamped account statements.</p>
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
        <a href="{{ route('app.transactions.pending') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Pending
        </a>
        <a href="{{ route('app.transactions.failed') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Failed Purchases
        </a>
        <a href="{{ route('app.transactions.refunds') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Refunds & Reversals
        </a>
        <a href="{{ route('app.transactions.download') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-ledgerpay-navy text-white shadow-sm">
            Download Statements
        </a>
    </div>

    <!-- Main Export Card (Page 91: Download Transactions) -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy">
                <i data-lucide="file-spreadsheet" class="w-6 h-6 text-ledgerpay-evergreen"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold font-sora text-ledgerpay-navy">Export Transaction Data</h2>
                <p class="text-xs text-ledgerpay-steel">Filter parameters and download raw CSV or official PDF statement.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('app.transactions.export.csv') }}" class="space-y-6">
            <!-- Date Range -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-2">1. Select Date Range</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-ledgerpay-steel mb-1">From Date</label>
                        <input type="date" name="date_from" value="{{ date('Y-m-01', strtotime('-1 month')) }}" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-ledgerpay-steel mb-1">To Date</label>
                        <input type="date" name="date_to" value="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm">
                    </div>
                </div>
            </div>

            <!-- Product and Status Filters -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-2">2. Product / Service</label>
                    <select name="category" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-2">3. Transaction Status</label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm bg-white">
                        <option value="all">All Statuses (Successful, Pending, Failed)</option>
                        <option value="successful" selected>Successful Only</option>
                        <option value="pending">Pending Only</option>
                        <option value="failed">Failed Only</option>
                        <option value="reversed">Reversed / Refunded Only</option>
                    </select>
                </div>
            </div>

            <!-- Format Choice -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-2">4. Export Format</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="relative flex items-center p-4 rounded-2xl border-2 border-ledgerpay-navy bg-ledgerpay-mist/30 cursor-pointer">
                        <input type="radio" name="format" value="csv" checked class="text-ledgerpay-navy focus:ring-0">
                        <div class="ml-3">
                            <span class="block text-sm font-bold text-ledgerpay-navy">CSV Spreadsheet (.csv)</span>
                            <span class="block text-xs text-ledgerpay-steel">Includes full references, recipient accounts, fees and timestamps.</span>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 rounded-2xl border border-ledgerpay-fog hover:border-ledgerpay-steel/40 bg-white cursor-pointer">
                        <input type="radio" name="format" value="pdf" onclick="alert('PDF statement will be generated directly using your print-ready layout.');" class="text-ledgerpay-navy focus:ring-0">
                        <div class="ml-3">
                            <span class="block text-sm font-bold text-ledgerpay-navy">Official PDF Bank Statement</span>
                            <span class="block text-xs text-ledgerpay-steel">Stamped and signed for corporate, tax or official audit purposes.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Download Button -->
            <div class="pt-4 flex items-center justify-between border-t border-ledgerpay-cloud">
                <span class="text-xs text-ledgerpay-steel">Instant download. No fee required.</span>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-ledgerpay-navy text-white text-sm font-bold hover:bg-ledgerpay-navy700 transition shadow-sm">
                    <i data-lucide="download-cloud" class="w-4 h-4 text-ledgerpay-mint"></i>
                    <span>Export Statement</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Statement Verification Info -->
    <div class="p-6 rounded-3xl bg-ledgerpay-navy text-white flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-1">
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-ledgerpay-mint/20 text-ledgerpay-mint text-xs font-bold">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                <span>Official LedgerPay Stamp</span>
            </div>
            <h3 class="text-lg font-bold font-sora">Need a Stamped Embassy or Visa Statement?</h3>
            <p class="text-xs text-ledgerpay-fog max-w-lg">
                Every exported LedgerPay statement carries a cryptographic verification hash and QR code recognized by commercial banks, embassies and tax authorities across Nigeria.
            </p>
        </div>
        <a href="{{ route('app.support.ticket') }}" class="px-5 py-2.5 rounded-xl bg-white text-ledgerpay-navy text-xs font-bold hover:bg-ledgerpay-mist transition shrink-0">
            Request Embassy Stamped PDF
        </a>
    </div>
</div>
@endsection
