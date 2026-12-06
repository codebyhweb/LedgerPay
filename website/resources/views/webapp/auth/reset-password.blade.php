@extends('layouts.auth')

@section('title', 'Set a New Password — LedgerPay')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Create new password
            </h1>
            <p class="text-sm text-ledgerpay-slate mt-1.5">
                Ensure your new password is at least 8 characters long and different from previous passwords.
            </p>
        </div>

        <form action="{{ route('app.reset-password.submit') }}" method="POST" class="space-y-4" x-data="{ showPass: false, showConfirm: false }">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Email Address *</label>
                <div class="relative">
                    <i data-lucide="mail" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required class="w-full pl-10 pr-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">New Password *</label>
                <div class="relative">
                    <i data-lucide="lock" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input :type="showPass ? 'text' : 'password'" name="password" required autofocus placeholder="New password" class="w-full pl-10 pr-11 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    <button type="button" @click="showPass = !showPass" class="absolute right-3.5 top-3 text-ledgerpay-steel hover:text-ledgerpay-navy" aria-label="Toggle password visibility">
                        <i :data-lucide="showPass ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Confirm New Password *</label>
                <div class="relative">
                    <i data-lucide="lock" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required placeholder="Re-type new password" class="w-full pl-10 pr-11 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3.5 top-3 text-ledgerpay-steel hover:text-ledgerpay-navy" aria-label="Toggle confirm password visibility">
                        <i :data-lucide="showConfirm ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md flex items-center justify-center gap-2 mt-2">
                <span>Save New Password & Log In</span>
                <i data-lucide="check" class="w-4 h-4"></i>
            </button>
        </form>
    </div>
@endsection
