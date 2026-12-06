@extends('layouts.webapp')

@section('title', 'Help Center - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <span>Support</span>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Help Center</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Customer Help Center</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Find instant answers to common questions or connect with our customer operations desk.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.support.ticket') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-sm font-semibold hover:bg-ledgerpay-navy700 transition shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Open New Ticket</span>
            </a>
        </div>
    </div>

    @include('webapp.support._nav')

    <!-- Search Hero Banner -->
    <div class="p-8 rounded-3xl bg-ledgerpay-navy text-white text-center space-y-4">
        <h2 class="text-2xl font-bold font-sora">How can we assist you today?</h2>
        <p class="text-xs text-ledgerpay-fog max-w-md mx-auto">
            Search across our knowledge base for guides on transfers, token retrieval, cards, and KYC verification.
        </p>

        <form method="GET" action="{{ route('app.support.help') }}" class="max-w-xl mx-auto relative">
            <i data-lucide="search" class="w-5 h-5 absolute left-4 top-3.5 text-ledgerpay-steel"></i>
            <input type="text" name="q" value="{{ $q }}" placeholder="Search articles (e.g. pending transfer, electricity token, card limit)..." class="w-full pl-12 pr-28 py-3.5 rounded-2xl bg-white text-ledgerpay-navy text-sm focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint shadow-md">
            <button type="submit" class="absolute right-2 top-2 px-4 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition">
                Search
            </button>
        </form>
    </div>

    <!-- Topics Grid (Page 111: Help Center) -->
    <div>
        <h2 class="text-base font-bold font-sora text-ledgerpay-navy mb-4">Browse by Category</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($topics as $topic)
            <a href="{{ route('app.support.faqs') }}" class="bg-white rounded-3xl border border-ledgerpay-fog p-6 shadow-sm hover:border-ledgerpay-evergreen/40 hover:shadow-md transition flex flex-col justify-between block group">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy mb-4 group-hover:bg-ledgerpay-mint/30 transition">
                        <i data-lucide="{{ $topic['icon'] }}" class="w-6 h-6 text-ledgerpay-evergreen"></i>
                    </div>
                    <h3 class="font-bold text-base font-sora text-ledgerpay-navy">{{ $topic['title'] }}</h3>
                    <p class="text-xs text-ledgerpay-steel mt-1.5 leading-relaxed">{{ $topic['desc'] }}</p>
                </div>
                <div class="mt-6 pt-4 border-t border-ledgerpay-cloud flex items-center justify-between text-xs">
                    <span class="text-ledgerpay-steel font-medium">{{ $topic['articles'] }} Articles</span>
                    <span class="text-ledgerpay-evergreen font-bold flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                        <span>Read guides</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Live Contact Help Strip -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-ledgerpay-evergreen flex items-center justify-center shrink-0">
                <i data-lucide="message-circle" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="font-bold text-sm text-ledgerpay-navy">Prefer to speak to an agent right now?</h3>
                <p class="text-xs text-ledgerpay-steel mt-0.5">Our WhatsApp and live desk agents respond in under 2 minutes.</p>
            </div>
        </div>
        <a href="https://wa.me/2348035550142?text=Hello%20LedgerPay%20Support" target="_blank" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition shrink-0 flex items-center gap-2">
            <i data-lucide="message-square" class="w-4 h-4"></i>
            <span>Chat on WhatsApp</span>
        </a>
    </div>
</div>
@endsection
