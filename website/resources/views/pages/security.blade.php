@extends('layouts.app')

@section('title', 'Security Architecture & Account Protection — LedgerPay')
@section('meta_description', 'How LedgerPay secures your everyday finances: AES-256 encryption, biometric multi-factor authentication, proactive fraud detection, and partner safeguarding.')

@section('content')
    <!-- Header -->
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Trust & Safety</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    Bank-grade security architecture designed for complete peace of mind.
                </h1>
                <p class="text-lg text-ledgerpay-fog leading-relaxed">
                    At LedgerPay, security is not an afterthought—it is the foundational premise upon which our entire system is engineered.
                </p>
            </div>
        </div>
    </section>

    <!-- Core Security Pillars -->
    <section class="py-20 sm:py-24 bg-white border-b border-ledgerpay-cloud">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Pillar 1 -->
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center mb-6">
                        <i data-lucide="lock" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-3">256-Bit Encryption</h3>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        All network communications between the mobile application, web services, and banking gateways are strictly protected with TLS 1.3 and AES-256 cryptographic standards.
                    </p>
                </div>

                <!-- Pillar 2 -->
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center mb-6">
                        <i data-lucide="fingerprint" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-3">Biometrics & PIN</h3>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        Every transaction requires hardware-level biometric authentication (Fingerprint / Face ID) or your confidential encrypted 4-digit transaction PIN.
                    </p>
                </div>

                <!-- Pillar 3 -->
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center mb-6">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-3">Automated Fraud Engine</h3>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        Continuous behavioral and velocity monitoring detects anomalous login patterns, sudden geographic changes, or suspicious fund transfers in real time.
                    </p>
                </div>

                <!-- Pillar 4 -->
                <div class="p-8 rounded-3xl bg-ledgerpay-mist border border-ledgerpay-cloud">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center mb-6">
                        <i data-lucide="zap" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold font-sora text-ledgerpay-navy mb-3">Session Defense</h3>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        Automated idle timeouts, single active mobile device enforcement, and instant push alerts ensure unauthorized third parties cannot access your session.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Best Practices for Customers -->
    <section class="py-20 sm:py-24 bg-ledgerpay-mist">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen">Customer Protection Tips</span>
                <h2 class="text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-2 mb-4">
                    How you can keep your LedgerPay account safe
                </h2>
                <p class="text-base text-ledgerpay-slate">
                    Security is a shared responsibility. Please remember these fundamental safety guidelines:
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 bg-white rounded-2xl border border-ledgerpay-cloud">
                    <h4 class="font-bold text-ledgerpay-navy text-base mb-2">Never share your PIN or OTP</h4>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        LedgerPay employees, support representatives, or agents will <strong>NEVER</strong> ask you for your transaction PIN, password, or one-time SMS verification code under any circumstances.
                    </p>
                </div>

                <div class="p-6 bg-white rounded-2xl border border-ledgerpay-cloud">
                    <h4 class="font-bold text-ledgerpay-navy text-base mb-2">Verify our official communication channels</h4>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        Only communicate through verified email addresses ending with <strong>@ledgerpay.example</strong> and official verified social media handles listed on our website.
                    </p>
                </div>

                <div class="p-6 bg-white rounded-2xl border border-ledgerpay-cloud">
                    <h4 class="font-bold text-ledgerpay-navy text-base mb-2">Lock your account immediately if compromised</h4>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        If your mobile device is lost or stolen, immediately reach out to our emergency support desk or use our self-service account freeze mechanism.
                    </p>
                </div>

                <div class="p-6 bg-white rounded-2xl border border-ledgerpay-cloud">
                    <h4 class="font-bold text-ledgerpay-navy text-base mb-2">Keep your mobile operating system updated</h4>
                    <p class="text-sm text-ledgerpay-slate leading-relaxed">
                        Ensure your iOS or Android device is updated with the latest manufacturer security patches and avoid using jailbroken or rooted devices.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
