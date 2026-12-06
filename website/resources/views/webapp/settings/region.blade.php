@extends('layouts.webapp')

@section('title', 'Language & Region - LedgerPay')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.profile') }}" class="hover:text-ledgerpay-navy">Settings</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Language & Region</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Language & Regional Preferences</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Customize interface language, primary currency display, and local time formatting.</p>
        </div>
    </div>

    @include('webapp.settings._nav')

    @if(session('success'))
        <div class="p-4 rounded-xl bg-ledgerpay-mint/30 border border-ledgerpay-evergreen/30 text-ledgerpay-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-ledgerpay-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8">
        <form method="POST" action="{{ route('app.settings.region') }}" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-2">Display Language</label>
                <select name="language" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm bg-white">
                    <option value="en" selected>English (UK / Nigeria) — Default</option>
                    <option value="fr">Français (French)</option>
                    <option value="yo">Èdè Yorùbá</option>
                    <option value="ig">Asụsụ Igbo</option>
                    <option value="ha">Harshen Hausa</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-2">Primary Valuation Currency</label>
                <select name="currency" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm bg-white">
                    <option value="NGN" selected>NGN (₦) — Nigerian Naira</option>
                    <option value="USD">USD ($) — US Dollar</option>
                    <option value="GBP">GBP (£) — British Pound</option>
                    <option value="EUR">EUR (€) — Euro</option>
                </select>
                <span class="text-xs text-ledgerpay-steel mt-1 block">Virtual card and international service balances will be displayed converted against this currency.</span>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-2">Time Zone</label>
                <select name="timezone" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm bg-white">
                    <option value="Africa/Lagos" selected>West Africa Time (WAT) — Lagos (GMT+1)</option>
                    <option value="Europe/London">Greenwich Mean Time (GMT) — London</option>
                    <option value="America/New_York">Eastern Time (EST) — New York</option>
                </select>
            </div>

            <div class="pt-4 border-t border-ledgerpay-cloud flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition shadow-sm">
                    Save Regional Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
