@extends('layouts.webapp')

@section('title', "{$product->title} — LedgerPay")

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{
    denomination: {{ $product->denominations[0]['value'] ?? $product->min_price }},
    quantity: 1,
    get total() {
        return this.denomination * this.quantity;
    }
}">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider">
            <a href="{{ route('app.products.explore') }}" class="hover:text-ledgerpay-navy">Products Hub</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">{{ ucfirst($product->category) }}</span>
        </div>
        <div class="flex items-center gap-3">
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                {{ $product->title }}
            </h1>
            @if($product->badge)
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-ledgerpay-mint/50 text-ledgerpay-evergreen font-mono">
                    {{ $product->badge }}
                </span>
            @endif
        </div>
        <p class="text-xs text-ledgerpay-steel">
            Official Issuer: <strong class="text-ledgerpay-navy">{{ $product->provider ?? 'Verified Digital Distributor' }}</strong> • Delivery: <strong class="text-ledgerpay-evergreen">Instant {{ $product->delivery_type === 'instant_pin' ? 'e-PIN' : 'Voucher Code' }}</strong>
        </p>
    </div>

    <!-- Product Configuration & Purchase Box -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-6">
        <form method="GET" action="{{ route('app.products.confirm', $product->slug) }}" class="space-y-6">
            <!-- Product Description -->
            <div class="text-xs text-ledgerpay-navy leading-relaxed bg-ledgerpay-mist/40 p-4 rounded-2xl border border-ledgerpay-fog/60">
                {{ $product->description }}
            </div>

            <!-- Denomination Selection -->
            <div class="space-y-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">
                    Select Package / Denomination
                </label>

                @if(!empty($product->denominations))
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($product->denominations as $d)
                            <label class="cursor-pointer border-2 rounded-2xl p-4 flex items-center justify-between transition"
                                   :class="denomination === {{ $d['value'] }} ? 'border-ledgerpay-navy bg-ledgerpay-navy/5 shadow-sm' : 'border-ledgerpay-fog hover:border-ledgerpay-steel/40'">
                                <input type="radio" name="denomination" value="{{ $d['value'] }}" x-model.number="denomination" class="sr-only">
                                <div>
                                    <p class="font-bold text-xs font-sora text-ledgerpay-navy">{{ $d['label'] }}</p>
                                    <span class="text-[10px] text-ledgerpay-steel">Instant Digital Delivery</span>
                                </div>
                                <div class="w-4 h-4 rounded-full border flex items-center justify-center"
                                     :class="denomination === {{ $d['value'] }} ? 'border-ledgerpay-navy bg-ledgerpay-navy' : 'border-ledgerpay-fog'">
                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="denomination === {{ $d['value'] }}"></div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @else
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold font-sora text-ledgerpay-navy text-sm">₦</span>
                        <input type="number" step="any" min="{{ $product->min_price }}" max="{{ $product->max_price }}" name="denomination" x-model.number="denomination" required
                               class="w-full pl-8 pr-4 py-3 rounded-2xl border border-ledgerpay-fog text-sm font-bold font-sora text-ledgerpay-navy">
                    </div>
                @endif
            </div>

            <!-- Quantity Selector -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Quantity</label>
                <div class="flex items-center gap-3">
                    <button type="button" @click="if (quantity > 1) quantity--" class="w-10 h-10 rounded-xl bg-ledgerpay-mist border border-ledgerpay-fog font-bold text-base flex items-center justify-center text-ledgerpay-navy hover:bg-ledgerpay-fog/60 transition">-</button>
                    <input type="number" min="1" max="20" name="quantity" x-model.number="quantity" readonly
                           class="w-20 py-2.5 text-center font-bold font-sora text-sm rounded-xl border border-ledgerpay-fog bg-white text-ledgerpay-navy">
                    <button type="button" @click="if (quantity < 20) quantity++" class="w-10 h-10 rounded-xl bg-ledgerpay-mist border border-ledgerpay-fog font-bold text-base flex items-center justify-center text-ledgerpay-navy hover:bg-ledgerpay-fog/60 transition">+</button>
                </div>
            </div>

            <!-- Delivery & How to Redeem Instructions -->
            @if($product->instructions)
                <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog space-y-1.5 text-xs">
                    <div class="flex items-center gap-1.5 font-bold text-ledgerpay-navy font-sora">
                        <i data-lucide="info" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                        <span>How to Redeem</span>
                    </div>
                    <p class="text-ledgerpay-steel leading-relaxed">
                        {{ $product->instructions }}
                    </p>
                </div>
            @endif

            <!-- Order Total & Checkout CTA -->
            <div class="p-5 rounded-2xl bg-ledgerpay-navy text-white flex items-center justify-between">
                <div>
                    <span class="text-xs text-ledgerpay-fog uppercase font-semibold block">Total Checkout Amount</span>
                    <div class="text-xl sm:text-2xl font-bold font-sora text-white" x-text="'₦' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></div>
                </div>
                <button type="submit" class="py-3 px-6 rounded-full bg-ledgerpay-mint text-ledgerpay-navy font-bold font-sora text-xs hover:bg-emerald-200 transition shadow flex items-center gap-2">
                    <span>Continue to Checkout</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
            <h3 class="text-sm font-bold font-sora text-ledgerpay-navy">Similar Digital Products</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach($relatedProducts as $rel)
                    <a href="{{ route('app.products.details', $rel->slug) }}" class="p-3.5 rounded-2xl border border-ledgerpay-fog hover:bg-ledgerpay-mist/40 transition block space-y-1">
                        <h4 class="font-bold text-xs text-ledgerpay-navy font-sora">{{ $rel->title }}</h4>
                        <span class="text-[10px] text-ledgerpay-steel block">From ₦{{ number_format($rel->min_price) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
