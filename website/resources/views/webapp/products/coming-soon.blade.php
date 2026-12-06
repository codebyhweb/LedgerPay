@extends('layouts.webapp')

@section('title', 'Upcoming Products & Waitlist — LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.products.explore') }}" class="hover:text-ledgerpay-navy">Products Hub</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Coming Soon</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Upcoming Digital Products
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Join priority launch waitlists to receive instant email notifications as soon as new services go live.
            </p>
        </div>

        <a href="{{ route('app.products.explore') }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="arrow-left" class="w-4 h-4 text-ledgerpay-steel"></i>
            <span>Back to Catalogue</span>
        </a>
    </div>

    <!-- Upcoming Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($products as $prod)
            @php
                $isSubscribed = in_array($prod->slug, $userWaitlists);
            @endphp
            <div class="p-6 sm:p-7 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm flex flex-col justify-between space-y-5">
                <div class="space-y-3">
                    <div class="flex items-start justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist text-ledgerpay-navy flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $prod->icon ?? 'sparkles' }}" class="w-6 h-6 text-ledgerpay-evergreen"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 font-mono">
                            Coming Soon
                        </span>
                    </div>

                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider text-ledgerpay-steel block">{{ $prod->provider ?? 'New Product' }}</span>
                        <h3 class="font-bold text-base font-sora text-ledgerpay-navy mt-0.5">{{ $prod->title }}</h3>
                        <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">{{ $prod->description }}</p>
                    </div>
                </div>

                <!-- Waitlist Form -->
                <div class="pt-4 border-t border-ledgerpay-fog">
                    @if($isSubscribed)
                        <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-ledgerpay-evergreen text-xs font-bold flex items-center gap-2">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span>You're on the priority waitlist!</span>
                        </div>
                    @else
                        <form method="POST" action="{{ route('app.products.waitlist', $prod->slug) }}" class="flex items-center gap-2">
                            @csrf
                            <input type="email" name="email" value="{{ $user->email }}" required placeholder="your.email@example.com"
                                   class="flex-1 px-4 py-2.5 rounded-xl border border-ledgerpay-fog text-xs font-medium text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition shrink-0 flex items-center gap-1.5 shadow-sm">
                                <i data-lucide="bell" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                                <span>Notify Me</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
