@extends('layouts.auth')

@section('title', 'Forgot Your Password? — LedgerPay')

@section('content')
    <div class="space-y-6">
        <div>
            <a href="{{ route('app.login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ledgerpay-evergreen hover:underline mb-3">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Back to login</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Reset your password
            </h1>
            <p class="text-sm text-ledgerpay-slate mt-1.5">
                Enter your registered email address and we will generate a secure recovery link.
            </p>
        </div>

        <form action="{{ route('app.forgot-password.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Registered Email *</label>
                <div class="relative">
                    <i data-lucide="mail" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com" class="w-full pl-10 pr-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md flex items-center justify-center gap-2 mt-2">
                <span>Send Password Reset Link</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <!-- Help box -->
        <div class="p-4 rounded-2xl bg-white border border-ledgerpay-cloud text-xs text-ledgerpay-slate space-y-1.5 mt-2">
            <div class="font-bold text-ledgerpay-navy flex items-center gap-1.5">
                <i data-lucide="help-circle" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>Don't have access to this email?</span>
            </div>
            <p class="leading-relaxed">
                Reach out to our dedicated identity verification desk at <a href="mailto:support@ledgerpay.example" class="text-ledgerpay-evergreen font-semibold underline">support@ledgerpay.example</a> with your phone number and BVN reference.
            </p>
        </div>
    </div>
@endsection
