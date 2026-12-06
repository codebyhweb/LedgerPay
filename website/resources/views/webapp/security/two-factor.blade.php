@extends('layouts.webapp')

@section('title', 'Two-Factor Authentication (2FA) — Paytrel')

@section('content')
    <div class="max-w-3xl space-y-8">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-paytrel-successBg text-paytrel-evergreen text-xs font-bold mb-2">
                <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                <span>Account Protection</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
                Two-Factor Authentication (2FA)
            </h1>
            <p class="text-sm text-paytrel-slate mt-1.5 leading-relaxed">
                Add an extra layer of bank-grade security to your Paytrel account. In addition to your password, a one-time verification code will be requested upon sign-in.
            </p>
        </div>

        <!-- 2FA Settings Form -->
        <div class="p-6 sm:p-8 bg-white rounded-3xl border border-paytrel-cloud shadow-sm space-y-6" x-data="{ enabled: {{ ($user->two_factor_enabled ?? false) ? 'true' : 'false' }}, method: '{{ $user->two_factor_method ?? 'sms' }}' }">
            <form action="{{ route('app.2fa.update') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Enable / Disable Switch -->
                <div class="flex items-center justify-between pb-6 border-b border-paytrel-cloud">
                    <div>
                        <div class="font-bold text-base text-paytrel-navy font-sora">Enable 2FA Protection</div>
                        <div class="text-xs text-paytrel-steel mt-0.5">Require a verification code on every new device login</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="two_factor_enabled" value="1" x-model="enabled" class="sr-only peer">
                        <div class="w-12 h-6 bg-paytrel-cloud peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-paytrel-cloud after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-paytrel-evergreen"></div>
                    </label>
                </div>

                <!-- 2FA Method Selector -->
                <div x-show="enabled" x-transition class="space-y-4">
                    <div class="text-xs font-bold uppercase tracking-wider text-paytrel-navy">Preferred 2FA Method</div>

                    <!-- SMS Option -->
                    <label class="p-4 rounded-2xl border-2 cursor-pointer flex items-start gap-4 transition"
                           :class="method === 'sms' ? 'border-paytrel-evergreen bg-paytrel-successBg/40' : 'border-paytrel-cloud bg-white'">
                        <input type="radio" name="two_factor_method" value="sms" x-model="method" class="mt-1 text-paytrel-evergreen focus:ring-paytrel-evergreen">
                        <div class="flex-1">
                            <div class="font-bold text-sm text-paytrel-navy flex items-center gap-2">
                                <i data-lucide="smartphone" class="w-4 h-4 text-paytrel-evergreen"></i>
                                <span>SMS Text Code</span>
                            </div>
                            <p class="text-xs text-paytrel-slate mt-1 leading-relaxed">
                                Paytrel sends a 6-digit verification code directly to your registered SIM: <strong class="text-paytrel-navy">{{ $user->phone ?? '+234 803 •••• 142' }}</strong>.
                            </p>
                        </div>
                    </label>

                    <!-- Authenticator App Option -->
                    <label class="p-4 rounded-2xl border-2 cursor-pointer flex items-start gap-4 transition"
                           :class="method === 'app' ? 'border-paytrel-evergreen bg-paytrel-successBg/40' : 'border-paytrel-cloud bg-white'">
                        <input type="radio" name="two_factor_method" value="app" x-model="method" class="mt-1 text-paytrel-evergreen focus:ring-paytrel-evergreen">
                        <div class="flex-1">
                            <div class="font-bold text-sm text-paytrel-navy flex items-center gap-2">
                                <i data-lucide="key-round" class="w-4 h-4 text-paytrel-evergreen"></i>
                                <span>Authenticator App (Google Auth / Authy)</span>
                            </div>
                            <p class="text-xs text-paytrel-slate mt-1 leading-relaxed">
                                Generate secure rotating time-based codes via Google Authenticator, Microsoft Authenticator, or 1Password.
                            </p>
                        </div>
                    </label>
                </div>

                <!-- Backup Recovery Codes Box -->
                <div x-show="enabled" x-transition class="p-4 rounded-2xl bg-paytrel-mist border border-paytrel-cloud space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-paytrel-navy uppercase">Emergency Backup Codes</span>
                        <span class="text-[11px] font-semibold text-paytrel-evergreen">Generated</span>
                    </div>
                    <p class="text-xs text-paytrel-slate">
                        Keep these one-time recovery codes safe in case you lose access to your primary device:
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 font-mono text-xs font-bold text-paytrel-navy bg-white p-3 rounded-xl border border-paytrel-cloud text-center">
                        <div>PT-9812-44</div>
                        <div>PT-1092-88</div>
                        <div>PT-5519-30</div>
                        <div>PT-7714-92</div>
                    </div>
                </div>

                <button type="submit" class="px-8 py-3 bg-paytrel-navy text-white rounded-full font-bold text-sm hover:bg-paytrel-navy700 transition font-sora shadow-sm flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Save 2FA Security Preferences</span>
                </button>
            </form>
        </div>
    </div>
@endsection
