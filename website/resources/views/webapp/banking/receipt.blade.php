@extends('layouts.webapp')

@section('title', 'Transaction Receipt — ' . $transaction->reference)

@section('content')
    <div class="max-w-md mx-auto space-y-6">
        <div>
            <a href="{{ route('app.activity') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ledgerpay-steel hover:text-ledgerpay-navy mb-2">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Back to Activity</span>
            </a>
            <h1 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Transaction Receipt
            </h1>
        </div>

        <!-- Printable / Downloadable Receipt Card (Matching Brand DC Modal Receipt) -->
        <div id="receiptCard" class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 sm:p-7 shadow-lg space-y-6 relative overflow-hidden">
            <!-- Brand Monogram Header -->
            <div class="flex items-center justify-between pb-4 border-b border-ledgerpay-cloud">
                <div class="flex items-center gap-2.5">
                    <svg viewBox="22 13 56 74" class="h-6 w-auto">
                        <path d="M22 13H52A26 26 0 0 1 76.39 30H22Z" fill="#101D32"></path>
                        <path d="M22 36H77.83A26 26 0 0 1 73.91 53H22Z" fill="#101D32"></path>
                        <path d="M22 59H68.61A26 26 0 0 1 52 65H44V87H22Z" fill="#0E7A5A"></path>
                    </svg>
                    <span class="font-bold text-xl tracking-tight text-ledgerpay-navy font-sora">ledgerpay</span>
                </div>
                <span class="text-[11px] font-mono text-ledgerpay-steel font-semibold">Official Receipt</span>
            </div>

            <!-- Status & Amount Display -->
            <div class="text-center py-2 space-y-2">
                <div>
                    <span class="inline-flex items-center gap-1 text-xs font-bold px-3 py-1 rounded-full {{ $transaction->status === 'successful' ? 'bg-ledgerpay-successBg text-ledgerpay-evergreen' : ($transaction->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                        @if($transaction->status === 'successful')
                            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                        @else
                            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        @endif
                        <span>Transaction {{ ucfirst($transaction->status) }}</span>
                    </span>
                </div>

                <div class="text-3xl sm:text-4xl font-bold font-sora text-ledgerpay-navy font-mono">
                    {{ $transaction->formatted_amount }}
                </div>
                <div class="text-sm font-semibold text-ledgerpay-slate">
                    {{ $transaction->title }}
                </div>
            </div>

            <!-- Receipt Breakdown Table (Matching Brand DC Rows) -->
            <div class="bg-ledgerpay-mist rounded-2xl p-4 sm:p-5 space-y-2.5 text-xs">
                @if($transaction->recipient_name)
                    <div class="flex justify-between text-ledgerpay-slate">
                        <span>Recipient:</span>
                        <strong class="text-ledgerpay-navy font-bold">{{ $transaction->recipient_name }}</strong>
                    </div>
                @endif

                @if($transaction->recipient_bank)
                    <div class="flex justify-between text-ledgerpay-slate">
                        <span>Bank Name:</span>
                        <span class="font-medium text-ledgerpay-navy">{{ $transaction->recipient_bank }}</span>
                    </div>
                @endif

                @if($transaction->recipient_account)
                    <div class="flex justify-between text-ledgerpay-slate">
                        <span>Account Number:</span>
                        <span class="font-mono text-ledgerpay-navy">{{ $transaction->recipient_account }}</span>
                    </div>
                @endif

                <div class="flex justify-between text-ledgerpay-slate">
                    <span>Category:</span>
                    <span class="text-ledgerpay-navy font-medium">{{ $transaction->category }}</span>
                </div>

                <div class="flex justify-between text-ledgerpay-slate">
                    <span>Timestamp:</span>
                    <span class="text-ledgerpay-navy">{{ $transaction->created_at->format('d M Y, h:i:s A') }}</span>
                </div>

                <div class="flex justify-between text-ledgerpay-slate">
                    <span>Transaction Reference:</span>
                    <span class="font-mono text-ledgerpay-navy font-bold">{{ $transaction->reference }}</span>
                </div>

                <div class="flex justify-between text-ledgerpay-slate">
                    <span>Transfer Surcharge:</span>
                    <span class="font-mono text-ledgerpay-navy">₦{{ number_format($transaction->fee, 2) }}</span>
                </div>

                @if($transaction->narration)
                    <div class="flex justify-between text-ledgerpay-slate pt-1 border-t border-ledgerpay-cloud">
                        <span>Remark:</span>
                        <span class="text-ledgerpay-slate italic">{{ $transaction->narration }}</span>
                    </div>
                @endif

                <div class="flex justify-between pt-2 border-t border-ledgerpay-cloud text-sm font-bold text-ledgerpay-navy">
                    <span>Total Debited:</span>
                    <span class="font-mono">{{ $transaction->formatted_total }}</span>
                </div>
            </div>

            <!-- Receipt Actions (Share, Download, Report) -->
            <div class="grid grid-cols-2 gap-3 pt-2">
                <button onclick="window.print()"
                        class="py-3 bg-ledgerpay-navy text-white rounded-full font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center justify-center gap-1.5 shadow-sm">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Print Receipt</span>
                </button>

                <button onclick="navigator.clipboard.writeText(window.location.href); alert('Receipt link copied to clipboard!');"
                        class="py-3 bg-ledgerpay-mist text-ledgerpay-navy rounded-full font-bold text-xs hover:bg-ledgerpay-cloud transition flex items-center justify-center gap-1.5">
                    <i data-lucide="share-2" class="w-4 h-4"></i>
                    <span>Share Receipt</span>
                </button>
            </div>

            <div class="text-center pt-2">
                <a href="{{ route('report-issue') }}?ref={{ $transaction->reference }}" class="text-xs font-semibold text-ledgerpay-error hover:underline">
                    Report an issue with this transaction &rarr;
                </a>
            </div>
        </div>
    </div>
@endsection
