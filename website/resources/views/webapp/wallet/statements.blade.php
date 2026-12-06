@extends('layouts.webapp')

@section('title', 'Wallet Statements — LedgerPay')

@section('content')
    <div class="space-y-7 max-w-4xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">Financial Records</span>
                <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                    Wallet Statements
                </h1>
                <p class="text-xs text-ledgerpay-steel mt-0.5">
                    Generate and download verified PDF and CSV account statements.
                </p>
            </div>
        </div>

        <!-- Statement Generator Tool -->
        <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 sm:p-8 shadow-sm space-y-6">
            <h3 class="font-bold font-sora text-base text-ledgerpay-navy">Request an Account Statement</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" x-data="{ period: '30days' }">
                <label class="p-4 rounded-2xl border cursor-pointer transition flex items-center gap-3"
                       :class="period === 'this_month' ? 'border-ledgerpay-navy bg-ledgerpay-mist/50' : 'border-ledgerpay-cloud'">
                    <input type="radio" name="period_select" value="this_month" x-model="period" class="text-ledgerpay-navy">
                    <div>
                        <div class="font-bold text-xs text-ledgerpay-navy">This Month</div>
                        <div class="text-[11px] text-ledgerpay-steel">{{ now()->startOfMonth()->format('d M') }} – Today</div>
                    </div>
                </label>

                <label class="p-4 rounded-2xl border cursor-pointer transition flex items-center gap-3"
                       :class="period === 'last_month' ? 'border-ledgerpay-navy bg-ledgerpay-mist/50' : 'border-ledgerpay-cloud'">
                    <input type="radio" name="period_select" value="last_month" x-model="period" class="text-ledgerpay-navy">
                    <div>
                        <div class="font-bold text-xs text-ledgerpay-navy">Last Month</div>
                        <div class="text-[11px] text-ledgerpay-steel">{{ now()->subMonth()->format('F Y') }}</div>
                    </div>
                </label>

                <label class="p-4 rounded-2xl border cursor-pointer transition flex items-center gap-3"
                       :class="period === '30days' ? 'border-ledgerpay-navy bg-ledgerpay-mist/50' : 'border-ledgerpay-cloud'">
                    <input type="radio" name="period_select" value="30days" x-model="period" class="text-ledgerpay-navy">
                    <div>
                        <div class="font-bold text-xs text-ledgerpay-navy">Last 30 Days</div>
                        <div class="text-[11px] text-ledgerpay-steel">Rolling 30-day window</div>
                    </div>
                </label>

                <div class="col-span-full pt-4 flex flex-wrap gap-3">
                    <a :href="'{{ route('app.wallet.statements.download') }}?period=' + period"
                       class="px-6 py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-2 shadow-sm">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Download CSV Spreadsheet</span>
                    </a>

                    <button onclick="window.print()"
                            class="px-6 py-3.5 bg-white border border-ledgerpay-cloud text-ledgerpay-navy rounded-full font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-2 shadow-sm">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Print Official Statement</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Statement Activity Table Preview -->
        <div class="bg-white rounded-3xl border border-ledgerpay-cloud shadow-sm overflow-hidden">
            <div class="p-6 border-b border-ledgerpay-cloud flex items-center justify-between">
                <div>
                    <h3 class="font-bold font-sora text-sm text-ledgerpay-navy">Recent Inflow & Outflow Entries</h3>
                    <p class="text-xs text-ledgerpay-steel mt-0.5">Summary of entries included on statements.</p>
                </div>
            </div>

            <div class="divide-y divide-ledgerpay-cloud">
                @forelse($transactions as $tx)
                    <div class="p-4 sm:px-6 flex items-center justify-between gap-4 text-xs">
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-ledgerpay-steel text-[11px]">{{ $tx->created_at->format('Y-m-d') }}</span>
                            <div>
                                <div class="font-bold text-ledgerpay-navy">{{ $tx->title }}</div>
                                <div class="text-ledgerpay-steel font-mono text-[11px]">{{ $tx->reference }}</div>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="font-bold font-mono {{ $tx->is_credit ? 'text-ledgerpay-evergreen' : 'text-ledgerpay-navy' }}">
                                {{ $tx->is_credit ? '+' : '-' }}{{ $tx->formatted_amount }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-ledgerpay-steel">
                        No transactions recorded in this period.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
