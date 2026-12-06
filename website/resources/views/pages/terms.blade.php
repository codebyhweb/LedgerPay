@extends('layouts.app')

@section('title', 'Terms & Conditions — LedgerPay')
@section('meta_description', 'Terms and conditions governing the use of LedgerPay applications, wallet services, and digital financial tools.')

@section('content')
    <section class="bg-ledgerpay-navy text-white py-16 border-b border-ledgerpay-navy700">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Legal Agreement</span>
            <h1 class="text-3xl sm:text-4xl font-bold font-sora tracking-tight mt-2 mb-3">
                Terms and Conditions
            </h1>
            <p class="text-sm text-ledgerpay-fog">Last updated: November 2026 • Please read carefully before using LedgerPay</p>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-ledgerpay-slate text-sm sm:text-base leading-relaxed space-y-8">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">1. Agreement to Terms</h2>
                <p>
                    These Terms and Conditions constitute a legally binding agreement between you and LedgerPay Technologies Ltd. ("LedgerPay", "we", "us"). By registering for, downloading, accessing, or using our services, you confirm that you have read, understood, and agreed to be bound by these terms. If you do not agree, you must immediately discontinue use of all LedgerPay applications.
                </p>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">2. Eligibility & Account Creation</h2>
                <p>To be eligible to open a LedgerPay account, you must:</p>
                <ul class="list-disc pl-6 space-y-2 mt-2">
                    <li>Be at least 18 years of age and possess full legal capacity under Nigerian law.</li>
                    <li>Provide a valid Nigerian mobile phone number registered in your legal name.</li>
                    <li>Submit accurate, truthful, and verifiable identification information (such as BVN or NIN) for KYC tiering.</li>
                    <li>Maintain only one active individual LedgerPay account.</li>
                </ul>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">3. Account Security & User Responsibilities</h2>
                <p>
                    You are solely responsible for preserving the confidentiality of your mobile login credentials, PIN, passwords, and biometric access. Any transaction executed using your valid PIN or biometric authorization shall be treated as authorized by you. If you suspect your account has been accessed without authorization, you must notify LedgerPay immediately.
                </p>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">4. Authorizations, Fees & Payments</h2>
                <p>
                    Transfers across the NIP banking switch and utility bill payments are processed in real time. Once an instruction is authenticated by your PIN, it is irrevocably transmitted for settlement. LedgerPay displays all applicable fees on the confirmation screen prior to execution. You agree to bear the statutory electronic transfer levies, processing fees, and taxes applicable under Nigerian law.
                </p>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">5. Prohibited Activities</h2>
                <p>You agree not to use LedgerPay services for any unlawful activities, including but not limited to money laundering, terrorism financing, fraudulent schemes, unauthorized merchant card processing, gambling violations, or circumventing regulatory currency controls.</p>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-bold font-sora text-ledgerpay-navy mb-3">6. Dispute Resolution & Governing Law</h2>
                <p>
                    These terms shall be governed by and construed in accordance with the laws of the Federal Republic of Nigeria. In the event of any controversy or dispute, the parties agree to first seek amicable settlement through LedgerPay's internal Dispute Resolution Desk before resorting to formal arbitration in Lagos State, Nigeria.
                </p>
            </div>
        </div>
    </section>
@endsection
