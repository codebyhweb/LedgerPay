@extends('layouts.app')

@section('title', 'Privacy Policy — LedgerPay')
@section('meta_description', 'Learn how LedgerPay collects, uses, protects, and retains your personal and financial data in compliance with the Nigeria Data Protection Act (NDPA).')

@section('content')
    <section class="bg-ledgerpay-navy text-white py-16 border-b border-ledgerpay-navy700">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Legal & Regulatory</span>
            <h1 class="text-3xl sm:text-4xl font-bold font-sora tracking-tight mt-2 mb-3">
                LedgerPay Privacy Policy
            </h1>
            <p class="text-sm text-ledgerpay-fog">Last updated: November 2026 • Effective immediately</p>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-ledgerpay-slate text-sm sm:text-base leading-relaxed space-y-8">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">1. Introduction & Overview</h2>
                <p>
                    LedgerPay Technologies Ltd. ("LedgerPay", "we", "us", or "our") respects your personal privacy and is committed to protecting the personal data of our users, visitors, and customers. This Privacy Policy details how we collect, process, store, and safeguard your information when you access the LedgerPay website, mobile applications, APIs, and associated services.
                </p>
                <p class="mt-2">
                    We operate in compliance with the Nigeria Data Protection Act (NDPA), the Nigeria Data Protection Regulation (NDPR), and applicable regulatory standards.
                </p>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">2. Information We Collect</h2>
                <p>To provide reliable and compliant financial technology services, we collect:</p>
                <ul class="list-disc pl-6 space-y-2 mt-2">
                    <li><strong>Personal Identifiers:</strong> Legal full name, phone number, email address, residential address, date of birth, and government-issued identification numbers (such as Bank Verification Number (BVN) and National Identity Number (NIN)) solely for KYC compliance.</li>
                    <li><strong>Transaction Data:</strong> Amounts, dates, recipient names, bank accounts, billers, meter numbers, reference codes, and timestamps.</li>
                    <li><strong>Technical Device Telemetry:</strong> Device model, operating system version, unique device identifiers, IP address, and application performance metrics for fraud prevention.</li>
                    <li><strong>Biometric Data:</strong> We do not store your raw fingerprint or facial scan on our servers; biometric authentication is processed locally on your device hardware via secure enclaves.</li>
                </ul>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">3. How We Use Your Information</h2>
                <p>We process your data strictly for legitimate operational purposes:</p>
                <ul class="list-disc pl-6 space-y-2 mt-2">
                    <li>Creating, authenticating, and managing your LedgerPay Wallet and account profile.</li>
                    <li>Executing interbank transfers, bill payments, and airtime top-ups via authorized switching networks.</li>
                    <li>Fulfilling statutory Anti-Money Laundering (AML) and Counter-Terrorist Financing (CFT) obligations.</li>
                    <li>Preventing, detecting, and mitigating financial fraud, unauthorized access, and malicious activities.</li>
                    <li>Communicating critical service updates, transaction confirmations, and security notices.</li>
                </ul>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">4. Information Sharing & Third Parties</h2>
                <p>
                    <strong>We never sell, rent, or trade your personal data to marketing third parties.</strong> We only share information with:
                </p>
                <ul class="list-disc pl-6 space-y-2 mt-2">
                    <li><strong>Licensed Financial Institution Partners:</strong> Settlement banks and regulated NIP switches responsible for holding segregated customer deposits and clearing payments.</li>
                    <li><strong>Identity Verification Providers:</strong> Regulated identity matching verification providers (e.g. NIBSS) for statutory KYC validation.</li>
                    <li><strong>Law Enforcement & Regulators:</strong> Where required by valid subpoenas, court orders, or applicable Nigerian statutes.</li>
                </ul>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">5. Data Retention & Security Standards</h2>
                <p>
                    All personal and financial records are encrypted both in transit (TLS 1.3) and at rest (AES-256). We retain transaction records for a minimum duration mandated by Nigerian financial recordkeeping regulations, after which data is safely purged or anonymized.
                </p>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">6. Your Data Rights</h2>
                <p>Under the NDPA, you have the right to request access to your personal data, rectify inaccuracies, request deletion (subject to statutory financial retention limits), or object to certain non-essential processing by writing to our Data Protection Officer at <strong>privacy@ledgerpay.example</strong>.</p>
            </div>
        </div>
    </section>
@endsection
