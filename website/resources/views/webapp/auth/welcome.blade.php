@extends('layouts.auth')

@section('title', 'Welcome to LedgerPay — Everyday Money, Made Calm')

@section('content')
    <div class="space-y-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">LedgerPay Customer Web Portal</span>
            <h1 class="text-3xl sm:text-4xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-2 mb-3">
                Everyday money, made calm.
            </h1>
            <p class="text-sm text-ledgerpay-slate leading-relaxed">
                Log in to your verified wallet or create a new account in under 2 minutes. Experience instant bank transfers and zero-delay bill vending.
            </p>
        </div>

        <!-- Quick Value Highlights -->
        <div class="space-y-3 pt-2">
            <div class="p-4 rounded-2xl bg-white border border-ledgerpay-cloud flex items-center gap-3.5 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center shrink-0">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="font-bold text-sm text-ledgerpay-navy">Dedicated Virtual Account</div>
                    <div class="text-xs text-ledgerpay-steel">Instant NIP settlement from any Nigerian bank</div>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-white border border-ledgerpay-cloud flex items-center gap-3.5 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center shrink-0">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="font-bold text-sm text-ledgerpay-navy">Zero-Anxiety Bill Payments</div>
                    <div class="text-xs text-ledgerpay-steel">Instant electricity tokens and mobile data top-ups</div>
                </div>
            </div>
        </div>

        <!-- Primary Action CTAs -->
        <div class="pt-4 space-y-3">
            <a href="{{ route('app.login') }}" class="w-full flex items-center justify-center gap-2 py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md">
                <span>Log In to Your Account</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>

            <a href="{{ route('app.register') }}" class="w-full flex items-center justify-center gap-2 py-3.5 bg-white text-ledgerpay-navy border-2 border-ledgerpay-navy rounded-full font-bold text-sm hover:bg-ledgerpay-mist transition font-sora">
                <span>Create a Free Account</span>
            </a>
        </div>

        <!-- Security Pill -->
        <div class="pt-2 flex items-center justify-center gap-2 text-xs text-ledgerpay-steel">
            <i data-lucide="shield-check" class="w-4 h-4 text-ledgerpay-evergreen"></i>
            <span>Bank-grade 256-bit encryption & biometric session defense</span>
        </div>
    </div>
@endsection
