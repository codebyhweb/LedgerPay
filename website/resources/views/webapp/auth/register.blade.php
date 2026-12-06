@extends('layouts.auth')

@section('title', 'Create Your Account — Sign Up')

@section('content')
    <div class="space-y-6">
        <!-- Step Progress Indicator -->
        <div class="flex gap-2">
            <span class="flex-1 h-1.5 bg-ledgerpay-navy rounded-full"></span>
            <span class="flex-1 h-1.5 bg-ledgerpay-cloud rounded-full"></span>
            <span class="flex-1 h-1.5 bg-ledgerpay-cloud rounded-full"></span>
        </div>

        <div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Create your account
            </h1>
            <p class="text-sm text-ledgerpay-slate mt-1.5">
                Sign up with your email to get started. You will set up your name and phone during onboarding.
            </p>
        </div>

        <form action="{{ route('app.register.submit') }}" method="POST" class="space-y-4" x-data="{ showPass: false, showConfirm: false }">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Email Address *</label>
                <div class="relative">
                    <i data-lucide="mail" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com" class="w-full pl-10 pr-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Create Password *</label>
                <div class="relative">
                    <i data-lucide="lock" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input :type="showPass ? 'text' : 'password'" name="password" required placeholder="At least 8 characters" class="w-full pl-10 pr-11 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    <button type="button" @click="showPass = !showPass" class="absolute right-3.5 top-3 text-ledgerpay-steel hover:text-ledgerpay-navy" aria-label="Toggle password visibility">
                        <i :data-lucide="showPass ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                    </button>
                </div>
                <div class="text-xs text-ledgerpay-steel mt-1.5 flex items-center gap-1.5">
                    <i data-lucide="check" class="w-3.5 h-3.5 text-ledgerpay-evergreen"></i>
                    <span>Minimum 8 characters with numbers or symbols</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Confirm Password *</label>
                <div class="relative">
                    <i data-lucide="lock" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required placeholder="Re-enter password" class="w-full pl-10 pr-11 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3.5 top-3 text-ledgerpay-steel hover:text-ledgerpay-navy" aria-label="Toggle confirm password visibility">
                        <i :data-lucide="showConfirm ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- Acceptance of Terms -->
            <div class="pt-1.5">
                <label class="flex items-start gap-2.5 text-xs text-ledgerpay-slate cursor-pointer">
                    <input type="checkbox" name="terms" value="1" required {{ old('terms') ? 'checked' : '' }} class="mt-0.5 rounded text-ledgerpay-evergreen focus:ring-ledgerpay-evergreen border-ledgerpay-fog">
                    <span class="leading-relaxed">
                        I agree to the <a href="{{ route('terms') }}" target="_blank" class="text-ledgerpay-evergreen font-semibold underline">Terms of Use</a> and acknowledge the <a href="{{ route('privacy') }}" target="_blank" class="text-ledgerpay-evergreen font-semibold underline">Privacy Policy</a>.
                    </span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md flex items-center justify-center gap-2 mt-2">
                <span>Continue</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <div class="text-center text-xs text-ledgerpay-slate pt-1">
            Already have a LedgerPay account?
            <a href="{{ route('app.login') }}" class="font-bold text-ledgerpay-evergreen hover:underline ml-1">Log in here</a>
        </div>
    </div>
@endsection
