@extends('layouts.webapp')

@section('title', 'Social Boost — Creator & Business Growth — Paytrel')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-paytrel-navy">Dashboard</a>
                <span>/</span>
                <span class="text-paytrel-evergreen">Social Boost</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
                Social Boost Dashboard
            </h1>
            <p class="text-xs text-paytrel-steel mt-0.5">
                Legitimate audience discovery and compliant content distribution for creators, influencers and brands.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.social.platforms') }}" class="px-4 py-2.5 rounded-full bg-white border border-paytrel-fog text-paytrel-navy font-bold text-xs hover:bg-paytrel-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="grid" class="w-4 h-4 text-paytrel-evergreen"></i>
                <span>Explore Platforms</span>
            </a>
            <a href="{{ route('app.social.create-order') }}" class="px-4 py-2.5 rounded-full bg-paytrel-navy text-white font-bold text-xs hover:bg-paytrel-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="sparkles" class="w-4 h-4 text-paytrel-mint"></i>
                <span>Launch Campaign</span>
            </a>
        </div>
    </div>

    <!-- Compliant Trust Banner -->
    <div class="p-5 rounded-3xl bg-gradient-to-r from-paytrel-navy via-paytrel-navy700 to-paytrel-navy text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-md relative overflow-hidden">
        <div class="space-y-1 relative z-10">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-paytrel-mint text-paytrel-navy font-mono">
                    100% Policy-Compliant
                </span>
                <span class="text-xs font-semibold text-paytrel-fog">Never asks for password</span>
            </div>
            <h2 class="text-lg font-bold font-sora text-white">Algorithmic Distribution & Organic Reach</h2>
            <p class="text-xs text-paytrel-fog max-w-2xl">
                We distribute your public content through high-authority creator syndication and targeted discovery networks. No bots, no password requirements, zero risk of account strikes.
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0 relative z-10">
            <a href="{{ route('app.social.catalogue') }}" class="px-4 py-2 rounded-full bg-paytrel-mint hover:bg-emerald-200 text-paytrel-navy font-bold text-xs transition shadow-sm">
                Browse Catalogue
            </a>
        </div>
    </div>

    <!-- Stats Quick Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 bg-white rounded-3xl border border-paytrel-fog shadow-sm space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-paytrel-steel">Active Campaigns</span>
            <div class="text-2xl font-bold font-sora font-mono text-paytrel-navy">{{ $activeOrders->count() }}</div>
            <span class="text-[10px] text-paytrel-evergreen font-semibold">Live in progress</span>
        </div>
        <div class="p-5 bg-white rounded-3xl border border-paytrel-fog shadow-sm space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-paytrel-steel">Completed Orders</span>
            <div class="text-2xl font-bold font-sora font-mono text-paytrel-navy">{{ $completedOrdersCount }}</div>
            <span class="text-[10px] text-paytrel-steel">100% delivery SLA</span>
        </div>
        <div class="p-5 bg-white rounded-3xl border border-paytrel-fog shadow-sm space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-paytrel-steel">Total Marketing Spent</span>
            <div class="text-2xl font-bold font-sora font-mono text-paytrel-navy">₦{{ number_format($totalSpent, 2) }}</div>
            <span class="text-[10px] text-paytrel-steel">From wallet</span>
        </div>
        <div class="p-5 bg-white rounded-3xl border border-paytrel-fog shadow-sm space-y-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-paytrel-steel">Wallet Available</span>
            <div class="text-2xl font-bold font-sora font-mono text-paytrel-evergreen">₦{{ number_format($user->wallet_balance, 2) }}</div>
            <a href="{{ route('app.wallet.bank-transfer') }}" class="text-[10px] text-paytrel-navy font-bold hover:underline">+ Top up</a>
        </div>
    </div>

    <!-- Supported Platforms Grid -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-sora font-bold text-base text-paytrel-navy">Supported Networks & Creators</h2>
            <a href="{{ route('app.social.platforms') }}" class="text-xs text-paytrel-evergreen font-bold hover:underline">View All Platforms &rarr;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($platforms as $pName => $p)
                <a href="{{ route('app.social.catalogue', ['platform' => $pName]) }}"
                   class="p-4 bg-white rounded-3xl border border-paytrel-fog hover:border-paytrel-mint shadow-sm hover:shadow-md transition flex flex-col items-center text-center space-y-2 group">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-white shadow-sm group-hover:scale-105 transition"
                         style="background-color: {{ $p['color'] }};">
                        <i data-lucide="{{ $p['icon'] }}" class="w-6 h-6"></i>
                    </div>
                    <span class="font-bold text-xs text-paytrel-navy group-hover:text-paytrel-evergreen transition">{{ $pName }}</span>
                    <span class="text-[10px] text-paytrel-steel">{{ count($p['services']) }} Services</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Active Orders Tracking & Recent History (2 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Live Active Tracker (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-paytrel-fog shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-paytrel-evergreen animate-ping"></span>
                    <h3 class="font-sora font-bold text-base text-paytrel-navy">Live Campaigns Progress</h3>
                </div>
                <a href="{{ route('app.social.order-history') }}" class="text-xs text-paytrel-evergreen font-bold hover:underline">Full History</a>
            </div>

            @if($activeOrders->isEmpty())
                <div class="py-10 text-center space-y-3">
                    <div class="w-12 h-12 rounded-full bg-paytrel-mist flex items-center justify-center mx-auto text-paytrel-steel">
                        <i data-lucide="rocket" class="w-6 h-6"></i>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-paytrel-navy">No active promotional campaigns</p>
                        <p class="text-[11px] text-paytrel-steel">Launch a new campaign for Instagram, TikTok, YouTube, X, or Spotify.</p>
                    </div>
                    <a href="{{ route('app.social.create-order') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-paytrel-navy text-white font-bold text-xs hover:bg-paytrel-navy700 transition">
                        <span>Launch Campaign</span>
                        <i data-lucide="plus" class="w-3.5 h-3.5 text-paytrel-mint"></i>
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($activeOrders as $ao)
                        <div class="p-4 rounded-2xl bg-paytrel-mist border border-paytrel-fog space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-xs text-paytrel-navy">{{ $ao->platform }}</span>
                                    <span class="text-[11px] text-paytrel-steel">&bull; {{ $ao->package_name }}</span>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $ao->status }}
                                </span>
                            </div>

                            <!-- Progress Bar -->
                            <div class="space-y-1">
                                <div class="flex justify-between text-[11px]">
                                    <span class="text-paytrel-steel">Quantity: {{ number_format($ao->quantity) }}</span>
                                    <span class="font-bold font-mono text-paytrel-navy">{{ $ao->progress_pct }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-paytrel-fog overflow-hidden">
                                    <div class="h-full bg-paytrel-evergreen rounded-full transition-all duration-500" style="width: {{ $ao->progress_pct }}%;"></div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-xs pt-1">
                                <span class="font-mono text-[10px] text-paytrel-steel select-all">{{ $ao->order_ref }}</span>
                                <a href="{{ route('app.social.tracking', $ao->order_ref) }}" class="font-bold text-paytrel-navy hover:text-paytrel-evergreen flex items-center gap-1 text-[11px]">
                                    <span>Track Live</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Quick Launch & Shortcuts (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Fast Package Launcher -->
            <div class="bg-white rounded-3xl p-6 border border-paytrel-fog shadow-sm space-y-4">
                <h3 class="font-sora font-bold text-sm text-paytrel-navy">Quick Launch Picks</h3>

                <div class="space-y-2.5 text-xs">
                    <a href="{{ route('app.social.create-order', ['platform' => 'Instagram', 'service' => 'profile_discovery']) }}"
                       class="p-3 rounded-2xl border border-paytrel-fog hover:border-paytrel-mint flex items-center justify-between transition group">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-pink-500 text-white flex items-center justify-center">
                                <i data-lucide="instagram" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <div class="font-bold text-paytrel-navy group-hover:text-paytrel-evergreen">Instagram Profile Discovery</div>
                                <div class="text-[10px] text-paytrel-steel">From ₦4,500 / 1k accounts</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-paytrel-steel group-hover:translate-x-0.5 transition"></i>
                    </a>

                    <a href="{{ route('app.social.create-order', ['platform' => 'TikTok', 'service' => 'video_views']) }}"
                       class="p-3 rounded-2xl border border-paytrel-fog hover:border-paytrel-mint flex items-center justify-between transition group">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-black text-white flex items-center justify-center">
                                <i data-lucide="music" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <div class="font-bold text-paytrel-navy group-hover:text-paytrel-evergreen">TikTok FYP Algorithmic Push</div>
                                <div class="text-[10px] text-paytrel-steel">From ₦750 / 1k views</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-paytrel-steel group-hover:translate-x-0.5 transition"></i>
                    </a>

                    <a href="{{ route('app.social.create-order', ['platform' => 'YouTube', 'service' => 'channel_subs']) }}"
                       class="p-3 rounded-2xl border border-paytrel-fog hover:border-paytrel-mint flex items-center justify-between transition group">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-red-600 text-white flex items-center justify-center">
                                <i data-lucide="youtube" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <div class="font-bold text-paytrel-navy group-hover:text-paytrel-evergreen">YouTube Verified Channel Growth</div>
                                <div class="text-[10px] text-paytrel-steel">Monetization safe & high retention</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-paytrel-steel group-hover:translate-x-0.5 transition"></i>
                    </a>
                </div>
            </div>

            <!-- Guarantee Policy -->
            <div class="p-5 rounded-3xl bg-paytrel-mist border border-paytrel-fog space-y-2">
                <div class="flex items-center gap-2 text-paytrel-navy font-bold text-xs">
                    <i data-lucide="shield-check" class="w-4 h-4 text-paytrel-evergreen"></i>
                    <span>Compliance & Privacy Commitment</span>
                </div>
                <p class="text-[11px] text-paytrel-steel leading-relaxed">
                    Orders strictly distribute public links through compliant ad discovery and influencer networks. We do not provide or endorse illegitimate artificial engagement.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
