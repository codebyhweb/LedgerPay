@extends('layouts.webapp')

@section('title', 'Transaction ' . $transaction->reference . ' - Paytrel')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <a href="{{ route('app.transactions.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-paytrel-steel hover:text-paytrel-navy transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to All Transactions</span>
        </a>

        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-paytrel-fog text-xs font-semibold text-paytrel-navy hover:bg-paytrel-mist transition shadow-sm">
                <i data-lucide="printer" class="w-3.5 h-3.5 text-paytrel-steel"></i>
                <span>Print Receipt</span>
            </button>
            <a href="{{ route('app.support.ticket') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-paytrel-fog text-xs font-semibold text-paytrel-error hover:bg-red-50 transition shadow-sm">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                <span>Dispute / Report</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-paytrel-mint/30 border border-paytrel-evergreen/30 text-paytrel-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-paytrel-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Main Receipt Card (Page 86: Transaction Details) -->
    <div class="bg-white rounded-3xl border border-paytrel-fog shadow-sm overflow-hidden">
        <!-- Top Status Banner -->
        <div class="p-8 text-center border-b border-paytrel-cloud bg-gradient-to-b from-paytrel-mist/50 to-white">
            <div class="w-16 h-16 mx-auto rounded-2xl flex items-center justify-center mb-4 {{ $transaction->status === 'successful' ? 'bg-paytrel-mint text-paytrel-evergreen' : ($transaction->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-paytrel-error') }}">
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

            <h1 class="text-3xl font-extrabold font-sora text-paytrel-navy mt-1">
                {{ $transaction->type === 'debit' ? '-' : '+' }}₦{{ number_format($transaction->amount, 2) }}
            </h1>
            <p class="text-sm text-paytrel-steel font-medium mt-1">{{ $transaction->title }}</p>
            <div class="text-xs text-paytrel-steel mt-0.5">{{ $transaction->created_at->format('M d, Y · h:i A') }}</div>
        </div>

        <!-- Breakdown Details -->
        <div class="p-6 md:p-8 space-y-6">
            <h2 class="text-xs font-bold uppercase tracking-wider text-paytrel-steel">Payment Breakdown</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud/80 flex justify-between items-center">
                    <span class="text-paytrel-steel">Transaction Reference</span>
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-semibold text-paytrel-navy text-xs">{{ $transaction->reference }}</span>
                        <button onclick="navigator.clipboard.writeText('{{ $transaction->reference }}'); alert('Reference copied!');" class="text-paytrel-steel hover:text-paytrel-navy" title="Copy">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud/80 flex justify-between items-center">
                    <span class="text-paytrel-steel">Category / Product</span>
                    <span class="font-semibold text-paytrel-navy">{{ $transaction->category }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud/80 flex justify-between items-center">
                    <span class="text-paytrel-steel">Payment Method / Channel</span>
                    <span class="font-semibold text-paytrel-navy">{{ strtoupper($transaction->type) }} · Paytrel Core Switch</span>
                </div>

                <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud/80 flex justify-between items-center">
                    <span class="text-paytrel-steel">Fee</span>
                    <span class="font-semibold text-paytrel-navy">₦{{ number_format($transaction->fee, 2) }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud/80 flex justify-between items-center">
                    <span class="text-paytrel-steel">Total Settled</span>
                    <span class="font-bold font-sora text-paytrel-navy">₦{{ number_format($transaction->amount + $transaction->fee, 2) }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud/80 flex justify-between items-center">
                    <span class="text-paytrel-steel">Recipient Name</span>
                    <span class="font-semibold text-paytrel-navy">{{ $transaction->recipient_name ?: 'Self / Paytrel System' }}</span>
                </div>

                @if($transaction->recipient_account)
                <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud/80 flex justify-between items-center">
                    <span class="text-paytrel-steel">Recipient Account</span>
                    <span class="font-mono font-semibold text-paytrel-navy">{{ $transaction->recipient_account }} ({{ $transaction->recipient_bank ?: 'Bank' }})</span>
                </div>
                @endif

                @if($transaction->narration)
                <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud/80 flex justify-between items-center md:col-span-2">
                    <span class="text-paytrel-steel">Narration / Note</span>
                    <span class="font-semibold text-paytrel-navy">{{ $transaction->narration }}</span>
                </div>
                @endif
            </div>

            <!-- Audit Trail / Lifecycle Steps -->
            <div class="pt-4 border-t border-paytrel-cloud">
                <h3 class="text-xs font-bold uppercase tracking-wider text-paytrel-steel mb-4">Lifecycle & Settlement Audit</h3>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-paytrel-mint text-paytrel-evergreen flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div class="flex-1">
                            <div class="text-xs font-bold text-paytrel-navy">Initiated on Paytrel Engine</div>
                            <div class="text-xs text-paytrel-steel">{{ $transaction->created_at->format('d M Y, H:i:s') }} · Authenticated with Secure PIN</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full {{ $transaction->status !== 'failed' ? 'bg-paytrel-mint text-paytrel-evergreen' : 'bg-red-100 text-paytrel-error' }} flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                            @if($transaction->status !== 'failed')
                                <i data-lucide="check" class="w-4 h-4"></i>
                            @else
                                <i data-lucide="x" class="w-4 h-4"></i>
                            @endif
                        </div>
                        <div class="flex-1">
                            <div class="text-xs font-bold text-paytrel-navy">Provider / Interbank Processing</div>
                            <div class="text-xs text-paytrel-steel">Switch Session Ref: PTR-SW-{{ substr(md5($transaction->reference), 0, 10) }}</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full {{ $transaction->status === 'successful' ? 'bg-paytrel-mint text-paytrel-evergreen' : ($transaction->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-paytrel-error') }} flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                            @if($transaction->status === 'successful')
                                <i data-lucide="check-check" class="w-4 h-4"></i>
                            @elseif($transaction->status === 'pending')
                                <i data-lucide="clock" class="w-4 h-4"></i>
                            @else
                                <i data-lucide="x" class="w-4 h-4"></i>
                            @endif
                        </div>
                        <div class="flex-1">
                            <div class="text-xs font-bold text-paytrel-navy">Final Value Settlement</div>
                            <div class="text-xs text-paytrel-steel">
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
                    <i data-lucide="x-circle" class="w-5 h-5 text-paytrel-error shrink-0"></i>
                    <div>
                        <div class="text-xs font-bold text-red-900">Purchase Failed</div>
                        <div class="text-xs text-red-700">The amount of ₦{{ number_format($transaction->amount, 2) }} was returned or held for auto-reversal.</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('app.banking.transfer') }}" class="px-3.5 py-2 rounded-xl bg-paytrel-navy text-white text-xs font-bold hover:bg-paytrel-navy700 transition">
                        Retry Transaction
                    </a>
                    <a href="{{ route('app.support.ticket') }}" class="px-3.5 py-2 rounded-xl bg-white border border-red-200 text-paytrel-error text-xs font-bold hover:bg-red-50 transition">
                        Open Ticket
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
