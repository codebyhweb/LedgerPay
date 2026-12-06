@extends('layouts.app')

@section('title', 'About Us — LedgerPay')
@section('meta_description', 'Our mission, story, and values: building the most transparent, calm, and reliable financial companion for everyday Nigerians.')

@section('content')
    <!-- Hero Header -->
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Who We Are</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    Building the financial companion we always wished existed in Nigeria.
                </h1>
                <p class="text-lg text-ledgerpay-fog leading-relaxed">
                    LedgerPay was founded on a simple truth: managing everyday money should bring clarity and calm, not anxiety. Every naira you earn and spend belongs to you, and you deserve complete transparency over every transaction.
                </p>
            </div>
        </div>
    </section>

    <!-- Why LedgerPay Was Created -->
    <section class="py-20 sm:py-24 bg-white border-b border-ledgerpay-cloud">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Our Story</span>
                    <h2 class="text-3xl sm:text-4xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-2 mb-6">
                        Why LedgerPay was created
                    </h2>
                    <div class="space-y-4 text-base text-ledgerpay-slate leading-relaxed">
                        <p>
                            Like millions of Nigerians, our team experienced the everyday frustration of financial apps that fail when you need them most: delayed NIP credit alerts while standing at a checkout counter, electricity tokens that take hours to arrive after payment, and opaque fees deducted without explanation.
                        </p>
                        <p>
                            We realized the problem was not just technological; it was philosophical. Most financial platforms were designed around institutional convenience rather than user peace of mind.
                        </p>
                        <p>
                            We built LedgerPay from first principles: direct settlement pathways, real-time cryptographic transaction receipts, plain-language fee transparency, and an unwavering commitment to responsive customer support.
                        </p>
                    </div>
                </div>

                <div class="bg-ledgerpay-mist p-8 sm:p-10 rounded-3xl border border-ledgerpay-cloud">
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-6">Our Operating North Stars</h3>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <span class="w-10 h-10 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold text-sm shrink-0">01</span>
                            <div>
                                <h4 class="font-bold text-ledgerpay-navy text-base">Pay it.</h4>
                                <p class="text-sm text-ledgerpay-slate mt-1">Transfers, airtime, data, power, and TV in a few clear taps. Fees and status shown before and after every single transaction.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <span class="w-10 h-10 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold text-sm shrink-0">02</span>
                            <div>
                                <h4 class="font-bold text-ledgerpay-navy text-base">Plan it.</h4>
                                <p class="text-sm text-ledgerpay-slate mt-1">A readable spending history and real-time cashflow view, eliminating the guesswork from daily budgeting.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <span class="w-10 h-10 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold text-sm shrink-0">03</span>
                            <div>
                                <h4 class="font-bold text-ledgerpay-navy text-base">Keep it.</h4>
                                <p class="text-sm text-ledgerpay-slate mt-1">Verified onboarding, plain-language security, and receipts for everything. Trust earned through transparency, never slogans.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-20 sm:py-24 bg-ledgerpay-mist">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 sm:p-10 rounded-3xl border border-ledgerpay-cloud">
                    <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Our Mission</span>
                    <h3 class="text-2xl font-bold font-sora text-ledgerpay-navy mt-2 mb-4">Making everyday money feel calm and completely in your control</h3>
                    <p class="text-base text-ledgerpay-slate leading-relaxed">
                        To empower everyday Africans with transparent, reliable, and accessible financial tools that eliminate anxiety, streamline daily commerce, and safeguard personal wealth.
                    </p>
                </div>

                <div class="bg-white p-8 sm:p-10 rounded-3xl border border-ledgerpay-cloud">
                    <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Our Vision</span>
                    <h3 class="text-2xl font-bold font-sora text-ledgerpay-navy mt-2 mb-4">The standard for transparent digital finance across the continent</h3>
                    <p class="text-base text-ledgerpay-slate leading-relaxed">
                        A future where financial services operate with complete transparency, instantaneous reliability, and human-first customer protection.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="py-20 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-16">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">What Guides Us</span>
                <h2 class="text-3xl sm:text-4xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-2 mb-4">
                    Our core values
                </h2>
                <p class="text-base text-ledgerpay-slate">
                    These principles govern every product decision, line of code, and customer interaction.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-6 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold mb-4">01</div>
                    <h4 class="font-bold text-lg text-ledgerpay-navy mb-2 font-sora">Radical Transparency</h4>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        No asterisk fees, no obscured rates. We tell you exactly what every service costs before you tap confirm.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold mb-4">02</div>
                    <h4 class="font-bold text-lg text-ledgerpay-navy mb-2 font-sora">Calm by Design</h4>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        Financial software should reduce cognitive load. We eliminate clutter, banners, and unnecessary notifications.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold mb-4">03</div>
                    <h4 class="font-bold text-lg text-ledgerpay-navy mb-2 font-sora">Defense in Depth</h4>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        Security is built into the architecture—from biometric locks to real-time automated fraud detection.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold mb-4">04</div>
                    <h4 class="font-bold text-lg text-ledgerpay-navy mb-2 font-sora">Accountability</h4>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        When transactions fail, we take ownership immediately with transparent resolution timelines and instant refunds.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Contact Banner -->
    <section class="py-16 bg-ledgerpay-navy text-white border-t border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h3 class="text-2xl font-bold font-sora">Have questions about our company or vision?</h3>
                <p class="text-sm text-ledgerpay-fog mt-1">Our executive and partnership desk is open to dialogue.</p>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-full text-sm font-semibold bg-ledgerpay-mint text-ledgerpay-navy hover:bg-emerald-200 transition font-sora">
                    Contact Us
                </a>
                <a href="{{ route('partnerships') }}" class="px-6 py-3 rounded-full text-sm font-semibold border border-ledgerpay-slate text-white hover:border-ledgerpay-mint transition">
                    Partnership Enquiries
                </a>
            </div>
        </div>
    </section>
@endsection
