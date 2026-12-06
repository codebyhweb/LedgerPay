@extends('layouts.webapp')

@section('title', 'Explore Digital Products — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-ledgerpay-navy">Dashboard</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Products Hub</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Explore Digital Products
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Central catalogue for exam PINs, gift cards, software subscriptions, lifestyle passes and digital vouchers.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.products.history') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="receipt" class="w-4 h-4 text-ledgerpay-steel"></i>
                <span>Order History</span>
            </a>
            <a href="{{ route('app.products.coming-soon') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="sparkles" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Coming Soon ({{ $comingSoonCount }})</span>
            </a>
        </div>
    </div>

    <!-- Category Filter Tabs & Search Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-ledgerpay-fog pb-4">
        <!-- Category Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto">
            @foreach($categories as $key => $cat)
                <a href="{{ route('app.products.explore', ['category' => $key === 'all' ? null : $key]) }}"
                   class="px-4 py-2 rounded-full text-xs font-bold transition flex items-center gap-1.5 shrink-0 {{ $currentCategory === $key ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white border border-ledgerpay-fog text-ledgerpay-steel hover:text-ledgerpay-navy' }}">
                    <span>{{ $cat['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $currentCategory === $key ? 'bg-white/20 text-white' : 'bg-ledgerpay-mist text-ledgerpay-steel' }}">
                        {{ $cat['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('app.products.explore') }}" class="relative w-full md:w-72">
            <input type="hidden" name="category" value="{{ request('category') }}">
            <i data-lucide="search" class="w-4 h-4 text-ledgerpay-steel absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search exam PIN, cards..."
                   class="w-full pl-9 pr-4 py-2 rounded-xl border border-ledgerpay-fog text-xs font-medium text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
        </form>
    </div>

    <!-- Products Grid -->
    @if($products->isEmpty())
        <div class="p-12 text-center rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-3">
            <i data-lucide="package" class="w-10 h-10 text-ledgerpay-steel/40 mx-auto"></i>
            <h3 class="font-bold text-sm text-ledgerpay-navy font-sora">No Products Found</h3>
            <p class="text-xs text-ledgerpay-steel">Try selecting another category or clear your search filter.</p>
            <a href="{{ route('app.products.explore') }}" class="inline-block px-5 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold">
                Reset Filter
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($products as $prod)
                <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm flex flex-col justify-between space-y-4 hover:border-ledgerpay-navy/40 hover:shadow-md transition">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist text-ledgerpay-navy flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $prod->icon ?? 'gift' }}" class="w-6 h-6 text-ledgerpay-evergreen"></i>
                            </div>
                            @if($prod->badge)
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-ledgerpay-mint/40 text-ledgerpay-evergreen font-mono">
                                    {{ $prod->badge }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <span class="text-[10px] uppercase font-bold tracking-wider text-ledgerpay-steel block">{{ $prod->provider ?? ucfirst($prod->category) }}</span>
                            <h3 class="font-bold text-sm font-sora text-ledgerpay-navy mt-0.5 leading-snug">{{ $prod->title }}</h3>
                            <p class="text-xs text-ledgerpay-steel mt-1 line-clamp-2 leading-relaxed">
                                {{ $prod->description }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3 pt-3 border-t border-ledgerpay-fog/60">
                        <div class="flex items-baseline justify-between">
                            <span class="text-[10px] text-ledgerpay-steel uppercase font-semibold">Price</span>
                            <span class="font-bold text-sm font-sora text-ledgerpay-navy">
                                ₦{{ number_format($prod->min_price) }} - ₦{{ number_format($prod->max_price) }}
                            </span>
                        </div>

                        <a href="{{ route('app.products.details', $prod->slug) }}" class="w-full py-2.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition flex items-center justify-center gap-1.5 shadow-sm">
                            <span>Select Denomination</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
