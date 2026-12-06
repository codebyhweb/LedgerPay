@extends('layouts.app')

@section('title', 'Careers at LedgerPay — Build the Future of Everyday African Money')
@section('meta_description', 'Join LedgerPay in building transparent, calm, and reliable financial technology. Explore our open positions and engineering culture.')

@section('content')
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Join Our Team</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    Help us build the most transparent financial platform in Africa.
                </h1>
                <p class="text-lg text-ledgerpay-fog leading-relaxed">
                    We are engineers, designers, and operators obsessed with removing anxiety from everyday finance. If you believe software should bring clarity and calm to people's lives, we want to hear from you.
                </p>
            </div>
        </div>
    </section>

    <!-- Culture & Benefits -->
    <section class="py-20 sm:py-24 bg-white border-b border-ledgerpay-cloud">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-16">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Our Culture</span>
                <h2 class="text-3xl sm:text-4xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-2 mb-4">
                    Why work at LedgerPay?
                </h2>
                <p class="text-base text-ledgerpay-slate">
                    We treat our team with the same transparency, respect, and calm intentionality we bring to our customers.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center mb-4">
                        <i data-lucide="globe" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-2">Remote-First Flexibility</h3>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        Work from anywhere in Nigeria or across the globe. We prioritize output, high ownership, and clear async communication over seat time.
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center mb-4">
                        <i data-lucide="trending-up" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-2">Competitive Pay & Equity</h3>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        Top-tier compensation pegged against inflation, comprehensive health insurance for you and your dependents, and real equity ownership.
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center mb-4">
                        <i data-lucide="cpu" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-2">Modern Technology Stack</h3>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        We build without legacy cruft. High-throughput event-driven microservices, clean APIs, modern mobile architectures, and automated testing pipelines.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Open Roles -->
    <section class="py-20 sm:py-24 bg-ledgerpay-mist">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Current Openings</span>
                <h2 class="text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-2 mb-4">
                    Open positions
                </h2>
                <p class="text-sm text-ledgerpay-slate">
                    Explore our active hiring needs. Don't see an exact match? Send a general application to <strong>careers@ledgerpay.example</strong>.
                </p>
            </div>

            <div class="space-y-4 max-w-4xl">
                <div class="p-6 bg-white rounded-2xl border border-ledgerpay-cloud flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold text-ledgerpay-evergreen uppercase tracking-wider">Engineering</span>
                        <h4 class="text-lg font-bold font-sora text-ledgerpay-navy">Senior Backend Engineer (PHP / Core Banking APIs)</h4>
                        <p class="text-xs text-ledgerpay-steel mt-1">Full-time • Remote (Nigeria) • NIP Switch Integration</p>
                    </div>
                    <a href="mailto:careers@ledgerpay.example?subject=Application:%20Senior%20Backend%20Engineer" class="px-5 py-2.5 rounded-full text-xs font-bold bg-ledgerpay-navy text-white hover:bg-ledgerpay-navy700 transition text-center shrink-0">
                        Apply Now &rarr;
                    </a>
                </div>

                <div class="p-6 bg-white rounded-2xl border border-ledgerpay-cloud flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold text-ledgerpay-evergreen uppercase tracking-wider">Mobile</span>
                        <h4 class="text-lg font-bold font-sora text-ledgerpay-navy">Senior React Native / Mobile Engineer</h4>
                        <p class="text-xs text-ledgerpay-steel mt-1">Full-time • Remote • iOS / Android Biometrics & Expo</p>
                    </div>
                    <a href="mailto:careers@ledgerpay.example?subject=Application:%20Senior%20Mobile%20Engineer" class="px-5 py-2.5 rounded-full text-xs font-bold bg-ledgerpay-navy text-white hover:bg-ledgerpay-navy700 transition text-center shrink-0">
                        Apply Now &rarr;
                    </a>
                </div>

                <div class="p-6 bg-white rounded-2xl border border-ledgerpay-cloud flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold text-ledgerpay-evergreen uppercase tracking-wider">Operations</span>
                        <h4 class="text-lg font-bold font-sora text-ledgerpay-navy">Dispute Settlement & Operations Analyst</h4>
                        <p class="text-xs text-ledgerpay-steel mt-1">Full-time • Hybrid (Lagos) • NIP Reconciliation & Biller SLAs</p>
                    </div>
                    <a href="mailto:careers@ledgerpay.example?subject=Application:%20Operations%20Analyst" class="px-5 py-2.5 rounded-full text-xs font-bold bg-ledgerpay-navy text-white hover:bg-ledgerpay-navy700 transition text-center shrink-0">
                        Apply Now &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
