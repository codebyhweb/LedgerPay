@extends('layouts.webapp')

@section('title', 'Transaction ' . $transaction->reference . ' - LedgerPay')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <a href="{{ route('app.transactions.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-ledgerpay-steel hover:text-ledgerpay-navy transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to All Transactions</span>
        </a>

        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mist transition shadow-sm">
                <i data-lucide="printer" class="w-3.5 h-3.5 text-ledgerpay-steel"></i>
                <span>Print Receipt</span>
            </button>
            <a href="{{ route('app.support.ticket') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-error hover:bg-red-50 transition shadow-sm">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                <span>Dispute / Report</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-ledgerpay-mint/30 border border-ledgerpay-evergreen/30 text-ledgerpay-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-ledgerpay-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Main Receipt Card (Page 86: Transaction Details) -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm overflow-hidden">
        <!-- Top Status Banner -->
        <div class="p-8 text-center border-b border-ledgerpay-cloud bg-gradient-to-b from-ledgerpay-mist/50 to-white">
            <div class="w-16 h-16 mx-auto rounded-2xl flex items-center justify-center mb-4 {{ $transaction->status === 'successful' ? 'bg-ledgerpay-mint text-ledgerpay-evergreen' : ($transaction->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-ledgerpay-error') }}">
                @if($transaction->status === 'successful')
                    <i data-lucide="check" class="w-8 h-8 stroke-[2.5]"></i>
                @elseif($transaction->status === 'pending')
                    <i data-lucide="clock" class="w-8 h-8"></i>
                @else
                    <i data-lucide="alert-triangle" class="w-8 h-8"></i>
                @endif
            </div>

            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-2 {{ $transaction->status === 'successful' ? 'bg-emerald-100 text-emerald-800' : ($transaction->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                <span class="w-2 h-2 rounded-full {{ $transaction->status === 'successful' ? 'bg-emerald-500' : ($transaction->status === 'pending' ? 'bg-amber-500' : 'bg-red-500') }}"></span>
                <span>{{ ucfirst($transaction->status) }}</span>
            </div>

            <h1 class="text-3xl font-extrabold font-sora text-ledgerpay-navy mt-1">
                {{ $transaction->type === 'debit' ? '-' : '+' }}₦{{ number_format($transaction->amount, 2) }}
            </h1>
            <p class="text-sm text-ledgerpay-steel font-medium mt-1">{{ $transaction->title }}</p>
            <div class="text-xs text-ledgerpay-steel mt-0.5">{{ $transaction->created_at->format('M d, Y · h:i A') }}</div>
        </div>

        <!-- Breakdown Details -->
        <div class="p-6 md:p-8 space-y-6">
            <h2 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Payment Breakdown</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80 flex justify-between items-center">
                    <span class="text-ledgerpay-steel">Transaction Reference</span>
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-semibold text-ledgerpay-navy text-xs">{{ $transaction->reference }}</span>
                        <button onclick="navigator.clipboard.writeText('{{ $transaction->reference }}'); alert('Reference copied!');" class="text-ledgerpay-steel hover:text-ledgerpay-navy" title="Copy">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80 flex justify-between items-center">
                    <span class="text-ledgerpay-steel">Category / Product</span>
                    <span class="font-semibold text-ledgerpay-navy">{{ $transaction->category }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80 flex justify-between items-center">
                    <span class="text-ledgerpay-steel">Payment Method / Channel</span>
                    <span class="font-semibold text-ledgerpay-navy">{{ strtoupper($transaction->type) }} · LedgerPay Core Switch</span>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80 flex justify-between items-center">
                    <span class="text-ledgerpay-steel">Fee</span>
                    <span class="font-semibold text-ledgerpay-navy">₦{{ number_format($transaction->fee, 2) }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80 flex justify-between items-center">
                    <span class="text-ledgerpay-steel">Total Settled</span>
                    <span class="font-bold font-sora text-ledgerpay-navy">₦{{ number_format($transaction->amount + $transaction->fee, 2) }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80 flex justify-between items-center">
                    <span class="text-ledgerpay-steel">Recipient Name</span>
                    <span class="font-semibold text-ledgerpay-navy">{{ $transaction->recipient_name ?: 'Self / LedgerPay System' }}</span>
                </div>

                @if($transaction->recipient_account)
                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80 flex justify-between items-center">
                    <span class="text-ledgerpay-steel">Recipient Account</span>
                    <span class="font-mono font-semibold text-ledgerpay-navy">{{ $transaction->recipient_account }} ({{ $transaction->recipient_bank ?: 'Bank' }})</span>
                </div>
                @endif

                @if($transaction->narration)
                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80 flex justify-between items-center md:col-span-2">
                    <span class="text-ledgerpay-steel">Narration / Note</span>
                    <span class="font-semibold text-ledgerpay-navy">{{ $transaction->narration }}</span>
                </div>
                @endif
            </div>

            <!-- Audit Trail / Lifecycle Steps -->
            <div class="pt-4 border-t border-ledgerpay-cloud">
                <h3 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-4">Lifecycle & Settlement Audit</h3>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-ledgerpay-mint text-ledgerpay-evergreen flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div class="flex-1">
                            <div class="text-xs font-bold text-ledgerpay-navy">Initiated on LedgerPay Engine</div>
                            <div class="text-xs text-ledgerpay-steel">{{ $transaction->created_at->format('d M Y, H:i:s') }} · Authenticated with Secure PIN</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full {{ $transaction->status !== 'failed' ? 'bg-ledgerpay-mint text-ledgerpay-evergreen' : 'bg-red-100 text-ledgerpay-error' }} flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                            @if($transaction->status !== 'failed')
                                <i data-lucide="check" class="w-4 h-4"></i>
                            @else
                                <i data-lucide="x" class="w-4 h-4"></i>
                            @endif
                        </div>
                        <div class="flex-1">
                            <div class="text-xs font-bold text-ledgerpay-navy">Provider / Interbank Processing</div>
                            <div class="text-xs text-ledgerpay-steel">Switch Session Ref: PTR-SW-{{ substr(md5($transaction->reference), 0, 10) }}</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full {{ $transaction->status === 'successful' ? 'bg-ledgerpay-mint text-ledgerpay-evergreen' : ($transaction->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-ledgerpay-error') }} flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                            @if($transaction->status === 'successful')
                                <i data-lucide="check-check" class="w-4 h-4"></i>
                            @elseif($transaction->status === 'pending')
                                <i data-lucide="clock" class="w-4 h-4"></i>
                            @else
                                <i data-lucide="x" class="w-4 h-4"></i>
                            @endif
                        </div>
                        <div class="flex-1">
                            <div class="text-xs font-bold text-ledgerpay-navy">Final Value Settlement</div>
                            <div class="text-xs text-ledgerpay-steel">
                                @if($transaction->status === 'successful')
                                    Value delivered to destination balance. Status confirmed.
                                @elseif($transaction->status === 'pending')
                                    Waiting for upstream provider callback. You can re-check status below.
                                @else
                                    Transaction failed at interbank clearing gateway.
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending or Failed Resolution Actions -->
            @if($transaction->status === 'pending')
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-amber-600 shrink-0"></i>
                    <div>
                        <div class="text-xs font-bold text-amber-900">Pending Provider Confirmation</div>
                        <div class="text-xs text-amber-700">If beneficiary has not received value, you can request an instant switch re-query.</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('app.transactions.pending.recheck', $transaction->reference) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-amber-600 text-white text-xs font-bold hover:bg-amber-700 transition shrink-0">
                        Recheck Status Now
                    </button>
                </form>
            </div>
            @endif

            @if($transaction->status === 'failed')
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <i data-lucide="x-circle" class="w-5 h-5 text-ledgerpay-error shrink-0"></i>
                    <div>
                        <div class="text-xs font-bold text-red-900">Purchase Failed</div>
                        <div class="text-xs text-red-700">The amount of ₦{{ number_format($transaction->amount, 2) }} was returned or held for auto-reversal.</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('app.banking.transfer') }}" class="px-3.5 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition">
                        Retry Transaction
                    </a>
                    <a href="{{ route('app.support.ticket') }}" class="px-3.5 py-2 rounded-xl bg-white border border-red-200 text-ledgerpay-error text-xs font-bold hover:bg-red-50 transition">
                        Open Ticket
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
