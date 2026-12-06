@extends('layouts.webapp')

@section('title', 'Boost Campaign History — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.social.dashboard') }}" class="hover:text-ledgerpay-navy">Social Boost</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">History</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Campaign Order History
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Past promotional campaigns, fulfillment metrics, and order records.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.social.create-order') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Launch New Campaign</span>
            </a>
        </div>
    </div>

    <!-- Status Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
        @php
            $statuses = ['All' => null, 'Pending' => 'pending', 'Processing' => 'processing', 'Completed' => 'completed', 'Partial' => 'partial', 'Failed' => 'failed'];
        @endphp
        @foreach($statuses as $label => $val)
            <a href="{{ $val ? route('app.social.order-history', ['status' => $val]) : route('app.social.order-history') }}"
               class="px-4 py-2 rounded-full font-bold text-xs transition {{ ($selectedStatus === $val) || (!$selectedStatus && !$val) ? 'bg-ledgerpay-navy text-white' : 'bg-white border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm overflow-hidden">
        @if($orders->isEmpty())
            <div class="py-14 text-center space-y-3">
                <div class="w-12 h-12 rounded-full bg-ledgerpay-mist flex items-center justify-center mx-auto text-ledgerpay-steel">
                    <i data-lucide="inbox" class="w-6 h-6"></i>
                </div>
                <p class="text-xs text-ledgerpay-steel">No boost campaigns found in this view.</p>
                <a href="{{ route('app.social.create-order') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-ledgerpay-navy text-white font-bold text-xs">
                    Start Your First Campaign
                </a>
            </div>
        @else
            <div class="divide-y divide-ledgerpay-fog">
                @foreach($orders as $o)
                    @php
                        $badgeStyles = [
                            'pending' => 'bg-amber-100 text-amber-800',
                            'processing' => 'bg-blue-100 text-blue-800',
                            'completed' => 'bg-emerald-100 text-ledgerpay-evergreen',
                            'partial' => 'bg-purple-100 text-purple-800',
                            'failed' => 'bg-red-100 text-red-800',
                        ];
                    @endphp
                    <div class="p-5 sm:p-6 hover:bg-ledgerpay-mist/40 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-ledgerpay-navy">{{ $o->platform }}</span>
                                <span class="text-xs text-ledgerpay-steel">&bull; {{ $o->package_name }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $badgeStyles[$o->status] ?? 'bg-ledgerpay-mist text-ledgerpay-navy' }}">
                                    {{ $o->status }}
                                </span>
                            </div>
                            <div class="text-[11px] text-ledgerpay-steel font-mono truncate max-w-md">
                                Target: {{ $o->target_url }}
                            </div>
                            <div class="flex items-center gap-3 text-[11px] text-ledgerpay-steel">
                                <span>Ref: <strong class="font-mono text-ledgerpay-navy">{{ $o->order_ref }}</strong></span>
                                <span>&bull;</span>
                                <span>Qty: <strong class="font-mono text-ledgerpay-navy">{{ number_format($o->quantity) }}</strong></span>
                                <span>&bull;</span>
                                <span>Progress: <strong class="font-mono text-ledgerpay-navy">{{ $o->progress_pct }}%</strong></span>
                                <span>&bull;</span>
                                <span>{{ $o->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4 pt-3 sm:pt-0 border-t sm:border-0 border-ledgerpay-fog">
                            <div class="text-left sm:text-right">
                                <span class="text-[10px] uppercase font-semibold text-ledgerpay-steel block">Amount</span>
                                <span class="font-mono font-bold text-base text-ledgerpay-navy">₦{{ number_format($o->amount, 2) }}</span>
                            </div>
                            <a href="{{ route('app.social.tracking', $o->order_ref) }}"
                               class="px-4 py-2 rounded-full bg-ledgerpay-mist hover:bg-ledgerpay-navy hover:text-white text-ledgerpay-navy font-bold text-xs transition flex items-center gap-1.5">
                                <span>Track</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="p-4 border-t border-ledgerpay-fog">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
