@extends('layouts.webapp')

@section('title', "Receipt — {$order->order_ref} — LedgerPay")

@section('content')
<div class="max-w-xl mx-auto space-y-6" x-data="{
    copied: false,
    copyCode(text) {
        navigator.clipboard.writeText(text);
        this.copied = true;
        setTimeout(() => this.copied = false, 2500);
    }
}">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <a href="{{ route('app.products.history') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-ledgerpay-steel hover:text-ledgerpay-navy">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Order History</span>
        </a>

        <button type="button" onclick="window.print()" class="px-3.5 py-1.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy text-xs font-bold hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="printer" class="w-3.5 h-3.5 text-ledgerpay-steel"></i>
            <span>Print Receipt</span>
        </button>
    </div>

    <!-- Official Digital Voucher Receipt Card -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-6">
        <!-- Success Stamp Header -->
        <div class="text-center space-y-2">
            <div class="w-14 h-14 rounded-full bg-emerald-100 text-ledgerpay-evergreen flex items-center justify-center mx-auto">
                <i data-lucide="check" class="w-7 h-7"></i>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Product Order Completed
            </h1>
            <p class="text-xs text-ledgerpay-steel">
                Order Ref: <strong class="font-mono text-ledgerpay-navy">{{ $order->order_ref }}</strong> • {{ $order->created_at->format('M d, Y H:i:s') }}
            </p>
        </div>

        <!-- REVEALED CODE / PIN HERO CARD -->
        <div class="p-5 rounded-2xl bg-ledgerpay-navy text-white text-center space-y-3 relative overflow-hidden">
            <div class="absolute -right-8 -top-8 w-32 h-32 rounded-full bg-ledgerpay-mint/10 blur-xl pointer-events-none"></div>

            <span class="text-[10px] uppercase font-bold tracking-widest text-ledgerpay-mint font-mono block">
                {{ $order->pin_code ? 'OFFICIAL EXAMINATION e-PIN' : 'DIGITAL VOUCHER CLAIM CODE' }}
            </span>

            @php
                $activeCode = $order->pin_code ?? $order->voucher_code;
            @endphp

            <div class="p-3.5 rounded-xl bg-white/10 border border-white/20">
                <p class="font-mono text-xl sm:text-2xl font-extrabold tracking-widest text-ledgerpay-mint select-all">
                    {{ $activeCode }}
                </p>
            </div>

            @if($order->serial_number)
                <div class="text-xs text-ledgerpay-fog">
                    Serial Number: <strong class="font-mono text-white">{{ $order->serial_number }}</strong>
                </div>
            @endif

            <button type="button" @click="copyCode('{{ $activeCode }}')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-ledgerpay-mint text-ledgerpay-navy text-xs font-bold hover:bg-emerald-200 transition shadow">
                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                <span x-text="copied ? 'Copied to Clipboard!' : 'Copy Code'"></span>
            </button>
        </div>

        <!-- Redemption Instructions -->
        @if(!empty($order->meta_json['instructions']))
            <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog space-y-1 text-xs">
                <strong class="text-ledgerpay-navy font-sora block">How to Redeem:</strong>
                <p class="text-ledgerpay-steel leading-relaxed">
                    {{ $order->meta_json['instructions'] }}
                </p>
            </div>
        @endif

        <!-- Order Breakdown -->
        <div class="space-y-2.5 text-xs border-t border-b border-ledgerpay-fog/60 py-4">
            <div class="flex items-center justify-between">
                <span class="text-ledgerpay-steel">Product</span>
                <span class="font-bold text-ledgerpay-navy font-sora">{{ $order->product_title }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-ledgerpay-steel">Category</span>
                <span class="font-semibold text-ledgerpay-navy uppercase">{{ $order->category }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-ledgerpay-steel">Quantity</span>
                <span class="font-semibold text-ledgerpay-navy">{{ $order->quantity }} unit{{ $order->quantity > 1 ? 's' : '' }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-ledgerpay-steel">Recipient Email</span>
                <span class="font-mono text-ledgerpay-navy">{{ $order->recipient_email }}</span>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-ledgerpay-fog/40">
                <span class="font-bold uppercase tracking-wider text-ledgerpay-steel font-sora">Total Paid</span>
                <span class="text-base font-bold font-sora text-ledgerpay-navy">₦{{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

        <div class="pt-2">
            <a href="{{ route('app.products.explore') }}" class="w-full py-3 rounded-full bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition flex items-center justify-center gap-2">
                <span>Browse More Products</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-ledgerpay-mint"></i>
            </a>
        </div>
    </div>
</div>
@endsection
