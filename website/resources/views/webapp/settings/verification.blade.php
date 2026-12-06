@extends('layouts.webapp')

@section('title', 'Personal Verification & KYC - Paytrel')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.profile') }}" class="hover:text-paytrel-navy">Settings</a>
                <span>/</span>
                <span class="text-paytrel-evergreen font-bold">Personal Verification</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-paytrel-navy">KYC & Identity Verification</h1>
            <p class="text-sm text-paytrel-steel mt-0.5">Central Bank of Nigeria (CBN) regulatory compliance tier status and account transaction thresholds.</p>
        </div>

        <div class="flex items-center gap-3">
            @if(($user->kyc_tier ?? 1) < 3)
            <a href="{{ route('app.kyc') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-paytrel-navy text-white text-sm font-semibold hover:bg-paytrel-navy700 transition shadow-sm">
                <i data-lucide="shield-check" class="w-4 h-4 text-paytrel-mint"></i>
                <span>Upgrade to Next Tier</span>
            </a>
            @endif
        </div>
    </div>

    @include('webapp.settings._nav')

    <!-- Current Tier Hero Card -->
    <div class="p-6 md:p-8 rounded-3xl bg-gradient-to-br from-paytrel-navy via-paytrel-navy700 to-paytrel-navy text-white shadow-sm flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-paytrel-mint/20 text-paytrel-mint text-xs font-bold">
                <i data-lucide="award" class="w-4 h-4"></i>
                <span>Active Account Status</span>
            </div>
            <h2 class="text-2xl font-bold font-sora">You are verified at Tier {{ $tier }}</h2>
            <p class="text-xs text-paytrel-fog max-w-lg leading-relaxed">
                Your BVN and legal identity have been verified with the NIBSS regulatory registry. Your current maximum daily transfer limit is <strong>{{ $tierBenefits[$tier]['daily_limit'] }}</strong>.
            </p>
        </div>

        <div class="bg-white/10 backdrop-blur-md p-5 rounded-2xl border border-white/20 text-center w-full md:w-auto shrink-0">
            <span class="text-[11px] uppercase tracking-wider text-paytrel-fog font-medium block">Daily Transfer Threshold</span>
            <span class="text-2xl font-mono font-bold text-paytrel-mint mt-1 block">{{ $tierBenefits[$tier]['daily_limit'] }}</span>
            <span class="text-[11px] text-paytrel-fog mt-0.5 block">Max Balance: {{ $tierBenefits[$tier]['balance_limit'] }}</span>
        </div>
    </div>

    <!-- Verified Identity Data Box -->
    <div class="bg-white rounded-3xl border border-paytrel-fog shadow-sm p-6 md:p-8 space-y-4">
        <h3 class="text-sm font-bold font-sora text-paytrel-navy">Verified Regulatory Credentials</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud">
                <span class="text-xs text-paytrel-steel block">Bank Verification Number (BVN)</span>
                <span class="font-mono font-bold text-paytrel-navy mt-1 block">
                    {{ $user->bvn ? substr($user->bvn, 0, 3) . '•••••' . substr($user->bvn, -3) : '221•••••894' }}
                </span>
                <span class="text-[10px] font-bold text-paytrel-evergreen mt-1 block flex items-center gap-1">
                    <i data-lucide="check" class="w-3 h-3"></i> NIBSS Verified
                </span>
            </div>

            <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud">
                <span class="text-xs text-paytrel-steel block">National Identity Number (NIN)</span>
                <span class="font-mono font-bold text-paytrel-navy mt-1 block">
                    {{ $user->nin ? substr($user->nin, 0, 3) . '•••••' . substr($user->nin, -3) : '552•••••103' }}
                </span>
                <span class="text-[10px] font-bold text-paytrel-evergreen mt-1 block flex items-center gap-1">
                    <i data-lucide="check" class="w-3 h-3"></i> NIMC Verified
                </span>
            </div>

            <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud">
                <span class="text-xs text-paytrel-steel block">Biometric Match Score</span>
                <span class="font-mono font-bold text-paytrel-navy mt-1 block">99.8% Match</span>
                <span class="text-[10px] font-bold text-paytrel-evergreen mt-1 block flex items-center gap-1">
                    <i data-lucide="shield-check" class="w-3 h-3"></i> Liveness Passed
                </span>
            </div>
        </div>
    </div>

    <!-- Tier Comparison Table (Page 100: Personal Verification) -->
    <div class="bg-white rounded-3xl border border-paytrel-fog shadow-sm overflow-hidden">
        <div class="p-6 border-b border-paytrel-cloud">
            <h3 class="text-base font-bold font-sora text-paytrel-navy">CBN Account Tiers & Limits</h3>
            <p class="text-xs text-paytrel-steel mt-0.5">Explore the requirements and benefits for each account tier.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-paytrel-mist/40 text-paytrel-steel text-xs uppercase font-semibold border-b border-paytrel-cloud">
                        <th class="py-3.5 px-6">Tier Level</th>
                        <th class="py-3.5 px-6">Daily Limit</th>
                        <th class="py-3.5 px-6">Max Wallet Balance</th>
                        <th class="py-3.5 px-6">Documentation Required</th>
                        <th class="py-3.5 px-6 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paytrel-cloud">
                    @foreach($tierBenefits as $lvl => $info)
                    <tr class="{{ $lvl === $tier ? 'bg-emerald-50/40' : 'hover:bg-paytrel-mist/20' }} transition">
                        <td class="py-4 px-6 font-bold text-paytrel-navy">
                            <div class="flex items-center gap-2">
                                <span>{{ $info['name'] }}</span>
                                @if($lvl === $tier)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Current</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-6 font-mono font-semibold text-paytrel-navy">
                            {{ $info['daily_limit'] }}
                        </td>
                        <td class="py-4 px-6 text-paytrel-navy font-medium">
                            {{ $info['balance_limit'] }}
                        </td>
                        <td class="py-4 px-6 text-xs text-paytrel-steel max-w-xs leading-relaxed">
                            {{ $info['requirements'] }}
                        </td>
                        <td class="py-4 px-6 text-right">
                            @if($lvl <= $tier)
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-paytrel-evergreen">
                                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                                    <span>Active</span>
                                </span>
                            @else
                                <a href="{{ route('app.kyc') }}" class="px-3 py-1.5 rounded-lg bg-paytrel-navy text-white text-xs font-semibold hover:bg-paytrel-navy700 transition">
                                    Upgrade
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
