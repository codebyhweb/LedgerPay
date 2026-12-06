@extends('layouts.app')

@section('title', 'Paytrel — Everyday Money, Made Calm')
@section('meta_description', 'For Nigerians who run their everyday life from their phone: fast transfers, transparent bill payments, and real-time tracking so every naira is accounted for.')

@section('content')
    <!-- Hero Section -->
    <section class="bg-paytrel-navy text-white pt-16 sm:pt-24 pb-20 overflow-hidden relative border-b border-paytrel-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 flex flex-col items-start gap-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-paytrel-navy700 text-paytrel-mint border border-paytrel-slate">
                        <span class="w-2 h-2 rounded-full bg-paytrel-mint animate-pulse"></span>
                        Everyday money, made calm
                    </div>
                    <h1 class="text-4xl sm:text-6xl font-bold tracking-tight font-sora leading-[1.08] text-balance">
                        The wallet that keeps your money <span class="text-paytrel-mint">in view.</span>
                    </h1>
                    <p class="text-lg sm:text-xl text-paytrel-fog leading-relaxed max-w-xl">
                        For everyday Nigerians who run their lives from their phones: instant bank transfers, transparent bill payments, and verified receipts for every single naira.
                    </p>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('download') }}" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full text-base font-semibold text-paytrel-navy bg-paytrel-mint hover:bg-emerald-200 transition shadow-md">
                            <i data-lucide="arrow-down-to-line" class="w-5 h-5"></i>
                            <span>Get the app</span>
                        </a>
                        <a href="{{ route('products') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-full text-base font-semibold text-white border border-paytrel-slate hover:border-paytrel-mint transition">
                            Explore products
                        </a>
                    </div>
                    <div class="pt-6 flex flex-wrap items-center gap-6 text-sm text-paytrel-fog">
                        <div class="flex items-center gap-2">
                            <i data-lucide="check" class="w-4 h-4 text-paytrel-mint"></i>
                            <span>Instant NIP Settlement</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="check" class="w-4 h-4 text-paytrel-mint"></i>
                            <span>Zero Hidden Charges</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="check" class="w-4 h-4 text-paytrel-mint"></i>
                            <span>24/7 Verified Receipts</span>
                        </div>
                    </div>
                </div>

                <!-- Brand Geometric Bands -->
                <div class="lg:col-span-5 flex flex-col gap-4 justify-center items-end">
                    <div class="w-full max-w-md bg-white text-paytrel-navy rounded-l-3xl p-5 shadow-2xl flex items-center justify-between border-l-4 border-paytrel-evergreen transform hover:-translate-x-2 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-paytrel-successBg text-paytrel-evergreen flex items-center justify-center font-bold text-lg font-sora">
                                <i data-lucide="receipt" class="w-6 h-6 text-paytrel-evergreen"></i>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wider font-semibold text-paytrel-steel">Pay it.</p>
                                <p class="font-bold text-lg text-paytrel-navy">Send & Pay Bills</p>
                            </div>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 bg-paytrel-successBg text-paytrel-evergreen rounded-full">Instant</span>
                    </div>

                    <div class="w-[92%] max-w-md bg-paytrel-navy700 text-white rounded-l-3xl p-5 shadow-2xl flex items-center justify-between border-l-4 border-paytrel-mint transform hover:-translate-x-2 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-paytrel-navy text-paytrel-mint flex items-center justify-center">
                                <i data-lucide="chart-column" class="w-6 h-6 text-paytrel-mint"></i>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wider font-semibold text-paytrel-fog">Plan it.</p>
                                <p class="font-bold text-lg text-white">Live Cashflow & Limits</p>
                            </div>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 bg-paytrel-navy text-paytrel-mint rounded-full">Real-time</span>
                    </div>

                    <div class="w-[84%] max-w-md bg-paytrel-mint text-paytrel-navy rounded-l-3xl p-5 shadow-2xl flex items-center justify-between border-l-4 border-paytrel-evergreen transform hover:-translate-x-2 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-white text-paytrel-evergreen flex items-center justify-center">
                                <i data-lucide="shield-check" class="w-6 h-6 text-paytrel-evergreen"></i>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wider font-semibold text-emerald-900">Keep it.</p>
                                <p class="font-bold text-lg text-paytrel-navy">Bank-Grade Security</p>
                            </div>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 bg-white text-paytrel-evergreen rounded-full">Protected</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Products Grid -->
    <section class="py-20 sm:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold tracking-widest uppercase text-paytrel-evergreen">The Paytrel Ecosystem</span>
                    <h2 class="text-3xl sm:text-4xl font-bold font-sora tracking-tight text-paytrel-navy mt-2 mb-4">
                        Everything you need to pay, plan, and keep your everyday money.
                    </h2>
                    <p class="text-base text-paytrel-slate">
                        Engineered for zero guesswork, transparent fee disclosure, and instant execution.
                    </p>
                </div>
                <a href="{{ route('products') }}" class="text-sm font-semibold text-paytrel-evergreen hover:text-emerald-900 inline-flex items-center gap-1 shrink-0">
                    <span>View all products</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Wallet -->
                <div class="bg-paytrel-mist p-8 rounded-3xl border border-paytrel-cloud flex flex-col justify-between hover:shadow-lg transition">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-paytrel-navy text-paytrel-mint flex items-center justify-center mb-6">
                            <i data-lucide="wallet" class="w-6 h-6 text-paytrel-mint"></i>
                        </div>
                        <h3 class="font-bold text-xl text-paytrel-navy mb-3 font-sora">Paytrel Wallet</h3>
                        <p class="text-sm text-paytrel-slate leading-relaxed mb-6">
                            Your centralized financial dashboard. Dedicated virtual account number, live balances, and instant top-ups from any Nigerian bank.
                        </p>
                    </div>
                    <a href="{{ route('products.wallet') }}" class="text-sm font-semibold text-paytrel-evergreen inline-flex items-center gap-1">
                        <span>Explore Wallet</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <!-- Money Transfers -->
                <div class="bg-paytrel-mist p-8 rounded-3xl border border-paytrel-cloud flex flex-col justify-between hover:shadow-lg transition">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-paytrel-navy text-paytrel-mint flex items-center justify-center mb-6">
                            <i data-lucide="send" class="w-6 h-6 text-paytrel-mint"></i>
                        </div>
                        <h3 class="font-bold text-xl text-paytrel-navy mb-3 font-sora">Money Transfers</h3>
                        <p class="text-sm text-paytrel-slate leading-relaxed mb-6">
                            Lightning-fast bank-to-bank settlements with direct NIP routing. Real-time delivery confirmation and downloadable receipts.
                        </p>
                    </div>
                    <a href="{{ route('products.transfers') }}" class="text-sm font-semibold text-paytrel-evergreen inline-flex items-center gap-1">
                        <span>Explore Transfers</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <!-- Bill Payments -->
                <div class="bg-paytrel-mist p-8 rounded-3xl border border-paytrel-cloud flex flex-col justify-between hover:shadow-lg transition">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-paytrel-navy text-paytrel-mint flex items-center justify-center mb-6">
                            <i data-lucide="receipt" class="w-6 h-6 text-paytrel-mint"></i>
                        </div>
                        <h3 class="font-bold text-xl text-paytrel-navy mb-3 font-sora">Everyday Bill Payments</h3>
                        <p class="text-sm text-paytrel-slate leading-relaxed mb-6">
                            Airtime, data, electricity tokens, and cable TV subscriptions. Automatically saved meter numbers and instant token generation.
                        </p>
                    </div>
                    <a href="{{ route('products.bills') }}" class="text-sm font-semibold text-paytrel-evergreen inline-flex items-center gap-1">
                        <span>Explore Bills</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-20 sm:py-28 bg-paytrel-navy text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-16">
                <span class="text-xs font-bold tracking-widest uppercase text-paytrel-mint">How it works</span>
                <h2 class="text-3xl sm:text-4xl font-bold font-sora tracking-tight mt-2 mb-4">
                    Three clear steps to calm financial control.
                </h2>
                <p class="text-base text-paytrel-fog">
                    Onboard in less than 3 minutes using your phone number and valid verification.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="border-t-2 border-paytrel-navy700 pt-8 flex flex-col gap-4">
                    <span class="text-sm font-bold text-paytrel-mint font-mono">01 / ONBOARD</span>
                    <h3 class="text-2xl font-bold font-sora">Create your account</h3>
                    <p class="text-sm text-paytrel-fog leading-relaxed">
                        Download the Paytrel app, register with your phone number, and verify your identity seamlessly in compliance with Nigerian regulations.
                    </p>
                </div>

                <div class="border-t-2 border-paytrel-navy700 pt-8 flex flex-col gap-4">
                    <span class="text-sm font-bold text-paytrel-mint font-mono">02 / FUND</span>
                    <h3 class="text-2xl font-bold font-sora">Add money effortlessly</h3>
                    <p class="text-sm text-paytrel-fog leading-relaxed">
                        Get an instant dedicated virtual account number. Transfer funds from your existing commercial bank app, USSD, or debit card.
                    </p>
                </div>

                <div class="border-t-2 border-paytrel-navy700 pt-8 flex flex-col gap-4">
                    <span class="text-sm font-bold text-paytrel-mint font-mono">03 / PAY & PLAN</span>
                    <h3 class="text-2xl font-bold font-sora">Transact with clarity</h3>
                    <p class="text-sm text-paytrel-fog leading-relaxed">
                        Send money, recharge airtime, and pay electricity with zero guesswork. Review fee breakdowns before paying and download receipts instantly.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust & Verification Receipt Section -->
    <section class="py-20 sm:py-28 bg-paytrel-mist">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-xs font-bold tracking-widest uppercase text-paytrel-evergreen">Trust Earned Through Evidence</span>
                    <h2 class="text-3xl sm:text-4xl font-bold font-sora tracking-tight text-paytrel-navy mt-2 mb-4">
                        Never wonder whether your payment went through.
                    </h2>
                    <p class="text-base text-paytrel-slate leading-relaxed mb-6">
                        Failed debits, missing tokens, and phantom transfers shouldn’t be your problem. Every transaction on Paytrel is tracked end-to-end with cryptographic audit records.
                    </p>

                    <div class="space-y-4">
                        <div class="p-4 bg-white rounded-2xl border border-paytrel-cloud flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-paytrel-successBg text-paytrel-evergreen flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-paytrel-navy">Direct Dispute & Ticket Desk</h4>
                                <p class="text-xs text-paytrel-slate">Experiencing a delay? Submit your reference code directly to our <a href="{{ route('report-issue') }}" class="text-paytrel-evergreen font-semibold underline">Dispute Resolution Desk</a> for automated re-querying.</p>
                            </div>
                        </div>

                        <div class="p-4 bg-white rounded-2xl border border-paytrel-cloud flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-paytrel-successBg text-paytrel-evergreen flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-paytrel-navy">Zero Hidden Fee Guarantee</h4>
                                <p class="text-xs text-paytrel-slate">We show you the exact transfer charges and telecom discounts on screen before you enter your transaction PIN.</p>
                            </div>
                        </div>

                        <div class="p-4 bg-white rounded-2xl border border-paytrel-cloud flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-paytrel-successBg text-paytrel-evergreen flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-paytrel-navy">Bank-Grade Security Architecture</h4>
                                <p class="text-xs text-paytrel-slate">Read our detailed disclosure on encryption, fraud detection, and partner safeguarding in our <a href="{{ route('security') }}" class="text-paytrel-evergreen font-semibold underline">Security Policy</a>.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Verified Receipt Card -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-paytrel-cloud">
                    <div class="flex items-center justify-between pb-6 border-b border-paytrel-cloud">
                        <span class="text-xs font-bold text-paytrel-steel uppercase tracking-wider">Paytrel Transaction Receipt</span>
                        <span class="text-xs font-semibold px-2.5 py-1 bg-paytrel-successBg text-paytrel-evergreen rounded-full">Successful</span>
                    </div>
                    <div class="py-6 space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-paytrel-steel">Amount Sent</span>
                            <span class="text-2xl font-bold font-sora text-paytrel-navy">₦25,000.00</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-paytrel-steel">Recipient</span>
                            <span class="font-semibold text-paytrel-navy">Adebayo Oluwaseun</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-paytrel-steel">Destination</span>
                            <span class="font-semibold text-paytrel-navy">Access Bank • 0124891102</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-paytrel-steel">NIP Session Fee</span>
                            <span class="font-semibold text-paytrel-evergreen">₦0.00</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-paytrel-steel">Reference Number</span>
                            <span class="font-mono text-xs text-paytrel-slate">PT-8942-7721-990</span>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-paytrel-cloud text-center">
                        <span class="text-xs text-paytrel-steel">Settled via NIP Gateway in 2.1 seconds</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Accordion Preview -->
    <section class="py-20 sm:py-28 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-xs font-bold tracking-widest uppercase text-paytrel-evergreen">Answers</span>
                <h2 class="text-3xl sm:text-4xl font-bold font-sora tracking-tight text-paytrel-navy mt-2 mb-4">
                    Frequently asked questions
                </h2>
                <p class="text-base text-paytrel-slate">
                    Clear answers to everyday questions about Paytrel.
                </p>
            </div>

            <div class="space-y-4">
                <details class="bg-paytrel-mist rounded-2xl p-6 group cursor-pointer">
                    <summary class="font-semibold text-lg text-paytrel-navy flex items-center justify-between list-none">
                        <span>How fast do bank transfers deliver?</span>
                        <i data-lucide="plus" class="w-5 h-5 text-paytrel-evergreen group-open:rotate-45 transition transform"></i>
                    </summary>
                    <p class="mt-4 text-sm text-paytrel-slate leading-relaxed">
                        Transfers through Paytrel use direct NIP settlement pipelines, delivering money into the recipient's bank account in 2 to 10 seconds with instantaneous confirmation.
                    </p>
                </details>

                <details class="bg-paytrel-mist rounded-2xl p-6 group cursor-pointer">
                    <summary class="font-semibold text-lg text-paytrel-navy flex items-center justify-between list-none">
                        <span>Are there hidden charges?</span>
                        <i data-lucide="plus" class="w-5 h-5 text-paytrel-evergreen group-open:rotate-45 transition transform"></i>
                    </summary>
                    <p class="mt-4 text-sm text-paytrel-slate leading-relaxed">
                        None whatsoever. Every fee and tax is shown explicitly on your confirmation screen before you authorize any payment. What you see is what leaves your wallet.
                    </p>
                </details>

                <details class="bg-paytrel-mist rounded-2xl p-6 group cursor-pointer">
                    <summary class="font-semibold text-lg text-paytrel-navy flex items-center justify-between list-none">
                        <span>What happens if a bill payment or transfer hangs?</span>
                        <i data-lucide="plus" class="w-5 h-5 text-paytrel-evergreen group-open:rotate-45 transition transform"></i>
                    </summary>
                    <p class="mt-4 text-sm text-paytrel-slate leading-relaxed">
                        Paytrel features an automated reconciliation pipeline. If the destination bank switch fails to acknowledge receipt, the funds are automatically reversed to your wallet. You can also submit your transaction reference at our <a href="{{ route('report-issue') }}" class="text-paytrel-evergreen font-semibold underline">Dispute Resolution Desk</a>.
                    </p>
                </details>
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('faqs') }}" class="text-sm font-semibold text-paytrel-evergreen hover:underline">
                    View all frequently asked questions &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- Bottom App Download CTA Banner -->
    <section class="py-20 bg-paytrel-mint">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="text-3xl sm:text-4xl font-bold font-sora text-paytrel-navy tracking-tight">
                    Ready to take calm control of your everyday money?
                </h2>
                <p class="mt-2 text-base text-emerald-900">
                    Download Paytrel today for iOS and Android. Simple, fast, and transparent.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('download') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-semibold bg-paytrel-navy text-white hover:bg-paytrel-navy700 transition shadow-lg text-sm font-sora">
                    <i data-lucide="arrow-down-to-line" class="w-4 h-4"></i>
                    <span>Get the app</span>
                </a>
                <a href="{{ route('contact') }}" class="px-7 py-3.5 rounded-full font-semibold bg-white text-paytrel-navy hover:bg-paytrel-mist transition shadow-lg text-sm">
                    Contact Support
                </a>
            </div>
        </div>
    </section>
@endsection
