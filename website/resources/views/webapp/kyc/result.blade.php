@extends('layouts.auth')

@section('title', 'Identity Verification Result — Paytrel')

@section('content')
    <div class="space-y-6" x-data="{ state: '{{ $state ?? 'approved' }}' }">
        <!-- APPROVED STATE -->
        <template x-if="state === 'approved'">
            <div class="space-y-6 text-center">
                <div class="w-16 h-16 rounded-full bg-paytrel-successBg text-paytrel-evergreen flex items-center justify-center mx-auto shadow-sm">
                    <i data-lucide="check-circle" class="w-9 h-9"></i>
                </div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-paytrel-evergreen font-mono">Verification Complete</span>
                    <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight mt-1">
                        Tier 2 Account Approved!
                    </h1>
                    <p class="text-sm text-paytrel-slate mt-2 max-w-sm mx-auto leading-relaxed">
                        Your BVN and NIN have been verified against the NIBSS central databases. Your daily transfer limit is now active at <strong>₦1,000,000.00</strong>.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-paytrel-cloud text-left space-y-3 shadow-sm">
                    <div class="text-xs font-bold text-paytrel-steel uppercase tracking-wider">Account Specifications</div>
                    <div class="divide-y divide-paytrel-cloud text-xs space-y-2">
                        <div class="flex justify-between pt-2">
                            <span class="text-paytrel-steel">Verified Identity:</span>
                            <span class="font-bold text-paytrel-navy">{{ auth()->user()->name ?? 'Oluwaseun Adeleke' }}</span>
                        </div>
                        <div class="flex justify-between pt-2">
                            <span class="text-paytrel-steel">Tier Classification:</span>
                            <span class="font-bold text-paytrel-evergreen">Tier 2 (Standard Verified)</span>
                        </div>
                        <div class="flex justify-between pt-2">
                            <span class="text-paytrel-steel">Virtual Account:</span>
                            <span class="font-mono font-bold text-paytrel-navy">{{ auth()->user()->virtual_account_number ?? '803 555 0142' }} (Providus)</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('app.dashboard') }}" class="w-full flex items-center justify-center gap-2 py-3.5 bg-paytrel-navy text-white rounded-full font-bold text-sm hover:bg-paytrel-navy700 transition font-sora shadow-md">
                    <span>Enter Paytrel Dashboard</span>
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
                    <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight mt-1">
                        Review in progress
                    </h1>
                    <p class="text-sm text-paytrel-slate mt-2 max-w-sm mx-auto leading-relaxed">
                        Our automated compliance engine is validating your submission with the central verification bureau. Reviews are typically completed within 15 minutes.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-left text-xs text-amber-900 space-y-1">
                    <div class="font-bold">What happens next?</div>
                    <p>You will receive an instant push notification and email confirmation once your documents are approved.</p>
                </div>

                <a href="{{ route('app.dashboard') }}" class="w-full flex items-center justify-center gap-2 py-3.5 bg-paytrel-navy text-white rounded-full font-bold text-sm hover:bg-paytrel-navy700 transition font-sora">
                    <span>Continue to Dashboard</span>
                </a>
            </div>
        </template>

        <!-- REJECTED / RESUBMISSION STATE -->
        <template x-if="state === 'rejected'">
            <div class="space-y-6 text-center">
                <div class="w-16 h-16 rounded-full bg-paytrel-errorBg text-paytrel-error flex items-center justify-center mx-auto shadow-sm">
                    <i data-lucide="alert-octagon" class="w-9 h-9"></i>
                </div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-paytrel-error font-mono">Verification Issue</span>
                    <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight mt-1">
                        Verification Needs Attention
                    </h1>
                    <p class="text-sm text-paytrel-slate mt-2 max-w-sm mx-auto leading-relaxed">
                        The legal name registered on your BVN did not exactly match your Paytrel account legal name.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-paytrel-errorBg border border-red-300 text-left text-xs text-paytrel-error space-y-1">
                    <div class="font-bold">Reason for Rejection:</div>
                    <p>Name mismatch between BVN registry and submitted ID document.</p>
                </div>

                <a href="{{ route('app.kyc') }}" class="w-full flex items-center justify-center gap-2 py-3.5 bg-paytrel-navy text-white rounded-full font-bold text-sm hover:bg-paytrel-navy700 transition font-sora shadow-md">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    <span>Resubmit Verification Credentials</span>
                </a>
            </div>
        </template>

        <!-- State Switcher Pills (for easy reviewing) -->
        <div class="pt-6 border-t border-paytrel-cloud text-center space-y-2">
            <div class="text-[11px] text-paytrel-steel font-mono uppercase">Preview Other States:</div>
            <div class="inline-flex rounded-full bg-paytrel-cloud p-1 text-xs gap-1">
                <button type="button" @click="state = 'approved'" :class="state === 'approved' ? 'bg-white text-paytrel-navy font-bold shadow-sm' : 'text-paytrel-steel'" class="px-3 py-1 rounded-full transition">Approved</button>
                <button type="button" @click="state = 'pending'" :class="state === 'pending' ? 'bg-white text-paytrel-navy font-bold shadow-sm' : 'text-paytrel-steel'" class="px-3 py-1 rounded-full transition">Pending</button>
                <button type="button" @click="state = 'rejected'" :class="state === 'rejected' ? 'bg-white text-paytrel-navy font-bold shadow-sm' : 'text-paytrel-steel'" class="px-3 py-1 rounded-full transition">Rejected</button>
            </div>
        </div>
    </div>
@endsection
