@extends('layouts.app')

@section('title', 'Frequently Asked Questions (FAQs) — LedgerPay')
@section('meta_description', 'Everything you need to know about LedgerPay: creating an account, funding, bank transfer charges, electricity tokens, and dispute resolution.')

@section('content')
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Common Questions</span>
            <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                Frequently Asked Questions
            </h1>
            <p class="text-base sm:text-lg text-ledgerpay-fog max-w-2xl mx-auto">
                Direct, transparent answers to questions about your wallet, transfers, and utility recharges.
            </p>
        </div>
    </section>

    <section class="py-20 sm:py-24 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- Category 1: Account & Verification -->
            <div>
                <h2 class="text-xl font-bold font-sora text-ledgerpay-navy mb-4 flex items-center gap-2">
                    <i data-lucide="user-check" class="w-5 h-5 text-ledgerpay-evergreen"></i>
                    <span>Account & Verification</span>
                </h2>
                <div class="space-y-4">
                    <details class="bg-ledgerpay-mist rounded-2xl p-6 group cursor-pointer">
                        <summary class="font-semibold text-base text-ledgerpay-navy flex items-center justify-between list-none">
                            What do I need to create a LedgerPay account?
                            <span class="text-ledgerpay-evergreen group-open:rotate-45 transition transform text-2xl font-light">+</span>
                        </summary>
                        <p class="mt-4 text-sm text-ledgerpay-slate leading-relaxed">
                            To create a Tier-1 LedgerPay account, you only need your legal full name, your active Nigerian phone number, and a secure 4-digit transaction PIN. To unlock higher daily limits (Tier 2 & 3), we require Bank Verification Number (BVN) and National Identity Number (NIN) verification.
                        </p>
                    </details>

                    <details class="bg-ledgerpay-mist rounded-2xl p-6 group cursor-pointer">
                        <summary class="font-semibold text-base text-ledgerpay-navy flex items-center justify-between list-none">
                            Why does LedgerPay require my BVN or NIN?
                            <span class="text-ledgerpay-evergreen group-open:rotate-45 transition transform text-2xl font-light">+</span>
                        </summary>
                        <p class="mt-4 text-sm text-ledgerpay-slate leading-relaxed">
                            Central Bank of Nigeria (CBN) regulations mandate that all digital wallets verify the identity of account holders to prevent financial fraud and identity theft. Your BVN does NOT give LedgerPay access to your bank accounts or balance. It simply verifies that your legal identity matches your phone number.
                        </p>
                    </details>
                </div>
            </div>

            <!-- Category 2: Wallet & Transfers -->
            <div>
                <h2 class="text-xl font-bold font-sora text-ledgerpay-navy mb-4 flex items-center gap-2">
                    <i data-lucide="wallet" class="w-5 h-5 text-ledgerpay-evergreen"></i>
                    <span>Wallet & Bank Transfers</span>
                </h2>
                <div class="space-y-4">
                    <details class="bg-ledgerpay-mist rounded-2xl p-6 group cursor-pointer">
                        <summary class="font-semibold text-base text-ledgerpay-navy flex items-center justify-between list-none">
                            How do I fund my LedgerPay wallet?
                            <span class="text-ledgerpay-evergreen group-open:rotate-45 transition transform text-2xl font-light">+</span>
                        </summary>
                        <p class="mt-4 text-sm text-ledgerpay-slate leading-relaxed">
                            When your account is created, you are assigned a dedicated 10-digit virtual account number. Open any Nigerian bank mobile app (GTBank, Access, Zenith, Kuda, etc.) and transfer money to that account number. Funds reflect immediately in your LedgerPay balance.
                        </p>
                    </details>

                    <details class="bg-ledgerpay-mist rounded-2xl p-6 group cursor-pointer">
                        <summary class="font-semibold text-base text-ledgerpay-navy flex items-center justify-between list-none">
                            What are the transfer fees to other banks?
                            <span class="text-ledgerpay-evergreen group-open:rotate-45 transition transform text-2xl font-light">+</span>
                        </summary>
                        <p class="mt-4 text-sm text-ledgerpay-slate leading-relaxed">
                            We charge a flat ₦10 for transfers below ₦5,000; ₦25 for transfers between ₦5,001 and ₦50,000; and ₦50 for transfers above ₦50,000. Electronic Money Transfer Levy (₦50) applies only to deposits above ₦10,000 as legally mandated by the Federal Government.
                        </p>
                    </details>

                    <details class="bg-ledgerpay-mist rounded-2xl p-6 group cursor-pointer">
                        <summary class="font-semibold text-base text-ledgerpay-navy flex items-center justify-between list-none">
                            What happens if my money is debited but the recipient didn't get it?
                            <span class="text-ledgerpay-evergreen group-open:rotate-45 transition transform text-2xl font-light">+</span>
                        </summary>
                        <p class="mt-4 text-sm text-ledgerpay-slate leading-relaxed">
                            If the recipient bank's switch fails to acknowledge credit within 30 seconds, our automated recovery engine initiates an immediate reversal back to your wallet. If you still have concerns, submit your transaction reference at our <a href="{{ route('report-issue') }}" class="text-ledgerpay-evergreen font-bold underline">Dispute Resolution Desk</a>.
                        </p>
                    </details>
                </div>
            </div>

            <!-- Category 3: Bills, Electricity & Power -->
            <div>
                <h2 class="text-xl font-bold font-sora text-ledgerpay-navy mb-4 flex items-center gap-2">
                    <i data-lucide="receipt" class="w-5 h-5 text-ledgerpay-evergreen"></i>
                    <span>Everyday Bill Payments</span>
                </h2>
                <div class="space-y-4">
                    <details class="bg-ledgerpay-mist rounded-2xl p-6 group cursor-pointer">
                        <summary class="font-semibold text-base text-ledgerpay-navy flex items-center justify-between list-none">
                            How do I get my electricity meter token after paying?
                            <span class="text-ledgerpay-evergreen group-open:rotate-45 transition transform text-2xl font-light">+</span>
                        </summary>
                        <p class="mt-4 text-sm text-ledgerpay-slate leading-relaxed">
                            Your 20-digit token is generated instantly upon confirmation and displayed directly on your screen with a one-tap copy button. We also deliver it via SMS and permanently save it inside your transaction receipt history.
                        </p>
                    </details>

                    <details class="bg-ledgerpay-mist rounded-2xl p-6 group cursor-pointer">
                        <summary class="font-semibold text-base text-ledgerpay-navy flex items-center justify-between list-none">
                            How long does cable TV (DStv/GOtv) take to reconnect?
                            <span class="text-ledgerpay-evergreen group-open:rotate-45 transition transform text-2xl font-light">+</span>
                        </summary>
                        <p class="mt-4 text-sm text-ledgerpay-slate leading-relaxed">
                            If your decoder is powered on while making payment, reactivation typically occurs within 2 to 5 minutes. If it does not clear, you can use our self-service reset tool within the app.
                        </p>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection
