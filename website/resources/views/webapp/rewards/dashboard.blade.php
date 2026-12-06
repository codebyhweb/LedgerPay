@extends('layouts.webapp')

@section('title', 'Rewards & Promotions - LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <span>Benefits</span>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Rewards & Cashbacks</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Rewards & Promotions</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Earn cashback on bill payments, invite friends for ₦2,000 bonus, and unlock exclusive discounts.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.rewards.promo-codes') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-sm font-semibold hover:bg-ledgerpay-navy700 transition shadow-sm">
                <i data-lucide="ticket" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Redeem Promo Code</span>
            </a>
        </div>
    </div>

    <!-- Sub-Tabs Navigation (Pages 92-97) -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-ledgerpay-cloud scrollbar-none text-sm">
        <a href="{{ route('app.rewards.dashboard') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-ledgerpay-navy text-white shadow-sm">
            Overview
        </a>
        <a href="{{ route('app.rewards.referral') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud">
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

    @if(session('success'))
        <div class="p-4 rounded-xl bg-ledgerpay-mint/30 border border-ledgerpay-evergreen/30 text-ledgerpay-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-ledgerpay-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Metrics Banner -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-ledgerpay-fog shadow-sm">
            <span class="text-xs font-medium text-ledgerpay-steel uppercase">Total Rewards Earned</span>
            <div class="text-2xl font-bold font-sora text-ledgerpay-navy mt-1">₦{{ number_format($totalEarned, 2) }}</div>
            <div class="text-[11px] text-ledgerpay-evergreen font-semibold mt-0.5">Credited to main wallet</div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-ledgerpay-fog shadow-sm">
            <span class="text-xs font-medium text-ledgerpay-steel uppercase">Available Cashback</span>
            <div class="text-2xl font-bold font-sora text-ledgerpay-evergreen mt-1">₦{{ number_format($cashbackBalance, 2) }}</div>
            <div class="text-[11px] text-ledgerpay-steel mt-0.5">Ready to spend or withdraw</div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-ledgerpay-fog shadow-sm">
            <span class="text-xs font-medium text-ledgerpay-steel uppercase">Friends Invited</span>
            <div class="text-2xl font-bold font-sora text-ledgerpay-navy mt-1">{{ $totalInvited }}</div>
            <div class="text-[11px] text-ledgerpay-steel mt-0.5">{{ $totalInvited - $pendingInvited }} active & verified</div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-ledgerpay-fog shadow-sm">
            <span class="text-xs font-medium text-ledgerpay-steel uppercase">Pending Bonus</span>
            <div class="text-2xl font-bold font-sora text-amber-600 mt-1">₦{{ number_format($pendingInvited * 2000, 2) }}</div>
            <div class="text-[11px] text-ledgerpay-steel mt-0.5">{{ $pendingInvited }} friend awaiting first fund</div>
        </div>
    </div>

    <!-- Referral Hero Banner (Page 93 quick card) -->
    <div class="p-6 md:p-8 rounded-3xl bg-gradient-to-br from-ledgerpay-navy via-ledgerpay-navy700 to-ledgerpay-navy text-white shadow-sm flex flex-col lg:flex-row items-center justify-between gap-6">
        <div class="space-y-2 max-w-xl">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-ledgerpay-mint/20 text-ledgerpay-mint text-xs font-bold">
                <i data-lucide="gift" class="w-3.5 h-3.5"></i>
                <span>Earn ₦2,000 for every friend</span>
            </div>
            <h2 class="text-2xl font-bold font-sora">Invite Friends & Earn Instant Cash</h2>
            <p class="text-xs text-ledgerpay-fog leading-relaxed">
                Share your unique code with family and business partners. When they join and fund their LedgerPay wallet with ₦2,000 or more, you both receive ₦2,000 instantly.
            </p>
        </div>

        <div class="w-full lg:w-auto bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/20 space-y-3">
            <div class="text-xs text-ledgerpay-fog font-medium">Your Exclusive Referral Code</div>
            <div class="flex items-center gap-2">
                <span class="px-4 py-2 rounded-xl bg-white text-ledgerpay-navy font-mono font-bold text-base select-all tracking-wider">
                    {{ $code }}
                </span>
                <button onclick="navigator.clipboard.writeText('{{ $code }}'); alert('Referral code copied!');" class="p-2.5 rounded-xl bg-ledgerpay-mint text-ledgerpay-navy font-bold hover:bg-ledgerpay-mint/80 transition" title="Copy Code">
                    <i data-lucide="copy" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="flex items-center gap-2 pt-1">
                <button onclick="navigator.clipboard.writeText('{{ $referralLink }}'); alert('Referral link copied!');" class="w-full text-center py-2 px-3 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition">
                    Copy Link
                </button>
                <a href="https://wa.me/?text={{ urlencode('Join me on LedgerPay to pay bills, make transfers and manage virtual cards with zero hassle! Use my code: ' . $code . ' or sign up here: ' . $referralLink) }}" target="_blank" class="w-full text-center py-2 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-xs font-semibold text-white transition flex items-center justify-center gap-1">
                    <span>WhatsApp</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Active Offers & Discounts (Page 96 preview) -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold font-sora text-ledgerpay-navy">Active Promotional Offers</h2>
                <p class="text-xs text-ledgerpay-steel">Exclusive discounts and fee waivers across LedgerPay products.</p>
            </div>
            <a href="{{ route('app.rewards.offers') }}" class="text-xs font-bold text-ledgerpay-evergreen hover:text-ledgerpay-navy flex items-center gap-1 transition">
                <span>View all offers</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($activeOffers as $offer)
            <div class="bg-white rounded-2xl border border-ledgerpay-fog p-5 shadow-sm flex flex-col justify-between hover:border-ledgerpay-evergreen/40 transition">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-ledgerpay-mist text-ledgerpay-navy">
                            {{ $offer['tag'] }}
                        </span>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-100 text-emerald-800">
                            {{ $offer['benefit'] }}
                        </span>
                    </div>
                    <h3 class="font-bold text-sm text-ledgerpay-navy">{{ $offer['title'] }}</h3>
                    <p class="text-xs text-ledgerpay-steel mt-1 leading-relaxed">{{ $offer['desc'] }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-ledgerpay-cloud">
                    <a href="{{ route($offer['route']) }}" class="text-xs font-bold text-ledgerpay-evergreen hover:text-ledgerpay-navy flex items-center gap-1">
                        <span>{{ $offer['cta'] }}</span>
                        <i data-lucide="chevron-right" class="w-3 h-3"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Rewards Ledger (Page 97 preview) -->
    <div class="bg-white rounded-2xl border border-ledgerpay-fog shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold font-sora text-ledgerpay-navy">Recent Rewards History</h2>
                <p class="text-xs text-ledgerpay-steel">Cashbacks and bonuses credited to your wallet balance.</p>
            </div>
            <a href="{{ route('app.rewards.history') }}" class="text-xs font-bold text-ledgerpay-evergreen hover:text-ledgerpay-navy flex items-center gap-1 transition">
                <span>View full ledger</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="divide-y divide-ledgerpay-cloud">
            @foreach($recentRewards as $item)
            <div class="py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-evergreen shrink-0">
                        @if($item['type'] === 'Referral')
                            <i data-lucide="users" class="w-5 h-5"></i>
                        @elseif($item['type'] === 'Cashback')
                            <i data-lucide="zap" class="w-5 h-5"></i>
                        @else
                            <i data-lucide="tag" class="w-5 h-5"></i>
                        @endif
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-ledgerpay-navy">{{ $item['title'] }}</div>
                        <div class="text-xs text-ledgerpay-steel">{{ $item['date'] }} · Ref: <span class="font-mono">{{ $item['ref'] }}</span></div>
                    </div>
                </div>

                <div class="text-right">
                    <div class="text-sm font-bold font-sora text-ledgerpay-evergreen">{{ $item['amount'] }}</div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                        {{ $item['status'] }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
