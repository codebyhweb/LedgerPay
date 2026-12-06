@extends('layouts.auth')

@section('title', 'Identity Verification (KYC Tier 2) — LedgerPay')

@section('content')
    <div class="space-y-6">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-ledgerpay-successBg text-ledgerpay-evergreen text-xs font-bold mb-2">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                <span>Tier 2 Upgrade</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Verify your identity
            </h1>
            <p class="text-sm text-ledgerpay-slate mt-1.5">
                Upgrades your daily transfer limit to <strong>₦1,000,000.00</strong> and activates your permanent virtual account.
            </p>
        </div>

        <!-- Tier Limits Info Box -->
        <div class="p-4 rounded-2xl bg-white border border-ledgerpay-cloud divide-y divide-ledgerpay-cloud text-xs">
            <div class="pb-2.5 flex justify-between">
                <span class="text-ledgerpay-steel">Current Status:</span>
                <span class="font-bold text-ledgerpay-navy uppercase">Tier 1 (Basic)</span>
            </div>
            <div class="py-2.5 flex justify-between">
                <span class="text-ledgerpay-steel">New Daily Transfer Limit:</span>
                <span class="font-bold text-ledgerpay-evergreen text-sm">₦1,000,000.00</span>
            </div>
            <div class="pt-2.5 flex justify-between">
                <span class="text-ledgerpay-steel">Max Wallet Balance:</span>
                <span class="font-bold text-ledgerpay-navy">₦500,000.00</span>
            </div>
        </div>

        <form action="{{ route('app.kyc.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Bank Verification Number (BVN) *</label>
                <div class="relative">
                    <i data-lucide="hash" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input type="password" name="bvn" value="{{ old('bvn', '22210984512') }}" maxlength="11" required placeholder="11-digit BVN" class="w-full pl-10 pr-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-sm font-mono tracking-wider text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>
                <div class="text-[11px] text-ledgerpay-steel mt-1 flex items-center gap-1.5">
                    <i data-lucide="lock" class="w-3.5 h-3.5 text-ledgerpay-evergreen"></i>
                    <span>Dial *565*0# on your registered SIM to retrieve your BVN</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">National Identity Number (NIN) *</label>
                <div class="relative">
                    <i data-lucide="credit-card" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input type="password" name="nin" value="{{ old('nin', '70192841029') }}" maxlength="11" required placeholder="11-digit NIN" class="w-full pl-10 pr-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-sm font-mono tracking-wider text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Government ID Type *</label>
                <select name="id_type" required class="w-full px-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-sm text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    <option value="nin_slip">National Identity Slip (NIN Slip)</option>
                    <option value="voters_card">Independent National Electoral Card (VIN)</option>
                    <option value="drivers_license">FRSC Driver's License</option>
                    <option value="intl_passport">Nigerian International Passport</option>
                </select>
            </div>

            <div class="pt-2">
                <label class="flex items-start gap-2.5 text-xs text-ledgerpay-slate cursor-pointer">
                    <input type="checkbox" name="consent" value="1" required checked class="mt-0.5 rounded text-ledgerpay-evergreen focus:ring-ledgerpay-evergreen border-ledgerpay-fog">
                    <span>
                        I authorize LedgerPay Technologies Ltd. to securely verify my identity credentials against the NIBSS central registry.
                    </span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md flex items-center justify-center gap-2 mt-4">
                <span>Submit for Verification</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <div class="text-center pt-1">
            <a href="{{ route('app.dashboard') }}" class="text-xs text-ledgerpay-steel hover:text-ledgerpay-navy">
                Return to overview dashboard &rarr;
            </a>
        </div>
    </div>
@endsection
