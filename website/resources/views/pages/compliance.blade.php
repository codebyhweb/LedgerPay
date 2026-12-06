@extends('layouts.app')

@section('title', 'Compliance & Legal Disclosures — LedgerPay')
@section('meta_description', 'Regulatory status, legal entity details, licensing transparency, and partner disclosures for LedgerPay Technologies Ltd.')

@section('content')
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Governance & Compliance</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    Compliance & Legal Disclosures
                </h1>
                <p class="text-lg text-ledgerpay-fog leading-relaxed">
                    We believe transparency is the foundation of trust. Here are our corporate registrations, regulatory operational models, and partner disclosures.
                </p>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-24 bg-white border-b border-ledgerpay-cloud">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- 1. Legal Entity -->
            <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center shrink-0">
                        <i data-lucide="building-2" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">1. Corporate Entity Registration</h3>
                </div>
                <p class="text-sm text-ledgerpay-slate leading-relaxed">
                    LedgerPay is developed and operated by <strong>LedgerPay Technologies Ltd.</strong>, a private company duly registered under the Companies and Allied Matters Act (CAMA) with the Corporate Affairs Commission (CAC) of the Federal Republic of Nigeria.
                </p>
            </div>

            <!-- 2. Operational Model & Financial Partner Disclosure -->
            <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center shrink-0">
                        <i data-lucide="handshake" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">2. Financial Services & Settlement Architecture</h3>
                </div>
                <div class="text-sm text-ledgerpay-slate leading-relaxed space-y-3">
                    <p>
                        LedgerPay operates as a digital financial technology platform. All core banking infrastructure, deposit-taking, interbank settlement clearing, and custodial fund safeguarding are executed in partnership with duly licensed commercial banks, mobile money operators, and authorized payment switching partners.
                    </p>
                    <div class="p-4 bg-white rounded-xl border border-ledgerpay-fog text-xs space-y-2">
                        <strong class="text-ledgerpay-navy block">Explicit Regulatory Disclosure:</strong>
                        <p class="text-ledgerpay-slate">
                            LedgerPay does not represent itself as an independent deposit-taking commercial bank. Customer wallet deposits and virtual account numbers are maintained in dedicated trust and settlement accounts with our regulated financial institution partners in compliance with guidelines issued by the Central Bank of Nigeria (CBN).
                        </p>
                    </div>
                </div>
            </div>

            <!-- 3. AML / CFT Compliance -->
            <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center shrink-0">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">3. Anti-Money Laundering & KYC Compliance</h3>
                </div>
                <p class="text-sm text-ledgerpay-slate leading-relaxed">
                    We strictly implement the Anti-Money Laundering (AML), Combating the Financing of Terrorism (CFT), and Know Your Customer (KYC) requirements established by the Nigerian Financial Intelligence Unit (NFIU) and regulatory authorities. All transactions are screened for suspicious velocity, sanctions matchings, and anomalous patterns.
                </p>
            </div>

            <!-- 4. Data Protection Compliance -->
            <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center shrink-0">
                        <i data-lucide="file-check-2" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy">4. Nigeria Data Protection Act (NDPA)</h3>
                </div>
                <p class="text-sm text-ledgerpay-slate leading-relaxed">
                    LedgerPay adheres to the data privacy and security principles laid down in the Nigeria Data Protection Act (NDPA) and NDPR guidelines. We appoint a certified Data Protection Officer and subject our infrastructure to routine privacy compliance audits.
                </p>
            </div>
        </div>
    </section>
@endsection
