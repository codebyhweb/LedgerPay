@extends('layouts.webapp')

@section('title', 'Frequently Asked Questions - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.support.help') }}" class="hover:text-ledgerpay-navy">Support</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">FAQs</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Frequently Asked Questions</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Quick resolutions to common questions regarding transfers, billing, and card usage.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.support.ticket') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-sm font-semibold hover:bg-ledgerpay-navy700 transition shadow-sm">
                <i data-lucide="message-square" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Ask Support Directly</span>
            </a>
        </div>
    </div>

    @include('webapp.support._nav')

    <!-- FAQs Accordion Groups (Page 112: FAQs) -->
    <div class="space-y-6">
        @foreach($categories as $categoryName => $faqList)
        <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8 space-y-4">
            <h2 class="text-base font-bold font-sora text-ledgerpay-navy pb-3 border-b border-ledgerpay-cloud flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-ledgerpay-evergreen"></span>
                <span>{{ $categoryName }}</span>
            </h2>

            <div class="space-y-3">
                @foreach($faqList as $idx => $faq)
                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80 space-y-2">
                    <h3 class="font-bold text-sm text-ledgerpay-navy flex items-start gap-2">
                        <span class="text-ledgerpay-evergreen font-bold">Q:</span>
                        <span>{{ $faq['q'] }}</span>
                    </h3>
                    <p class="text-xs text-ledgerpay-steel leading-relaxed pl-5">
                        {{ $faq['a'] }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    <!-- Didn't find your answer box -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm text-center space-y-3">
        <h3 class="text-base font-bold font-sora text-ledgerpay-navy">Still have questions?</h3>
        <p class="text-xs text-ledgerpay-steel max-w-md mx-auto">
            Our support representatives are active 24/7. Log a support ticket or reach out on live chat.
        </p>
        <div class="pt-2 flex items-center justify-center gap-3">
            <a href="{{ route('app.support.ticket') }}" class="px-5 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition">
                Create Support Ticket
            </a>
            <a href="{{ route('app.support.contact') }}" class="px-5 py-2.5 rounded-xl bg-white border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mist transition">
                View Contact Channels
            </a>
        </div>
    </div>
</div>
@endsection
