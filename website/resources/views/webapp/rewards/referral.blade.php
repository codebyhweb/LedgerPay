@extends('layouts.webapp')

@section('title', 'Referral Programme - LedgerPay')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.rewards.dashboard') }}" class="hover:text-ledgerpay-navy">Rewards</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Referral Programme</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Referral Programme</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Invite your network to LedgerPay and earn ₦2,000 cash for every qualified sign-up.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.rewards.referrals') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-sm font-semibold hover:bg-ledgerpay-mist transition shadow-sm">
                <i data-lucide="users" class="w-4 h-4 text-ledgerpay-steel"></i>
                <span>Referral History</span>
            </a>
        </div>
    </div>

    <!-- Sub-Tabs Navigation -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-ledgerpay-cloud scrollbar-none text-sm">
        <a href="{{ route('app.rewards.dashboard') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Overview
        </a>
        <a href="{{ route('app.rewards.referral') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-ledgerpay-navy text-white shadow-sm">
            Referral Programme
        </a>
        <a href="{{ route('app.rewards.referrals') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Referral History
        </a>
        <a href="{{ route('app.rewards.promo-codes') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Promo Codes
        </a>
        <a href="{{ route('app.rewards.offers') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Special Offers
        </a>
        <a href="{{ route('app.rewards.history') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
            Rewards Ledger
        </a>
    </div>

    <!-- Referral Hero Card -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8">
        <div class="max-w-xl mx-auto text-center space-y-4">
            <div class="w-16 h-16 mx-auto rounded-3xl bg-ledgerpay-mint/30 border border-ledgerpay-mint flex items-center justify-center text-ledgerpay-evergreen">
                <i data-lucide="gift" class="w-8 h-8"></i>
            </div>
            <h2 class="text-2xl font-extrabold font-sora text-ledgerpay-navy">Give ₦2,000, Get ₦2,000</h2>
            <p class="text-sm text-ledgerpay-steel leading-relaxed">
                When a new user signs up using your code or invite link and funds their wallet with at least ₦2,000, both of you will receive ₦2,000 bonus cash deposited instantly into your LedgerPay balances.
            </p>

            <!-- Code & Link Copy Section -->
            <div class="pt-4 space-y-3">
                <div class="p-4 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-fog">
                    <span class="text-xs font-semibold uppercase tracking-wider text-ledgerpay-steel block mb-1">Your Referral Code</span>
                    <div class="flex items-center justify-center gap-3">
                        <span class="text-2xl font-mono font-bold text-ledgerpay-navy tracking-wider select-all">{{ $code }}</span>
                        <button onclick="navigator.clipboard.writeText('{{ $code }}'); alert('Referral code copied to clipboard!');" class="p-2 rounded-xl bg-ledgerpay-navy text-white hover:bg-ledgerpay-navy700 transition" title="Copy Code">
                            <i data-lucide="copy" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="p-3 rounded-2xl bg-ledgerpay-mist/40 border border-ledgerpay-fog flex items-center justify-between gap-3 text-left">
                    <div class="truncate text-xs font-mono text-ledgerpay-steel">{{ $referralLink }}</div>
                    <button onclick="navigator.clipboard.writeText('{{ $referralLink }}'); alert('Referral link copied to clipboard!');" class="px-3.5 py-1.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-semibold hover:bg-ledgerpay-navy700 transition shrink-0">
                        Copy Link
                    </button>
                </div>
            </div>

            <!-- Social Share Buttons -->
            <div class="pt-2">
                <span class="text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider block mb-3">Share directly to your network</span>
                <div class="flex items-center justify-center gap-3 flex-wrap">
                    <a href="https://wa.me/?text={{ urlencode('Hey! I use LedgerPay for ultra-fast transfers, cheap bills and virtual cards. Sign up with my code ' . $code . ' to get ₦2,000 bonus cash: ' . $referralLink) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition shadow-sm">
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                        <span>WhatsApp</span>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode('Make zero-fee bank transfers, buy airtime/data and create virtual USD cards with @LedgerPayHQ! Sign up using my link: ' . $referralLink) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-black text-white text-xs font-bold hover:bg-gray-800 transition shadow-sm">
                        <i data-lucide="share-2" class="w-4 h-4"></i>
                        <span>X / Twitter</span>
                    </a>
                    <a href="https://t.me/share/url?url={{ urlencode($referralLink) }}&text={{ urlencode('Join LedgerPay using my code ' . $code . ' and get ₦2,000 welcome bonus!') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-sky-500 text-white text-xs font-bold hover:bg-sky-600 transition shadow-sm">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Telegram</span>
                    </a>
                    <a href="mailto:?subject={{ urlencode('Join LedgerPay and get ₦2,000 welcome bonus') }}&body={{ urlencode('Hey, check out LedgerPay. Sign up with my code ' . $code . ' or link: ' . $referralLink) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-xs font-bold hover:bg-ledgerpay-mist transition shadow-sm">
                        <i data-lucide="mail" class="w-4 h-4 text-ledgerpay-steel"></i>
                        <span>Email</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3-Step Walkthrough -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-6 rounded-2xl border border-ledgerpay-fog shadow-sm text-center">
            <div class="w-10 h-10 mx-auto rounded-full bg-ledgerpay-mint text-ledgerpay-evergreen font-bold flex items-center justify-center mb-3">
                1
            </div>
            <h3 class="font-bold text-sm text-ledgerpay-navy">Send Invitation</h3>
            <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">Share your unique invite code or custom referral link with your contacts.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-ledgerpay-fog shadow-sm text-center">
            <div class="w-10 h-10 mx-auto rounded-full bg-ledgerpay-mint text-ledgerpay-evergreen font-bold flex items-center justify-center mb-3">
                2
            </div>
            <h3 class="font-bold text-sm text-ledgerpay-navy">Friend Registers & Funds</h3>
            <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">Your friend creates a verified account and funds a minimum of ₦2,000.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-ledgerpay-fog shadow-sm text-center">
            <div class="w-10 h-10 mx-auto rounded-full bg-ledgerpay-mint text-ledgerpay-evergreen font-bold flex items-center justify-center mb-3">
                3
            </div>
            <h3 class="font-bold text-sm text-ledgerpay-navy">Both Get ₦2,000</h3>
            <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">Bonus rewards credit automatically to your balances with zero lockup period.</p>
        </div>
    </div>
</div>
@endsection
