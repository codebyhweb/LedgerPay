@extends('layouts.webapp')

@section('title', 'Notification Preferences - LedgerPay')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.profile') }}" class="hover:text-ledgerpay-navy">Settings</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Notifications</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Notification Preferences</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Control how and when you receive transaction alerts, security notices and marketing news.</p>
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
        <form method="POST" action="{{ route('app.settings.notifications') }}" class="space-y-6">
            @csrf

            <!-- Section 1: Transaction Alerts -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Transaction & Accounting Alerts</h3>

                <div class="space-y-3">
                    <label class="flex items-center justify-between p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud cursor-pointer">
                        <div>
                            <span class="text-sm font-bold text-ledgerpay-navy block">Debit & Credit Email Receipts</span>
                            <span class="text-xs text-ledgerpay-steel block mt-0.5">Send full digital receipts for every incoming and outgoing transfer.</span>
                        </div>
                        <input type="checkbox" name="notif_email_receipts" checked class="w-5 h-5 rounded text-ledgerpay-navy focus:ring-0">
                    </label>

                    <label class="flex items-center justify-between p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud cursor-pointer">
                        <div>
                            <span class="text-sm font-bold text-ledgerpay-navy block">SMS Transaction Alerts</span>
                            <span class="text-xs text-ledgerpay-steel block mt-0.5">Receive immediate SMS notifications when funds enter or leave your wallet.</span>
                        </div>
                        <input type="checkbox" name="notif_sms_alerts" checked class="w-5 h-5 rounded text-ledgerpay-navy focus:ring-0">
                    </label>

                    <label class="flex items-center justify-between p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud cursor-pointer">
                        <div>
                            <span class="text-sm font-bold text-ledgerpay-navy block">Monthly Account Statement Delivery</span>
                            <span class="text-xs text-ledgerpay-steel block mt-0.5">Automated delivery of stamped PDF statements on the 1st of each calendar month.</span>
                        </div>
                        <input type="checkbox" name="notif_monthly_statement" checked class="w-5 h-5 rounded text-ledgerpay-navy focus:ring-0">
                    </label>
                </div>
            </div>

            <!-- Section 2: Security & Risk Alerts -->
            <div class="space-y-4 pt-4 border-t border-ledgerpay-cloud">
                <h3 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Security & Compliance Alerts</h3>

                <div class="space-y-3">
                    <label class="flex items-center justify-between p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud cursor-pointer">
                        <div>
                            <span class="text-sm font-bold text-ledgerpay-navy block">New Device Login Alerts</span>
                            <span class="text-xs text-ledgerpay-steel block mt-0.5">Mandatory security notification when your account is accessed from a new IP or browser.</span>
                        </div>
                        <input type="checkbox" checked disabled class="w-5 h-5 rounded text-ledgerpay-steel cursor-not-allowed">
                    </label>

                    <label class="flex items-center justify-between p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud cursor-pointer">
                        <div>
                            <span class="text-sm font-bold text-ledgerpay-navy block">PIN & Password Change Confirmations</span>
                            <span class="text-xs text-ledgerpay-steel block mt-0.5">Immediate notifications whenever credentials or security rules are altered.</span>
                        </div>
                        <input type="checkbox" checked disabled class="w-5 h-5 rounded text-ledgerpay-steel cursor-not-allowed">
                    </label>
                </div>
            </div>

            <!-- Section 3: Promotions & Product Updates -->
            <div class="space-y-4 pt-4 border-t border-ledgerpay-cloud">
                <h3 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Promotions & Cashback Notifications</h3>

                <div class="space-y-3">
                    <label class="flex items-center justify-between p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud cursor-pointer">
                        <div>
                            <span class="text-sm font-bold text-ledgerpay-navy block">Product Discounts & Voucher Drops</span>
                            <span class="text-xs text-ledgerpay-steel block mt-0.5">Be the first to know about bill payment cashbacks and community promo codes.</span>
                        </div>
                        <input type="checkbox" name="notif_promo" checked class="w-5 h-5 rounded text-ledgerpay-navy focus:ring-0">
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-ledgerpay-cloud flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition shadow-sm">
                    Save Preferences
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
