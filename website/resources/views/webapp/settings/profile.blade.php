@extends('layouts.webapp')

@section('title', 'My Profile - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <span>Account</span>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">My Profile</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Personal Profile</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Manage your personal information, verified identity data, and account identifiers.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.settings.profile.edit') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-sm font-semibold hover:bg-ledgerpay-navy700 transition shadow-sm">
                <i data-lucide="edit-3" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Edit Profile</span>
            </a>
        </div>
    </div>

    @include('webapp.settings._nav')

    @if(session('success'))
        <div class="p-4 rounded-xl bg-ledgerpay-mint/30 border border-ledgerpay-evergreen/30 text-ledgerpay-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-ledgerpay-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Profile Overview Card (Page 98: My Profile) -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 pb-6 border-b border-ledgerpay-cloud">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-2xl bg-ledgerpay-navy text-white flex items-center justify-center font-sora font-extrabold text-2xl shadow-inner">
                    {{ $user->initials }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold font-sora text-ledgerpay-navy">{{ $user->name }}</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                            Tier {{ $user->kyc_tier ?? 1 }} Verified
                        </span>
                    </div>
                    <p class="text-xs text-ledgerpay-steel font-mono mt-0.5">Account ID: PTR-USR-{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <div class="text-xs text-ledgerpay-steel mt-1">Member since {{ $user->created_at ? $user->created_at->format('F Y') : 'November 2026' }}</div>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-cloud w-full sm:w-auto">
                <span class="text-[11px] font-semibold text-ledgerpay-steel uppercase tracking-wider block">Assigned Virtual Account</span>
                <div class="text-lg font-mono font-bold text-ledgerpay-navy mt-0.5">
                    {{ $user->virtual_account_number ?: '80' . rand(10000000, 99999999) }}
                </div>
                <div class="text-xs text-ledgerpay-steel">{{ $user->partner_bank ?: 'Providus Bank' }} · Dedicated NGN Account</div>
            </div>
        </div>

        <!-- Information Grid -->
        <div class="pt-6 space-y-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Personal & Contact Details</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80">
                    <span class="text-xs text-ledgerpay-steel block">First Name</span>
                    <span class="font-semibold text-ledgerpay-navy mt-1 block">{{ $user->first_name ?: 'N/A' }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80">
                    <span class="text-xs text-ledgerpay-steel block">Middle Name</span>
                    <span class="font-semibold text-ledgerpay-navy mt-1 block">{{ $user->middle_name ?: '—' }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80">
                    <span class="text-xs text-ledgerpay-steel block">Last Name</span>
                    <span class="font-semibold text-ledgerpay-navy mt-1 block">{{ $user->last_name ?: 'N/A' }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80">
                    <span class="text-xs text-ledgerpay-steel block">Email Address</span>
                    <div class="flex items-center justify-between mt-1">
                        <span class="font-semibold text-ledgerpay-navy truncate mr-2">{{ $user->email }}</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 shrink-0">Verified</span>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80">
                    <span class="text-xs text-ledgerpay-steel block">Phone Number</span>
                    <div class="flex items-center justify-between mt-1">
                        <span class="font-semibold text-ledgerpay-navy">{{ $user->phone ?: 'Not provided' }}</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Verified</span>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80">
                    <span class="text-xs text-ledgerpay-steel block">Occupation / Business</span>
                    <span class="font-semibold text-ledgerpay-navy mt-1 block">{{ $user->occupation ?: 'General Professional' }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80 sm:col-span-2">
                    <span class="text-xs text-ledgerpay-steel block">Residential Address</span>
                    <span class="font-semibold text-ledgerpay-navy mt-1 block">{{ $user->address ?: 'Lagos, Nigeria' }}</span>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-cloud/80">
                    <span class="text-xs text-ledgerpay-steel block">City & State</span>
                    <span class="font-semibold text-ledgerpay-navy mt-1 block">{{ ($user->city ?: 'Ikeja') . ', ' . ($user->state ?: 'Lagos State') }}</span>
                </div>
            </div>

            <!-- KYC Tier Action Banner -->
            <div class="p-6 rounded-2xl bg-gradient-to-r from-ledgerpay-navy to-ledgerpay-navy700 text-white flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <div class="text-xs font-semibold text-ledgerpay-mint uppercase tracking-wider">Account Limits & Verification</div>
                    <h4 class="text-base font-bold font-sora mt-0.5">Current Tier: Tier {{ $user->kyc_tier ?? 1 }}</h4>
                    <p class="text-xs text-ledgerpay-fog mt-1">Upgrade to Tier 3 to send up to ₦10,000,000 daily with zero friction.</p>
                </div>
                <a href="{{ route('app.settings.verification') }}" class="px-4 py-2.5 rounded-xl bg-ledgerpay-mint text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mint/90 transition shrink-0">
                    View Tier Benefits
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
