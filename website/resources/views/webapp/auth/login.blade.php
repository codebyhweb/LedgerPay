@extends('layouts.auth')

@section('title', 'Log In to Your Account — Paytrel')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
                Welcome back
            </h1>
            <p class="text-sm text-paytrel-slate mt-1.5">
                Log in to your Paytrel account to manage your money.
            </p>
        </div>

        <form action="{{ route('app.login.submit') }}" method="POST" class="space-y-4" x-data="{ showPass: false }">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Phone number or email *</label>
                <div class="relative">
                    <i data-lucide="user" class="w-4 h-4 text-paytrel-steel absolute left-3.5 top-3.5"></i>
                    <input type="text" name="login" value="{{ old('login') }}" required autofocus placeholder="0803 555 0142 or name@example.com" class="w-full pl-10 pr-4 py-3 bg-white border border-paytrel-fog rounded-xl text-[15px] text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy">Password *</label>
                    <a href="{{ route('app.forgot-password') }}" class="text-xs font-semibold text-paytrel-evergreen hover:underline">
                        Forgot password?
                    </a>
                </div>
                <div class="relative">
                    <i data-lucide="lock" class="w-4 h-4 text-paytrel-steel absolute left-3.5 top-3.5"></i>
                    <input :type="showPass ? 'text' : 'password'" name="password" required placeholder="Enter your password" class="w-full pl-10 pr-11 py-3 bg-white border border-paytrel-fog rounded-xl text-[15px] text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                    <button type="button" @click="showPass = !showPass" class="absolute right-3.5 top-3 text-paytrel-steel hover:text-paytrel-navy" aria-label="Toggle password visibility">
                        <i :data-lucide="showPass ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2 text-xs text-paytrel-slate cursor-pointer">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="rounded text-paytrel-evergreen focus:ring-paytrel-evergreen border-paytrel-fog">
                    <span>Remember this browser for 30 days</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 bg-paytrel-navy text-white rounded-full font-bold text-sm hover:bg-paytrel-navy700 transition font-sora shadow-md flex items-center justify-center gap-2 mt-2">
                <span>Log in to Paytrel</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <div class="text-center text-xs text-paytrel-slate pt-2">
            New to Paytrel?
            <a href="{{ route('app.register') }}" class="font-bold text-paytrel-evergreen hover:underline ml-1">Create an account</a>
        </div>
    </div>
@endsection
