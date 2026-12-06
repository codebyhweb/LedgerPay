@extends('layouts.webapp')

@section('title', 'Biometric Settings - Paytrel')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.security') }}" class="hover:text-paytrel-navy">Security</a>
                <span>/</span>
                <span class="text-paytrel-evergreen font-bold">Biometrics</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-paytrel-navy">Biometric Authentication</h1>
            <p class="text-sm text-paytrel-steel mt-0.5">Use Touch ID, Face ID, Windows Hello or security keys to sign in and authorize actions.</p>
        </div>

        <a href="{{ route('app.settings.security') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-paytrel-fog text-xs font-semibold text-paytrel-navy hover:bg-paytrel-mist transition shadow-sm">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-paytrel-steel"></i>
            <span>Back</span>
        </a>
    </div>

    @include('webapp.settings._nav')

    @if(session('success'))
        <div class="p-4 rounded-xl bg-paytrel-mint/30 border border-paytrel-evergreen/30 text-paytrel-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-paytrel-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-paytrel-fog shadow-sm p-6 md:p-8 space-y-6">
        <form method="POST" action="{{ route('app.settings.biometrics') }}" class="space-y-6">
            @csrf

            <div class="flex items-start justify-between gap-4 p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-paytrel-navy text-white flex items-center justify-center shrink-0 mt-0.5">
                        <i data-lucide="fingerprint" class="w-5 h-5 text-paytrel-mint"></i>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-paytrel-navy">Browser Passkey & Hardware Biometrics</div>
                        <p class="text-xs text-paytrel-steel mt-0.5 leading-relaxed">
                            Log in and authorize transactions without typing your password each time.
                        </p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-2">
                    <input type="checkbox" name="biometric_enabled" value="1" checked class="sr-only peer">
                    <div class="w-11 h-6 bg-paytrel-cloud peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-paytrel-evergreen"></div>
                </label>
            </div>

            <div class="space-y-3">
                <span class="text-xs font-bold uppercase tracking-wider text-paytrel-steel block">Enrolled Authenticators</span>
                <div class="p-4 rounded-2xl border border-paytrel-fog flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i data-lucide="laptop" class="w-5 h-5 text-paytrel-steel"></i>
                        <div>
                            <div class="text-xs font-bold text-paytrel-navy">Windows Hello / Chrome Passkey</div>
                            <div class="text-[11px] text-paytrel-steel">Added Nov 16, 2026 · Active on current machine</div>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Paired</span>
                </div>
            </div>

            <div class="pt-4 border-t border-paytrel-cloud flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-paytrel-navy text-white text-xs font-bold hover:bg-paytrel-navy700 transition shadow-sm">
                    Save Biometric Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
