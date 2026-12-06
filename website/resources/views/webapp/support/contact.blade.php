@extends('layouts.webapp')

@section('title', 'Contact Support - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.support.help') }}" class="hover:text-ledgerpay-navy">Support</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Contact</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Official Contact Channels</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Reach out to verified LedgerPay support representatives across multiple channels.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.support.ticket') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-sm font-semibold hover:bg-ledgerpay-navy700 transition shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Open Support Ticket</span>
            </a>
        </div>
    </div>

    @include('webapp.support._nav')

    <!-- Channels Grid (Page 113: Contact Support) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($channels as $channel)
        <div class="bg-white rounded-3xl border border-ledgerpay-fog p-6 shadow-sm flex flex-col justify-between hover:border-ledgerpay-evergreen/40 transition">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy">
                        <i data-lucide="{{ $channel['icon'] }}" class="w-6 h-6 text-ledgerpay-evergreen"></i>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                        {{ $channel['badge'] }}
                    </span>
                </div>

                <h3 class="text-lg font-bold font-sora text-ledgerpay-navy">{{ $channel['name'] }}</h3>
                <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">{{ $channel['desc'] }}</p>
            </div>

            <div class="mt-6 pt-4 border-t border-ledgerpay-cloud flex items-center justify-between">
                <span class="text-xs font-semibold text-ledgerpay-steel">Verified Channel</span>
                <a href="{{ $channel['action_url'] }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition">
                    <span>{{ $channel['action_label'] }}</span>
                    <i data-lucide="external-link" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Impostor Warning Card -->
    <div class="p-6 rounded-3xl bg-amber-50 border border-amber-200 flex items-start gap-4">
        <i data-lucide="shield-alert" class="w-6 h-6 text-amber-700 shrink-0 mt-0.5"></i>
        <div class="text-xs text-amber-950 leading-relaxed space-y-1">
            <span class="font-bold text-sm block">Security Warning: Beware of Social Media Impostors</span>
            <div>LedgerPay support will <strong>NEVER</strong> direct-message you requesting your transaction PIN, full card CVV, password, or 2FA token. Never disclose account credentials to unverified Telegram or Instagram handles.</div>
        </div>
    </div>
</div>
@endsection
