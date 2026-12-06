@extends('layouts.webapp')

@section('title', 'Privacy Settings - Paytrel')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.profile') }}" class="hover:text-paytrel-navy">Settings</a>
                <span>/</span>
                <span class="text-paytrel-evergreen font-bold">Privacy</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-paytrel-navy">Privacy & Consent Controls</h1>
            <p class="text-sm text-paytrel-steel mt-0.5">Manage how your financial metadata and personal data are handled under the NDPR.</p>
        </div>
    </div>

    @include('webapp.settings._nav')

    @if(session('success'))
        <div class="p-4 rounded-xl bg-paytrel-mint/30 border border-paytrel-evergreen/30 text-paytrel-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-paytrel-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-paytrel-fog shadow-sm p-6 md:p-8">
        <form method="POST" action="{{ route('app.settings.privacy') }}" class="space-y-6">
            @csrf

            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-paytrel-steel">Data Sharing & Analytics</h3>

                <div class="space-y-3">
                    <label class="flex items-center justify-between p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud cursor-pointer">
                        <div>
                            <span class="text-sm font-bold text-paytrel-navy block">Personalized Financial Insights</span>
                            <span class="text-xs text-paytrel-steel block mt-0.5">Allow Paytrel AI to analyze your spending categories to suggest bill savings and cashbacks.</span>
                        </div>
                        <input type="checkbox" name="privacy_insights" checked class="w-5 h-5 rounded text-paytrel-navy focus:ring-0">
                    </label>

                    <label class="flex items-center justify-between p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud cursor-pointer">
                        <div>
                            <span class="text-sm font-bold text-paytrel-navy block">Product Improvement & Crash Telemetry</span>
                            <span class="text-xs text-paytrel-steel block mt-0.5">Share anonymous application telemetry to help us diagnose app crashes and latency.</span>
                        </div>
                        <input type="checkbox" name="privacy_telemetry" checked class="w-5 h-5 rounded text-paytrel-navy focus:ring-0">
                    </label>

                    <label class="flex items-center justify-between p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud cursor-pointer">
                        <div>
                            <span class="text-sm font-bold text-paytrel-navy block">Interbank Anti-Fraud Consortium Sharing</span>
                            <span class="text-xs text-paytrel-steel block mt-0.5">Mandatory sharing of flagged transaction indicators with NIBSS and CBN fraud monitoring desks.</span>
                        </div>
                        <input type="checkbox" checked disabled class="w-5 h-5 rounded text-paytrel-steel cursor-not-allowed">
                    </label>
                </div>
            </div>

            <!-- Subject Access Request -->
            <div class="pt-4 border-t border-paytrel-cloud space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-paytrel-steel">Data Subject Rights (NDPR / GDPR)</h3>
                <div class="p-4 rounded-2xl border border-paytrel-fog flex items-center justify-between">
                    <div>
                        <div class="text-sm font-bold text-paytrel-navy">Request Full Data Export Archive</div>
                        <div class="text-xs text-paytrel-steel">Download a copy of all personal, transaction, and KYC data held on your profile.</div>
                    </div>
                    <button type="button" onclick="alert('Your data archive request has been queued. You will receive an encrypted download link via email within 24 hours.');" class="px-4 py-2 rounded-xl bg-white border border-paytrel-fog text-xs font-semibold text-paytrel-navy hover:bg-paytrel-mist transition">
                        Export Data
                    </button>
                </div>
            </div>

            <div class="pt-4 border-t border-paytrel-cloud flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-paytrel-navy text-white text-xs font-bold hover:bg-paytrel-navy700 transition shadow-sm">
                    Save Privacy Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
