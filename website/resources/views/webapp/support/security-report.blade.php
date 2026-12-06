@extends('layouts.webapp')

@section('title', 'Security Incident Report - LedgerPay')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.support.help') }}" class="hover:text-ledgerpay-navy">Support</a>
                <span>/</span>
                <span class="text-ledgerpay-error font-bold">Security Emergency</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Report Security Incident</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Report unauthorized logins, compromised credentials, or fraud attempts immediately.</p>
        </div>

        <a href="tel:+2348007298735" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-ledgerpay-error text-white text-xs font-bold hover:bg-red-700 transition shadow-sm">
            <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
            <span>Call Fraud Hotline</span>
        </a>
    </div>

    @include('webapp.support._nav')

    @if(session('success'))
        <div class="p-4 rounded-xl bg-ledgerpay-mint/30 border border-ledgerpay-evergreen/30 text-ledgerpay-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-ledgerpay-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Emergency Action Box (Page 118: Security Report) -->
    <div class="bg-white rounded-3xl border border-red-200 shadow-sm p-6 md:p-8 space-y-6">
        <form method="POST" action="{{ route('app.support.security-report') }}" class="space-y-6">
            @csrf

            <!-- Emergency Freeze Toggle -->
            <div class="p-5 rounded-2xl bg-red-50 border border-red-200 flex items-start justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-red-100 text-ledgerpay-error flex items-center justify-center shrink-0">
                        <i data-lucide="shield-alert" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-sm font-bold text-red-950 block">Activate Immediate Account Lockdown</span>
                        <span class="text-xs text-red-800 block mt-0.5 leading-relaxed">
                            Immediately freeze all wallet withdrawals, card charges, and bill purchases while the fraud team investigates.
                        </span>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-2">
                    <input type="checkbox" name="emergency_freeze" value="1" checked class="sr-only peer">
                    <div class="w-11 h-6 bg-ledgerpay-cloud peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-ledgerpay-error"></div>
                </label>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Incident Type</label>
                <select name="incident_type" required class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm bg-white">
                    <option value="Lost or Stolen Device">Lost or Stolen Phone / SIM Card</option>
                    <option value="Unauthorized Login">Unauthorized Login / Unknown IP Session</option>
                    <option value="Compromised PIN or Password">Compromised PIN, Password, or Phishing Victim</option>
                    <option value="Suspicious Card Charges">Suspicious / Unauthorized Virtual Card Transactions</option>
                    <option value="Fake Impostor Account">Contacted by an Impostor claiming to be LedgerPay</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Description of Incident</label>
                <textarea name="description" rows="4" required placeholder="Tell us what happened, approximate time of the incident, and any phone numbers or URLs involved..." class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm"></textarea>
            </div>

            <div class="pt-4 border-t border-ledgerpay-cloud flex items-center justify-between">
                <span class="text-xs text-ledgerpay-steel">Fraud alerts trigger immediate 24/7 operator escalation.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-ledgerpay-error text-white text-xs font-bold hover:bg-red-700 transition shadow-sm">
                    Submit Urgent Security Report
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
