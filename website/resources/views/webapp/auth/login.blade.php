@extends('layouts.auth')

@section('title', 'Log In to Your Account — LedgerPay')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Welcome back
            </h1>
            <p class="text-sm text-ledgerpay-slate mt-1.5">
                Log in to your LedgerPay account to manage your money.
            </p>
        </div>

        <form action="{{ route('app.login.submit') }}" method="POST" class="space-y-4" x-data="{ showPass: false }">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Phone number or email *</label>
                <div class="relative">
                    <i data-lucide="user" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input type="text" name="login" value="{{ old('login') }}" required autofocus placeholder="0803 555 0142 or name@example.com" class="w-full pl-10 pr-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy">Password *</label>
                    <a href="{{ route('app.forgot-password') }}" class="text-xs font-semibold text-ledgerpay-evergreen hover:underline">
                        Forgot password?
                    </a>
                </div>
                <div class="relative">
                    <i data-lucide="lock" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input :type="showPass ? 'text' : 'password'" name="password" required placeholder="Enter your password" class="w-full pl-10 pr-11 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    <button type="button" @click="showPass = !showPass" class="absolute right-3.5 top-3 text-ledgerpay-steel hover:text-ledgerpay-navy" aria-label="Toggle password visibility">
                        <i :data-lucide="showPass ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2 text-xs text-ledgerpay-slate cursor-pointer">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="rounded text-ledgerpay-evergreen focus:ring-ledgerpay-evergreen border-ledgerpay-fog">
                    <span>Remember this browser for 30 days</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md flex items-center justify-center gap-2 mt-2">
                <span>Log in to LedgerPay</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <div class="text-center text-xs text-ledgerpay-slate pt-2">
            New to LedgerPay?
            <a href="{{ route('app.register') }}" class="font-bold text-ledgerpay-evergreen hover:underline ml-1">Create an account</a>
        </div>
    </div>
@endsection
