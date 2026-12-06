@extends('layouts.webapp')

@section('title', 'Change Password - LedgerPay')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.security') }}" class="hover:text-ledgerpay-navy">Security</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Password</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Change Account Password</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Ensure your account uses a secure, unique password.</p>
        </div>

        <a href="{{ route('app.settings.security') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mist transition shadow-sm">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-ledgerpay-steel"></i>
            <span>Back</span>
        </a>
    </div>

    @include('webapp.settings._nav')

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-ledgerpay-error text-sm font-medium">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8">
        <form method="POST" action="{{ route('app.settings.password') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Current Password</label>
                <input type="password" name="current_password" required placeholder="Enter current login password" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">New Password</label>
                <input type="password" name="password" required placeholder="Minimum 8 characters" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Confirm New Password</label>
                <input type="password" name="password_confirmation" required placeholder="Re-enter new password" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm">
            </div>

            <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud text-xs text-ledgerpay-steel space-y-1">
                <span class="font-bold text-ledgerpay-navy block mb-1">Password Requirements:</span>
                <div>• Minimum 8 characters long</div>
                <div>• Must contain letters and numbers</div>
                <div>• Avoid reusing passwords across external websites</div>
            </div>

            <div class="pt-4 border-t border-ledgerpay-cloud flex justify-end gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition shadow-sm">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
