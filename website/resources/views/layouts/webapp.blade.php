<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-ledgerpay-mist">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — LedgerPay Web App</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('brand/favicon/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CDN with LedgerPay Brand Tokens -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ledgerpay: {
                            navy: '#101D32',
                            navy700: '#1E2D47',
                            navy800: '#15243B',
                            navy900: '#0A1322',
                            mint: '#A7F3D0',
                            mintHover: '#C8F0DE',
                            evergreen: '#0E7A5A',
                            forest: '#0A5E45',
                            fog: '#C9D1DC',
                            steel: '#6B7A90',
                            slate: '#3A4A63',
                            cloud: '#E6EBF0',
                            mist: '#F4F7F6',
                            ink: '#101D32',
                            successBg: '#E3F7EE',
                            pendingBg: '#FDF1DC',
                            pendingText: '#9A5B00',
                            error: '#C0362C',
                            errorBg: '#FDF2F2',
                        }
                    },
                    fontFamily: {
                        sora: ['Sora', 'sans-serif'],
                        sans: ['Sora', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] { display: none !important; }
        @keyframes ledgerpay-shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        .skeleton-shimmer {
            background: linear-gradient(90deg, #E6EBF0 25%, #F4F7F6 50%, #E6EBF0 75%);
            background-size: 200% 100%;
            animation: ledgerpay-shimmer 1.5s infinite ease-in-out;
        }
        .skeleton-shimmer-dark {
            background: linear-gradient(90deg, #1E2D47 25%, #2A3C5C 50%, #1E2D47 75%);
            background-size: 200% 100%;
            animation: ledgerpay-shimmer 1.5s infinite ease-in-out;
        }
    </style>
</head>
<body class="h-full font-sans antialiased text-ledgerpay-ink bg-ledgerpay-mist selection:bg-ledgerpay-mint selection:text-ledgerpay-navy"
      x-data="{ mobileNav: false, notifDrawer: false, addMoneyModal: false }">

    <div class="min-h-full flex">
        <!-- Desktop Sidebar (240px) -->
        <aside class="hidden lg:flex flex-col justify-between w-64 bg-ledgerpay-navy text-white p-5 sticky top-0 h-screen shrink-0 border-r border-ledgerpay-navy700 z-30 overflow-y-auto">
            <div class="space-y-6">
                <!-- Brand Monogram & Logo -->
                <a href="{{ route('app.dashboard') }}" class="flex items-center gap-3 px-2 py-2">
                    <svg viewBox="22 13 56 74" class="h-7 w-auto">
                        <path d="M22 13H52A26 26 0 0 1 76.39 30H22Z" fill="#FFFFFF"></path>
                        <path d="M22 36H77.83A26 26 0 0 1 73.91 53H22Z" fill="#FFFFFF"></path>
                        <path d="M22 59H68.61A26 26 0 0 1 52 65H44V87H22Z" fill="#A7F3D0"></path>
                    </svg>
                    <span class="font-bold text-2xl tracking-tight text-white font-sora">ledgerpay</span>
                </a>

                <!-- Nav Menu Links (Matching navDef from LedgerPay Web App DC) -->
                <nav class="space-y-1 text-sm">
                    <a href="{{ route('app.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.dashboard') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Overview</span>
                    </a>

                    <a href="{{ route('app.wallet.overview') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.wallet*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="wallet" class="w-4 h-4"></i>
                        <span>Wallet</span>
                    </a>

                    <a href="{{ route('app.transactions.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.transactions*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="history" class="w-4 h-4"></i>
                        <span>Transactions</span>
                    </a>

                    <a href="{{ route('app.rewards.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.rewards*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="gift" class="w-4 h-4 text-ledgerpay-mint"></i>
                        <span>Rewards & Offers</span>
                    </a>

                    <a href="{{ route('app.banking.transfer') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.banking.transfer*') || request()->routeIs('app.banking.ledgerpay*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Transfers</span>
                    </a>

                    <a href="{{ route('app.services.airtime') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.services.*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="layout-grid" class="w-4 h-4"></i>
                        <span>Pay Bills</span>
                    </a>

                    <a href="{{ route('app.social.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.social.*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="sparkles" class="w-4 h-4 text-ledgerpay-mint"></i>
                        <span>Social Boost</span>
                    </a>

                    <a href="{{ route('app.cards.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.cards.*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                        <span>Virtual Cards</span>
                    </a>

                    <a href="{{ route('app.numbers.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.numbers.*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="smartphone" class="w-4 h-4"></i>
                        <span>Virtual Numbers</span>
                    </a>

                    <a href="{{ route('app.products.explore') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.products.*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="package" class="w-4 h-4"></i>
                        <span>Products Hub</span>
                    </a>

                    <a href="{{ route('app.banking.accounts') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.banking.accounts*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="landmark" class="w-4 h-4"></i>
                        <span>Bank Accounts</span>
                    </a>

                    <a href="{{ route('app.banking.beneficiaries') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.banking.beneficiaries*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span>Beneficiaries</span>
                    </a>

                    <a href="{{ route('app.notifications') }}" class="flex items-center justify-between px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.notifications') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <div class="flex items-center gap-3">
                            <i data-lucide="bell" class="w-4 h-4"></i>
                            <span>Notifications</span>
                        </div>
                        @php
                            $unreadSidebar = \App\Models\UserNotification::where('user_id', auth()->id())->whereNull('read_at')->count();
                        @endphp
                        @if($unreadSidebar > 0)
                            <span class="px-1.5 py-0.5 text-[10px] font-bold bg-ledgerpay-error text-white rounded-full">
                                {{ $unreadSidebar }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('app.wallet.limits') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.wallet.limits') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="shield-alert" class="w-4 h-4"></i>
                        <span>Limits & KYC</span>
                    </a>

                    <a href="{{ route('app.wallet.statements') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.wallet.statements') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>Statements</span>
                    </a>

                    <a href="{{ route('app.settings.profile') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.settings*') || request()->routeIs('app.complete-profile') || request()->routeIs('app.2fa') || request()->routeIs('app.sessions') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        <span>Settings & Profile</span>
                    </a>

                    <a href="{{ route('app.support.help') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition {{ request()->routeIs('app.support*') ? 'bg-ledgerpay-navy700 text-ledgerpay-mint' : 'text-ledgerpay-fog hover:text-white hover:bg-ledgerpay-navy700' }}">
                        <i data-lucide="help-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
                        <span>Help & Support</span>
                    </a>
                </nav>
            </div>

            <!-- Bottom User & Tier Card -->
            <div class="space-y-3 pt-4 border-t border-ledgerpay-navy700">
                <!-- Tier Progress Card -->
                <div class="p-3 bg-ledgerpay-navy700 rounded-2xl space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-ledgerpay-fog">Tier {{ auth()->user()->kyc_tier ?? 1 }} Verification</span>
                        <span class="font-bold text-ledgerpay-mint uppercase text-[10px]">{{ auth()->user()->kyc_status ?? 'Tier 1' }}</span>
                    </div>
                    <div class="flex gap-1 h-1.5 bg-ledgerpay-navy900 rounded-full overflow-hidden">
                        <div class="bg-ledgerpay-mint h-full rounded-full w-1/3"></div>
                        <div class="{{ (auth()->user()->kyc_tier ?? 1) >= 2 ? 'bg-ledgerpay-mint' : 'bg-ledgerpay-navy800' }} h-full rounded-full w-1/3"></div>
                        <div class="{{ (auth()->user()->kyc_tier ?? 1) >= 3 ? 'bg-ledgerpay-mint' : 'bg-ledgerpay-navy800' }} h-full rounded-full w-1/3"></div>
                    </div>
                    <a href="{{ route('app.kyc') }}" class="block text-center text-xs font-bold text-ledgerpay-mint hover:underline pt-1">
                        Upgrade Tier &rarr;
                    </a>
                </div>

                <!-- Log Out Form -->
                <form action="{{ route('app.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-ledgerpay-fog hover:text-white rounded-xl hover:bg-ledgerpay-navy700 transition">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Log out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Column Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Dashboard Header (matches brand Web App DC sticky header) -->
            <header class="sticky top-0 z-20 bg-ledgerpay-mist border-b border-ledgerpay-cloud px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 flex-1 max-w-lg">
                    <button @click="mobileNav = true" class="lg:hidden p-2 text-ledgerpay-navy rounded-lg hover:bg-white" aria-label="Open mobile menu">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>

                    <!-- Global Search Box -->
                    <form action="{{ route('app.search') }}" method="GET" class="relative w-full">
                        <i data-lucide="search" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3"></i>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search transactions, people, bills (Press Enter)..."
                               class="w-full pl-10 pr-4 py-2 bg-white border border-ledgerpay-cloud rounded-full text-xs text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen shadow-sm">
                    </form>
                </div>

                <!-- Right Quick Controls -->
                <div class="flex items-center gap-3">
                    <!-- Notification Bell Drawer Toggle -->
                    <button @click="notifDrawer = true" title="Notifications"
                            class="relative w-9 h-9 rounded-full bg-white border border-ledgerpay-cloud flex items-center justify-center text-ledgerpay-navy hover:bg-ledgerpay-successBg transition shadow-sm">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        @if(($unreadSidebar ?? 0) > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-ledgerpay-error"></span>
                        @endif
                    </button>

                    <!-- Quick Add Money Button -->
                    <a href="{{ route('app.wallet.add-money') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-ledgerpay-navy text-white hover:bg-ledgerpay-navy700 transition">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Add Money</span>
                    </a>

                    <!-- User Initials Avatar Pill -->
                    <a href="{{ route('app.complete-profile') }}" title="{{ auth()->user()->name }}"
                       class="w-9 h-9 rounded-full bg-ledgerpay-mint text-ledgerpay-navy font-bold font-sora text-xs flex items-center justify-center shadow-sm border border-emerald-300">
                        {{ auth()->user()->initials ?? 'PT' }}
                    </a>
                </div>
            </header>

            <!-- Main Page Content -->
            <main class="flex-1 p-4 sm:p-8 max-w-7xl mx-auto w-full">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Slide-out Notification Drawer (matches brand DC Drawer Notifications) -->
    <div x-show="notifDrawer" x-cloak class="relative z-50" role="dialog" aria-modal="true">
        <div x-show="notifDrawer"
             x-transition:enter="transition-opacity ease-linear duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/50 backdrop-blur-sm"
             @click="notifDrawer = false"></div>

        <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
            <div x-show="notifDrawer"
                 x-transition:enter="transform transition ease-in-out duration-300"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in-out duration-300"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="w-screen max-w-md bg-white shadow-2xl flex flex-col justify-between">

                <div class="p-6 border-b border-ledgerpay-cloud flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold font-sora text-ledgerpay-navy">Notifications</h2>
                        <p class="text-xs text-ledgerpay-steel mt-0.5">Stay updated with transactions and alerts.</p>
                    </div>
                    <button @click="notifDrawer = false" class="w-8 h-8 rounded-full bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-steel hover:text-ledgerpay-navy">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto divide-y divide-ledgerpay-cloud">
                    @php
                        $drawerNotifs = \App\Models\UserNotification::where('user_id', auth()->id())->latest()->take(10)->get();
                    @endphp
                    @forelse($drawerNotifs as $notif)
                        <div class="p-4 sm:p-5 hover:bg-ledgerpay-mist/50 transition flex items-start gap-3.5 {{ $notif->is_unread ? 'bg-ledgerpay-successBg/20' : '' }}">
                            <div class="w-9 h-9 rounded-full shrink-0 flex items-center justify-center {{ $notif->category === 'transfers' ? 'bg-ledgerpay-successBg text-ledgerpay-evergreen' : ($notif->category === 'security' ? 'bg-amber-100 text-amber-700' : 'bg-ledgerpay-cloud text-ledgerpay-navy') }}">
                                @if($notif->category === 'transfers')
                                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                                @elseif($notif->category === 'security')
                                    <i data-lucide="shield-alert" class="w-4 h-4"></i>
                                @else
                                    <i data-lucide="bell" class="w-4 h-4"></i>
                                @endif
                            </div>
                            <div class="flex-1 text-xs">
                                <div class="font-bold text-ledgerpay-navy font-sora">{{ $notif->title }}</div>
                                <div class="text-ledgerpay-slate mt-0.5 leading-relaxed">{{ $notif->message }}</div>
                                <div class="text-[11px] text-ledgerpay-steel mt-1.5 flex items-center gap-2">
                                    <span>{{ $notif->created_at->diffForHumans() }}</span>
                                    @if($notif->action_url)
                                        <a href="{{ $notif->action_url }}" class="text-ledgerpay-evergreen font-bold hover:underline">View details &rarr;</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center text-ledgerpay-steel text-xs">
                            <i data-lucide="bell-off" class="w-8 h-8 mx-auto text-ledgerpay-fog mb-2"></i>
                            No notifications at this time.
                        </div>
                    @endforelse
                </div>

                <div class="p-4 border-t border-ledgerpay-cloud bg-ledgerpay-mist flex items-center justify-between text-xs">
                    <form action="{{ route('app.notifications.read-all') }}" method="POST">
                        @csrf
                        <button type="submit" class="font-bold text-ledgerpay-evergreen hover:underline">Mark all as read</button>
                    </form>
                    <a href="{{ route('app.notifications') }}" class="font-bold text-ledgerpay-navy hover:underline">Open Notification Center &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Brand Flash Alert (Toast - matches LedgerPay Web App DC) -->
    @if(session('flash_success') || session('success') || session('status') || session('flash_error') || session('error') || $errors->any())
        <div x-data="{ show: true }"
             x-show="show"
             x-init="setTimeout(() => show = false, 4500)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-6 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-6 scale-95"
             class="fixed left-1/2 top-6 -translate-x-1/2 z-50 flex items-center gap-2.5 px-5 py-3 rounded-full bg-ledgerpay-navy text-white text-sm font-medium shadow-2xl border border-ledgerpay-navy700 pointer-events-auto">
            @if(session('flash_error') || session('error'))
                <span class="text-red-400 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                </span>
                <span>{{ session('flash_error') ?? session('error') }}</span>
            @elseif($errors->any())
                <span class="text-red-400 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                </span>
                <span>{{ $errors->first() }}</span>
            @elseif(session('status'))
                <span class="text-ledgerpay-mint flex items-center justify-center shrink-0">
                    <i data-lucide="info" class="w-4 h-4"></i>
                </span>
                <span>{{ session('status') }}</span>
            @else
                <span class="text-ledgerpay-mint flex items-center justify-center shrink-0">
                    <i data-lucide="check" class="w-4 h-4"></i>
                </span>
                <span>{{ session('flash_success') ?? session('success') }}</span>
            @endif
            <button @click="show = false" class="ml-2 text-ledgerpay-fog hover:text-white p-0.5 rounded-full" aria-label="Close notification">
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        </div>
    @endif

    <!-- Mobile Slideover Navigation -->
    <div x-show="mobileNav" x-cloak class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
        <div x-show="mobileNav" class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="mobileNav = false"></div>
        <div class="fixed inset-0 flex">
            <div x-show="mobileNav" class="relative mr-auto w-72 bg-ledgerpay-navy h-full shadow-2xl p-6 flex flex-col justify-between overflow-y-auto">
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-xl text-white font-sora">ledgerpay</span>
                        <button @click="mobileNav = false" class="text-white p-1">
                            <i data-lucide="x" class="w-6 h-6"></i>
                        </button>
                    </div>

                    <nav class="space-y-1.5 text-sm">
                        <a href="{{ route('app.dashboard') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Overview</span>
                        </a>
                        <a href="{{ route('app.wallet.overview') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="wallet" class="w-4 h-4"></i>
                            <span>Wallet</span>
                        </a>
                        <a href="{{ route('app.transactions.index') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="history" class="w-4 h-4"></i>
                            <span>Transactions</span>
                        </a>
                        <a href="{{ route('app.rewards.dashboard') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="gift" class="w-4 h-4 text-ledgerpay-mint"></i>
                            <span>Rewards & Offers</span>
                        </a>
                        <a href="{{ route('app.banking.transfer') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Transfers</span>
                        </a>
                        <a href="{{ route('app.services.airtime') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="layout-grid" class="w-4 h-4"></i>
                            <span>Pay Bills</span>
                        </a>
                        <a href="{{ route('app.social.dashboard') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="sparkles" class="w-4 h-4 text-ledgerpay-mint"></i>
                            <span>Social Boost</span>
                        </a>
                        <a href="{{ route('app.cards.dashboard') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="credit-card" class="w-4 h-4"></i>
                            <span>Virtual Cards</span>
                        </a>
                        <a href="{{ route('app.numbers.dashboard') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="smartphone" class="w-4 h-4"></i>
                            <span>Virtual Numbers</span>
                        </a>
                        <a href="{{ route('app.products.explore') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="package" class="w-4 h-4"></i>
                            <span>Products Hub</span>
                        </a>
                        <a href="{{ route('app.banking.accounts') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="landmark" class="w-4 h-4"></i>
                            <span>Bank Accounts</span>
                        </a>
                        <a href="{{ route('app.banking.beneficiaries') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="users" class="w-4 h-4"></i>
                            <span>Beneficiaries</span>
                        </a>
                        <a href="{{ route('app.wallet.limits') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="shield-alert" class="w-4 h-4"></i>
                            <span>Limits & KYC</span>
                        </a>
                        <a href="{{ route('app.wallet.statements') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                            <span>Statements</span>
                        </a>
                        <a href="{{ route('app.settings.profile') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="settings" class="w-4 h-4"></i>
                            <span>Settings & Profile</span>
                        </a>
                        <a href="{{ route('app.support.help') }}" class="flex items-center gap-3 px-3 py-2 text-ledgerpay-fog hover:text-white rounded-lg">
                            <i data-lucide="help-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
                            <span>Help & Support</span>
                        </a>
                    </nav>
                </div>

                <form action="{{ route('app.logout') }}" method="POST" class="pt-4 border-t border-ledgerpay-navy700">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 text-xs text-ledgerpay-fog hover:text-white py-2">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }

            // Global action button loading helper
            window.setButtonLoading = function(btn, isLoading, loadingText) {
                if (!btn) return;
                if (isLoading) {
                    if (btn.disabled) return;
                    btn.dataset.origHtml = btn.innerHTML;
                    btn.style.minWidth = btn.offsetWidth + 'px';
                    btn.style.minHeight = btn.offsetHeight + 'px';
                    btn.disabled = true;
                    btn.setAttribute('aria-busy', 'true');
                    btn.classList.add('opacity-75', 'cursor-not-allowed', 'pointer-events-none');
                    
                    const text = loadingText || btn.dataset.loadingText || 'Please wait...';
                    btn.innerHTML = `<span class="inline-flex items-center justify-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-current shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span>${text}</span>
                    </span>`;
                } else {
                    if (btn.dataset.origHtml) {
                        btn.innerHTML = btn.dataset.origHtml;
                        delete btn.dataset.origHtml;
                    }
                    btn.disabled = false;
                    btn.removeAttribute('aria-busy');
                    btn.classList.remove('opacity-75', 'cursor-not-allowed', 'pointer-events-none');
                    if (window.lucide) lucide.createIcons();
                }
            };

            // Automatic submit loading on all action forms
            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (!form || form.dataset.noLoading) return;
                if (form.checkValidity && !form.checkValidity()) return;

                const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    window.setButtonLoading(submitBtn, true);
                }
            });

            // Restore buttons on BFCache navigation
            window.addEventListener('pageshow', () => {
                document.querySelectorAll('button[disabled], input[disabled]').forEach(btn => {
                    if (btn.dataset.origHtml) {
                        window.setButtonLoading(btn, false);
                    }
                });
            });
        });
    </script>
</body>
</html>
