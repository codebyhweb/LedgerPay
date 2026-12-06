@extends('layouts.webapp')

@section('title', 'Product Categories — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.products.explore') }}" class="hover:text-ledgerpay-navy">Products Hub</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Categories</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Product Categories
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Financial services, digital education vouchers, gaming top-ups and lifestyle utilities.
            </p>
        </div>

        <a href="{{ route('app.products.explore') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="grid" class="w-4 h-4 text-ledgerpay-steel"></i>
            <span>All Products</span>
        </a>
    </div>

    <!-- Categories Accordion / Showcase -->
    <div class="space-y-8">
        @foreach($categoriesData as $catKey => $cat)
            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy shrink-0">
                            <i data-lucide="{{ $cat['icon'] }}" class="w-6 h-6 text-ledgerpay-evergreen"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold font-sora text-ledgerpay-navy">{{ $cat['title'] }}</h2>
                            <p class="text-xs text-ledgerpay-steel mt-0.5">{{ $cat['description'] }}</p>
                        </div>
                    </div>

                    <a href="{{ route('app.products.explore', ['category' => $catKey]) }}" class="px-3.5 py-1.5 rounded-full bg-ledgerpay-mist text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-fog/60 transition shrink-0">
                        View All ({{ $cat['products']->count() }}) &rarr;
                    </a>
                </div>

                <!-- Products Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($cat['products'] as $prod)
                        <a href="{{ route('app.products.details', $prod->slug) }}" class="p-4 rounded-2xl border border-ledgerpay-fog hover:border-ledgerpay-navy/40 hover:bg-ledgerpay-mist/30 transition flex flex-col justify-between space-y-2 block">
                            <div class="flex items-start justify-between">
                                <h4 class="font-bold text-xs font-sora text-ledgerpay-navy">{{ $prod->title }}</h4>
                                @if($prod->badge)
                                    <span class="text-[9px] font-bold px-2 py-0.5 rounded bg-ledgerpay-mint/50 text-ledgerpay-evergreen font-mono uppercase">{{ $prod->badge }}</span>
                                @endif
                            </div>
                            <span class="text-[11px] text-ledgerpay-steel line-clamp-1">{{ $prod->description }}</span>
                            <div class="pt-2 flex items-baseline justify-between border-t border-ledgerpay-fog/60">
                                <span class="text-xs font-bold text-ledgerpay-navy font-mono">From ₦{{ number_format($prod->min_price) }}</span>
                                <span class="text-[10px] text-ledgerpay-evergreen font-bold">Instant Delivery</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
