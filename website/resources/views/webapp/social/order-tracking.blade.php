@extends('layouts.webapp')

@section('title', 'Campaign Tracking — ' . $order->order_ref)

@section('content')
<div class="max-w-2xl mx-auto space-y-7">
    <!-- Breadcrumb -->
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.social.dashboard') }}" class="hover:text-ledgerpay-navy">Social Boost</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Live Tracker</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Campaign Delivery Tracker
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Real-time delivery progress and distribution milestones.
        </p>
    </div>

    @php
        $statusColors = [
            'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
            'processing' => 'bg-blue-100 text-blue-800 border-blue-200',
            'completed' => 'bg-emerald-100 text-ledgerpay-evergreen border-emerald-200',
            'partial' => 'bg-purple-100 text-purple-800 border-purple-200',
            'failed' => 'bg-red-100 text-red-800 border-red-200',
        ];
        $badgeClass = $statusColors[$order->status] ?? 'bg-ledgerpay-mist text-ledgerpay-navy border-ledgerpay-fog';
    @endphp

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6">
        <!-- Status Header Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-ledgerpay-fog pb-6">
            <div class="space-y-1">
                <span class="text-[10px] font-mono text-ledgerpay-steel uppercase">Reference: {{ $order->order_ref }}</span>
                <h2 class="font-sora font-bold text-xl text-ledgerpay-navy">{{ $order->platform }} &bull; {{ $order->package_name }}</h2>
                <a href="{{ $order->target_url }}" target="_blank" rel="noopener noreferrer" class="text-xs text-ledgerpay-evergreen hover:underline flex items-center gap-1">
                    <span class="truncate max-w-[280px]">{{ $order->target_url }}</span>
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                </a>
            </div>
            <span class="inline-block px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border {{ $badgeClass }}">
                {{ $order->status }}
            </span>
        </div>

        <!-- Progress Indicator -->
        <div class="p-6 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-ledgerpay-navy">Campaign Fulfillment</span>
                <span class="font-bold font-mono text-base text-ledgerpay-navy">{{ $order->progress_pct }}%</span>
            </div>
            <div class="w-full h-3 rounded-full bg-ledgerpay-fog overflow-hidden">
                <div class="h-full bg-ledgerpay-evergreen rounded-full transition-all duration-700" style="width: {{ $order->progress_pct }}%;"></div>
            </div>
            <div class="grid grid-cols-3 gap-2 pt-2 text-center text-xs">
                <div>
                    <span class="text-[10px] text-ledgerpay-steel block">Start Count</span>
                    <strong class="font-mono text-ledgerpay-navy">{{ number_format($order->start_count) }}</strong>
                </div>
                <div>
                    <span class="text-[10px] text-ledgerpay-steel block">Target Quantity</span>
                    <strong class="font-mono text-ledgerpay-navy">{{ number_format($order->quantity) }}</strong>
                </div>
                <div>
                    <span class="text-[10px] text-ledgerpay-steel block">Remaining</span>
                    <strong class="font-mono text-ledgerpay-navy">{{ number_format($order->remains) }}</strong>
                </div>
            </div>
        </div>

        <!-- Milestones Timeline -->
        <div class="space-y-4 pt-2">
            <h3 class="font-sora font-bold text-sm text-ledgerpay-navy">Distribution Milestones</h3>
            <div class="space-y-4 text-xs">
                <div class="flex items-start gap-3">
                    <div class="w-6 h-6 rounded-full bg-ledgerpay-evergreen text-white flex items-center justify-center shrink-0 mt-0.5">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    </div>
                    <div>
                        <div class="font-bold text-ledgerpay-navy">Campaign Initialized & Order Paid</div>
                        <div class="text-[11px] text-ledgerpay-steel">{{ $order->created_at->format('M d, Y • H:i') }} &bull; Budget ₦{{ number_format($order->amount, 2) }} deducted</div>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-6 h-6 rounded-full {{ in_array($order->status, ['processing', 'completed', 'partial']) ? 'bg-ledgerpay-evergreen text-white' : 'bg-ledgerpay-fog text-ledgerpay-steel' }} flex items-center justify-center shrink-0 mt-0.5">
                        <i data-lucide="activity" class="w-3.5 h-3.5"></i>
                    </div>
                    <div>
                        <div class="font-bold text-ledgerpay-navy">Distributed via High-Authority Feeds</div>
                        <div class="text-[11px] text-ledgerpay-steel">Target URL syndicated across compliant audience reach nodes</div>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-6 h-6 rounded-full {{ $order->status === 'completed' ? 'bg-ledgerpay-evergreen text-white' : 'bg-ledgerpay-fog text-ledgerpay-steel' }} flex items-center justify-center shrink-0 mt-0.5">
                        <i data-lucide="flag" class="w-3.5 h-3.5"></i>
                    </div>
                    <div>
                        <div class="font-bold text-ledgerpay-navy">Final Count Reconciliation & Audit</div>
                        <div class="text-[11px] text-ledgerpay-steel">Full volume delivered within compliance parameters</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Need Help or Report -->
        <div class="p-4 rounded-2xl bg-white border border-ledgerpay-fog flex items-center justify-between text-xs">
            <div class="space-y-0.5">
                <span class="font-bold text-ledgerpay-navy">Notice an issue with this campaign?</span>
                <p class="text-[11px] text-ledgerpay-steel">Our campaign operations desk responds within 4 hours.</p>
            </div>
            <a href="{{ route('app.social.support', ['order_ref' => $order->order_ref]) }}" class="px-3.5 py-1.5 rounded-full bg-ledgerpay-mist hover:bg-ledgerpay-navy hover:text-white text-ledgerpay-navy font-bold text-xs transition">
                Report Issue
            </a>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <a href="{{ route('app.social.dashboard') }}" class="flex-1 py-3 text-center rounded-full border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition">
                Back to Dashboard
            </a>
            <a href="{{ route('app.social.create-order') }}" class="flex-1 py-3 text-center rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition shadow-sm">
                New Campaign
            </a>
        </div>
    </div>
</div>
@endsection
