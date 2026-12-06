@extends('layouts.webapp')

@section('title', 'Security Settings - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.profile') }}" class="hover:text-ledgerpay-navy">Settings</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Security Hub</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Security & Authorization</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Manage authentication protocols, transaction PIN, two-factor verification and login sessions.</p>
        </div>
    </div>

    @include('webapp.settings._nav')

    @if(session('success'))
        <div class="p-4 rounded-xl bg-ledgerpay-mint/30 border border-ledgerpay-evergreen/30 text-ledgerpay-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-ledgerpay-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Security Options Grid (Page 101: Security Settings) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- 102. Password Card -->
        <div class="bg-white rounded-3xl border border-ledgerpay-fog p-6 shadow-sm flex flex-col justify-between hover:border-ledgerpay-evergreen/40 transition">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy shrink-0">
                    <i data-lucide="key" class="w-6 h-6 text-ledgerpay-evergreen"></i>
                </div>
                <div>
                    <h3 class="font-bold text-base font-sora text-ledgerpay-navy">Account Password</h3>
                    <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">
                        Update your master login password. Requires 8+ alphanumeric characters.
                    </p>
                    <div class="mt-2 text-[11px] text-ledgerpay-steel">Last changed: Recently</div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-ledgerpay-cloud flex justify-end">
                <a href="{{ route('app.settings.password') }}" class="px-4 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-semibold hover:bg-ledgerpay-navy700 transition">
                    Change Password
                </a>
            </div>
        </div>

        <!-- 103. Transaction PIN Card -->
        <div class="bg-white rounded-3xl border border-ledgerpay-fog p-6 shadow-sm flex flex-col justify-between hover:border-ledgerpay-evergreen/40 transition">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy shrink-0">
                    <i data-lucide="lock" class="w-6 h-6 text-ledgerpay-evergreen"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-base font-sora text-ledgerpay-navy">Transaction PIN</h3>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ !empty($user->transaction_pin) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ !empty($user->transaction_pin) ? 'Active' : 'Not Set' }}
                        </span>
                    </div>
                    <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">
                        4-digit PIN required to authorize all transfers, airtime top-ups and bill payments.
                    </p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-ledgerpay-cloud flex justify-end">
                <a href="{{ route('app.settings.pin') }}" class="px-4 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-semibold hover:bg-ledgerpay-navy700 transition">
                    {{ !empty($user->transaction_pin) ? 'Change PIN' : 'Create PIN' }}
                </a>
            </div>
        </div>

        <!-- Two-Factor Authentication Card -->
        <div class="bg-white rounded-3xl border border-ledgerpay-fog p-6 shadow-sm flex flex-col justify-between hover:border-ledgerpay-evergreen/40 transition">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy shrink-0">
                    <i data-lucide="shield" class="w-6 h-6 text-ledgerpay-evergreen"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-base font-sora text-ledgerpay-navy">Two-Factor Authentication (2FA)</h3>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $user->two_factor_enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $user->two_factor_enabled ? 'Enabled' : 'Disabled' }}
                        </span>
                    </div>
                    <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">
                        Secure your account with Google Authenticator or SMS OTP verification on every new login.
                    </p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-ledgerpay-cloud flex justify-end">
                <a href="{{ route('app.2fa') }}" class="px-4 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-semibold hover:bg-ledgerpay-navy700 transition">
                    Manage 2FA
                </a>
            </div>
        </div>

        <!-- 104. Biometric Authentication Card -->
        <div class="bg-white rounded-3xl border border-ledgerpay-fog p-6 shadow-sm flex flex-col justify-between hover:border-ledgerpay-evergreen/40 transition">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy shrink-0">
                    <i data-lucide="fingerprint" class="w-6 h-6 text-ledgerpay-evergreen"></i>
                </div>
                <div>
                    <h3 class="font-bold text-base font-sora text-ledgerpay-navy">Biometric Authentication</h3>
                    <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">
                        Configure WebAuthn, Touch ID, Face ID or Windows Hello on supported browser devices.
                    </p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-ledgerpay-cloud flex justify-end">
                <a href="{{ route('app.settings.biometrics') }}" class="px-4 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-semibold hover:bg-ledgerpay-navy700 transition">
                    Configure Biometrics
                </a>
            </div>
        </div>

        <!-- Active Login Sessions Card -->
        <div class="bg-white rounded-3xl border border-ledgerpay-fog p-6 shadow-sm flex flex-col justify-between hover:border-ledgerpay-evergreen/40 transition md:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy shrink-0">
                        <i data-lucide="monitor" class="w-6 h-6 text-ledgerpay-steel"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base font-sora text-ledgerpay-navy">Device & Browser Sessions</h3>
                        <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">
                            Monitor devices currently logged into your LedgerPay account and remotely sign out unknown hardware.
                        </p>
                        <div class="mt-2 text-xs font-semibold text-ledgerpay-evergreen flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>This device active now (Chrome on Windows)</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('app.sessions') }}" class="px-4 py-2 rounded-xl bg-white border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mist transition">
                    View All Sessions
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
