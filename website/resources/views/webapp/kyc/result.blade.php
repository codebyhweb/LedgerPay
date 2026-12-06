@extends('layouts.auth')

@section('title', 'Identity Verification Result — LedgerPay')

@section('content')
    <div class="space-y-6" x-data="{ state: '{{ $state ?? 'approved' }}' }">
        <!-- APPROVED STATE -->
        <template x-if="state === 'approved'">
            <div class="space-y-6 text-center">
                <div class="w-16 h-16 rounded-full bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center mx-auto shadow-sm">
                    <i data-lucide="check-circle" class="w-9 h-9"></i>
                </div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">Verification Complete</span>
                    <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                        Tier 2 Account Approved!
                    </h1>
                    <p class="text-sm text-ledgerpay-slate mt-2 max-w-sm mx-auto leading-relaxed">
                        Your BVN and NIN have been verified against the NIBSS central databases. Your daily transfer limit is now active at <strong>₦1,000,000.00</strong>.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-ledgerpay-cloud text-left space-y-3 shadow-sm">
                    <div class="text-xs font-bold text-ledgerpay-steel uppercase tracking-wider">Account Specifications</div>
                    <div class="divide-y divide-ledgerpay-cloud text-xs space-y-2">
                        <div class="flex justify-between pt-2">
                            <span class="text-ledgerpay-steel">Verified Identity:</span>
                            <span class="font-bold text-ledgerpay-navy">{{ auth()->user()->name ?? 'Oluwaseun Adeleke' }}</span>
                        </div>
                        <div class="flex justify-between pt-2">
                            <span class="text-ledgerpay-steel">Tier Classification:</span>
                            <span class="font-bold text-ledgerpay-evergreen">Tier 2 (Standard Verified)</span>
                        </div>
                        <div class="flex justify-between pt-2">
                            <span class="text-ledgerpay-steel">Virtual Account:</span>
                            <span class="font-mono font-bold text-ledgerpay-navy">{{ auth()->user()->virtual_account_number ?? '803 555 0142' }} (Providus)</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('app.dashboard') }}" class="w-full flex items-center justify-center gap-2 py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md">
                    <span>Enter LedgerPay Dashboard</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </template>

        <!-- PENDING STATE -->
        <template x-if="state === 'pending'">
            <div class="space-y-6 text-center">
                <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mx-auto shadow-sm">
                    <i data-lucide="clock" class="w-9 h-9"></i>
                </div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-600 font-mono">Verification In Progress</span>
                    <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                        Review in progress
                    </h1>
                    <p class="text-sm text-ledgerpay-slate mt-2 max-w-sm mx-auto leading-relaxed">
                        Our automated compliance engine is validating your submission with the central verification bureau. Reviews are typically completed within 15 minutes.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-left text-xs text-amber-900 space-y-1">
                    <div class="font-bold">What happens next?</div>
                    <p>You will receive an instant push notification and email confirmation once your documents are approved.</p>
                </div>

                <a href="{{ route('app.dashboard') }}" class="w-full flex items-center justify-center gap-2 py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora">
                    <span>Continue to Dashboard</span>
                </a>
            </div>
        </template>

        <!-- REJECTED / RESUBMISSION STATE -->
        <template x-if="state === 'rejected'">
            <div class="space-y-6 text-center">
                <div class="w-16 h-16 rounded-full bg-ledgerpay-errorBg text-ledgerpay-error flex items-center justify-center mx-auto shadow-sm">
                    <i data-lucide="alert-octagon" class="w-9 h-9"></i>
                </div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-error font-mono">Verification Issue</span>
                    <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                        Verification Needs Attention
                    </h1>
                    <p class="text-sm text-ledgerpay-slate mt-2 max-w-sm mx-auto leading-relaxed">
                        The legal name registered on your BVN did not exactly match your LedgerPay account legal name.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-ledgerpay-errorBg border border-red-300 text-left text-xs text-ledgerpay-error space-y-1">
                    <div class="font-bold">Reason for Rejection:</div>
                    <p>Name mismatch between BVN registry and submitted ID document.</p>
                </div>

                <a href="{{ route('app.kyc') }}" class="w-full flex items-center justify-center gap-2 py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    <span>Resubmit Verification Credentials</span>
                </a>
            </div>
        </template>

        <!-- State Switcher Pills (for easy reviewing) -->
        <div class="pt-6 border-t border-ledgerpay-cloud text-center space-y-2">
            <div class="text-[11px] text-ledgerpay-steel font-mono uppercase">Preview Other States:</div>
            <div class="inline-flex rounded-full bg-ledgerpay-cloud p-1 text-xs gap-1">
                <button type="button" @click="state = 'approved'" :class="state === 'approved' ? 'bg-white text-ledgerpay-navy font-bold shadow-sm' : 'text-ledgerpay-steel'" class="px-3 py-1 rounded-full transition">Approved</button>
                <button type="button" @click="state = 'pending'" :class="state === 'pending' ? 'bg-white text-ledgerpay-navy font-bold shadow-sm' : 'text-ledgerpay-steel'" class="px-3 py-1 rounded-full transition">Pending</button>
                <button type="button" @click="state = 'rejected'" :class="state === 'rejected' ? 'bg-white text-ledgerpay-navy font-bold shadow-sm' : 'text-ledgerpay-steel'" class="px-3 py-1 rounded-full transition">Rejected</button>
            </div>
        </div>
    </div>
@endsection
