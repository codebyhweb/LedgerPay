@extends('layouts.app')

@section('title', 'Help Center & Knowledge Base — LedgerPay Support')
@section('meta_description', 'Find guides, tutorials, and answers to common questions about your LedgerPay Wallet, bank transfers, bill recharges, and account security.')

@section('content')
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Knowledge Base</span>
            <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                How can we help you today?
            </h1>
            <p class="text-base sm:text-lg text-ledgerpay-fog max-w-2xl mx-auto mb-8">
                Clear guides and self-service troubleshooting for every aspect of the LedgerPay ecosystem.
            </p>
        </div>
    </section>

    <!-- Knowledge Base Topic Cards -->
    <section class="py-20 sm:py-24 bg-white border-b border-ledgerpay-cloud">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Category 1 -->
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center">
                        <i data-lucide="play-circle" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">Getting Started</h3>
                    <ul class="space-y-2 text-sm text-ledgerpay-slate">
                        <li><a href="{{ route('faqs') }}" class="hover:text-ledgerpay-evergreen transition">• How to download and install LedgerPay</a></li>
                        <li><a href="{{ route('faqs') }}" class="hover:text-ledgerpay-evergreen transition">• Phone number registration process</a></li>
                        <li><a href="{{ route('faqs') }}" class="hover:text-ledgerpay-evergreen transition">• Setting up your 4-digit Transaction PIN</a></li>
                    </ul>
                </div>

                <!-- Category 2 -->
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center">
                        <i data-lucide="user-check" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">Account & KYC Tiering</h3>
                    <ul class="space-y-2 text-sm text-ledgerpay-slate">
                        <li><a href="{{ route('wallet') }}" class="hover:text-ledgerpay-evergreen transition">• Why we require BVN and NIN</a></li>
                        <li><a href="{{ route('wallet') }}" class="hover:text-ledgerpay-evergreen transition">• Upgrading from Tier 1 to Tier 2</a></li>
                        <li><a href="{{ route('wallet') }}" class="hover:text-ledgerpay-evergreen transition">• Updating your legal name or phone</a></li>
                    </ul>
                </div>

                <!-- Category 3 -->
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center">
                        <i data-lucide="wallet" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">Wallet & Inbound Funding</h3>
                    <ul class="space-y-2 text-sm text-ledgerpay-slate">
                        <li><a href="{{ route('wallet') }}" class="hover:text-ledgerpay-evergreen transition">• How to fund your virtual account</a></li>
                        <li><a href="{{ route('wallet') }}" class="hover:text-ledgerpay-evergreen transition">• What to do if an inbound transfer delays</a></li>
                        <li><a href="{{ route('wallet') }}" class="hover:text-ledgerpay-evergreen transition">• Downloading account statements</a></li>
                    </ul>
                </div>

                <!-- Category 4 -->
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center">
                        <i data-lucide="arrow-right-left" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">Money Transfers</h3>
                    <ul class="space-y-2 text-sm text-ledgerpay-slate">
                        <li><a href="{{ route('transfers') }}" class="hover:text-ledgerpay-evergreen transition">• NIP transfer delivery timelines</a></li>
                        <li><a href="{{ route('transfers') }}" class="hover:text-ledgerpay-evergreen transition">• Managing saved beneficiaries</a></li>
                        <li><a href="{{ route('report-issue') }}" class="hover:text-ledgerpay-evergreen transition font-semibold text-ledgerpay-evergreen">• Interbank transfer dispute desk &rarr;</a></li>
                    </ul>
                </div>

                <!-- Category 5 -->
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center">
                        <i data-lucide="receipt" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">Bills, Airtime & Power</h3>
                    <ul class="space-y-2 text-sm text-ledgerpay-slate">
                        <li><a href="{{ route('bills') }}" class="hover:text-ledgerpay-evergreen transition">• Retrieving past electricity tokens</a></li>
                        <li><a href="{{ route('bills') }}" class="hover:text-ledgerpay-evergreen transition">• What to do if cable TV doesn't reconnect</a></li>
                        <li><a href="{{ route('bills') }}" class="hover:text-ledgerpay-evergreen transition">• Failed airtime re-queries</a></li>
                    </ul>
                </div>

                <!-- Category 6 -->
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">Security & Access</h3>
                    <ul class="space-y-2 text-sm text-ledgerpay-slate">
                        <li><a href="{{ route('security') }}" class="hover:text-ledgerpay-evergreen transition">• How to reset a forgotten PIN</a></li>
                        <li><a href="{{ route('security') }}" class="hover:text-ledgerpay-evergreen transition">• Freezing an account if your phone is lost</a></li>
                        <li><a href="{{ route('security') }}" class="hover:text-ledgerpay-evergreen transition">• Recognizing phishing scams</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Direct Emergency Contact Box -->
    <section class="py-16 bg-ledgerpay-mist">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h3 class="text-2xl font-bold font-sora text-ledgerpay-navy">Can’t find what you are looking for?</h3>
            <p class="text-sm text-ledgerpay-slate">Our customer operations specialists are on standby to assist you.</p>
            <div class="flex flex-wrap justify-center gap-4 pt-2">
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-full text-sm font-semibold bg-ledgerpay-navy text-white hover:bg-ledgerpay-navy700 transition">
                    Contact Support Team
                </a>
                <a href="{{ route('report-issue') }}" class="px-6 py-3 rounded-full text-sm font-semibold bg-ledgerpay-errorBg text-ledgerpay-error hover:bg-red-400 hover:text-white transition">
                    Report a Transaction Issue
                </a>
            </div>
        </div>
    </section>
@endsection
