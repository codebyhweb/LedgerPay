@extends('layouts.webapp')

@section('title', 'Deactivate Account - LedgerPay')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.profile') }}" class="hover:text-ledgerpay-navy">Settings</a>
                <span>/</span>
                <span class="text-ledgerpay-error font-bold">Account Deactivation</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Account Deactivation & Freeze</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Temporarily protect your account or submit a request for account closure.</p>
        </div>
    </div>

    @include('webapp.settings._nav')

    @if(session('info'))
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm font-medium flex items-center gap-3">
            <i data-lucide="info" class="w-5 h-5 text-amber-600 shrink-0"></i>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8 space-y-6">
        <!-- Option 1: Temporary Account Freeze -->
        <div class="p-5 rounded-2xl bg-amber-50/60 border border-amber-200 space-y-3">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <i data-lucide="snowflake" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-amber-950">Option 1: Emergency Account Freeze</h3>
                    <p class="text-xs text-amber-900 mt-1 leading-relaxed">
                        If you suspect unauthorized activity or misplaced your phone, freeze your account immediately. All outbound transfers and virtual cards are halted instantly. You can unfreeze anytime.
                    </p>
                </div>
            </div>
            <form method="POST" action="{{ route('app.settings.deactivate') }}">
                @csrf
                <input type="hidden" name="action" value="freeze">
                <button type="submit" onclick="return confirm('Freeze all outbound activity on your LedgerPay account immediately?');" class="w-full py-2.5 rounded-xl bg-amber-600 text-white text-xs font-bold hover:bg-amber-700 transition">
                    Freeze Account Outbound Debits
                </button>
            </form>
        </div>

        <!-- Option 2: Permanent Closure -->
        <div class="p-5 rounded-2xl bg-red-50/60 border border-red-200 space-y-3">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-100 text-ledgerpay-error flex items-center justify-center shrink-0">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-red-950">Option 2: Permanent Account Closure</h3>
                    <p class="text-xs text-red-900 mt-1 leading-relaxed">
                        Permanently close your LedgerPay account. Any remaining balance will be refunded to your verified external commercial bank account within 48 hours.
                    </p>
                </div>
            </div>
            <form method="POST" action="{{ route('app.settings.deactivate') }}">
                @csrf
                <input type="hidden" name="action" value="close">
                <button type="submit" onclick="return confirm('Are you sure you want to request permanent account closure? This action cannot be undone.');" class="w-full py-2.5 rounded-xl bg-ledgerpay-error text-white text-xs font-bold hover:bg-red-700 transition">
                    Request Permanent Closure
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
