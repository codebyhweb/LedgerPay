@extends('layouts.webapp')

@section('title', 'Notifications — LedgerPay')

@section('content')
    <div class="space-y-6 max-w-4xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">Alerts & Updates</span>
                <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                    Notifications
                </h1>
                <p class="text-xs text-ledgerpay-steel mt-0.5">
                    Real-time transaction alerts, login notifications, and system bulletins.
                </p>
            </div>

            <form action="{{ route('app.notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-full bg-white border border-ledgerpay-cloud text-ledgerpay-navy text-xs font-bold hover:bg-ledgerpay-mist transition shadow-sm flex items-center gap-1.5">
                    <i data-lucide="check-check" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                    <span>Mark all as read</span>
                </button>
            </form>
        </div>

        <!-- Filter Tabs (Matching Brand DC Notifications) -->
        <div class="flex gap-2 overflow-x-auto pb-1 text-xs font-semibold">
            <a href="{{ route('app.notifications', ['category' => 'all']) }}"
               class="px-4 py-2 rounded-full transition {{ $currentCategory === 'all' ? 'bg-ledgerpay-navy text-white' : 'bg-white text-ledgerpay-steel border border-ledgerpay-cloud hover:text-ledgerpay-navy' }}">
                All Notifications
            </a>
            <a href="{{ route('app.notifications', ['category' => 'transfers']) }}"
               class="px-4 py-2 rounded-full transition {{ $currentCategory === 'transfers' ? 'bg-ledgerpay-navy text-white' : 'bg-white text-ledgerpay-steel border border-ledgerpay-cloud hover:text-ledgerpay-navy' }}">
                Transfers
            </a>
            <a href="{{ route('app.notifications', ['category' => 'security']) }}"
               class="px-4 py-2 rounded-full transition {{ $currentCategory === 'security' ? 'bg-ledgerpay-navy text-white' : 'bg-white text-ledgerpay-steel border border-ledgerpay-cloud hover:text-ledgerpay-navy' }}">
                Security
            </a>
            <a href="{{ route('app.notifications', ['category' => 'wallet']) }}"
               class="px-4 py-2 rounded-full transition {{ $currentCategory === 'wallet' ? 'bg-ledgerpay-navy text-white' : 'bg-white text-ledgerpay-steel border border-ledgerpay-cloud hover:text-ledgerpay-navy' }}">
                Wallet Inflows
            </a>
            <a href="{{ route('app.notifications', ['category' => 'promo']) }}"
               class="px-4 py-2 rounded-full transition {{ $currentCategory === 'promo' ? 'bg-ledgerpay-navy text-white' : 'bg-white text-ledgerpay-steel border border-ledgerpay-cloud hover:text-ledgerpay-navy' }}">
                Announcements
            </a>
        </div>

        <!-- Notifications List -->
        <div class="bg-white rounded-3xl border border-ledgerpay-cloud shadow-sm overflow-hidden divide-y divide-ledgerpay-cloud">
            @forelse($notifications as $notif)
                <div class="p-5 sm:p-6 flex items-start gap-4 hover:bg-ledgerpay-mist/40 transition {{ $notif->is_unread ? 'bg-ledgerpay-successBg/15' : '' }}">
                    <div class="w-10 h-10 rounded-2xl shrink-0 flex items-center justify-center {{ $notif->category === 'transfers' ? 'bg-ledgerpay-successBg text-ledgerpay-evergreen' : ($notif->category === 'security' ? 'bg-amber-100 text-amber-700' : 'bg-ledgerpay-mist text-ledgerpay-navy') }}">
                        @if($notif->category === 'transfers')
                            <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                        @elseif($notif->category === 'security')
                            <i data-lucide="shield-alert" class="w-5 h-5"></i>
                        @elseif($notif->category === 'wallet')
                            <i data-lucide="arrow-down-left" class="w-5 h-5"></i>
                        @else
                            <i data-lucide="bell" class="w-5 h-5"></i>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-sm font-bold font-sora text-ledgerpay-navy">{{ $notif->title }}</h4>
                            <span class="text-[11px] text-ledgerpay-steel shrink-0">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-ledgerpay-slate mt-1 leading-relaxed">
                            {{ $notif->message }}
                        </p>

                        @if($notif->action_url)
                            <div class="mt-2.5">
                                <a href="{{ $notif->action_url }}" class="inline-flex items-center gap-1 text-xs font-bold text-ledgerpay-evergreen hover:underline">
                                    <span>View receipt / details</span>
                                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-16 text-center text-ledgerpay-steel text-xs space-y-2">
                    <i data-lucide="bell-off" class="w-10 h-10 mx-auto text-ledgerpay-fog"></i>
                    <p class="font-bold text-sm text-ledgerpay-navy">No notifications found</p>
                    <p class="text-ledgerpay-steel">You're completely caught up with all alerts.</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="pt-2">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
@endsection
