<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LedgerPay — Everyday money, made calm')</title>
    <meta name="description" content="@yield('meta_description', 'Pay transfers and everyday bills in seconds, plan ahead with clear balances, and keep every naira accounted for.')">

    <!-- OpenGraph / Social Meta -->
    <meta property="og:title" content="@yield('title', 'LedgerPay — Everyday money, made calm')">
    <meta property="og:description" content="@yield('meta_description', 'The wallet that keeps your money in view. Transfers and everyday bills with verified receipts.')">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('brand/app-icon/ledgerpay-app-icon-1024.svg') }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('brand/favicon/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ledgerpay: {
                            navy: '#101D32',
                            mint: '#A7F3D0',
                            evergreen: '#0E7A5A',
                            ink: '#101D32',
                            navy900: '#0A1322',
                            navy700: '#1E2D47',
                            slate: '#3A4A63',
                            steel: '#6B7A90',
                            fog: '#C9D1DC',
                            cloud: '#E6EBF0',
                            mist: '#F4F7F6',
                            successBg: '#E3F7EE',
                            warningBg: '#FDF1DC',
                            errorBg: '#FBE7E5',
                            error: '#C0362C',
                        }
                    },
                    fontFamily: {
                        sora: ['Sora', 'system-ui', 'sans-serif'],
                        sans: ['Sora', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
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
<body class="bg-ledgerpay-mist text-ledgerpay-ink font-sans antialiased selection:bg-ledgerpay-mint selection:text-ledgerpay-navy min-h-screen flex flex-col" x-data="{ sidebarOpen: false }">

    <!-- Corporate Header -->
    <header class="sticky top-0 z-40 bg-ledgerpay-navy border-b border-ledgerpay-navy700 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <svg viewBox="22 13 56 74" class="h-8 w-auto">
                    <path d="M22 13H52A26 26 0 0 1 76.39 30H22Z" fill="#FFFFFF"></path>
                    <path d="M22 36H77.83A26 26 0 0 1 73.91 53H22Z" fill="#FFFFFF"></path>
                    <path d="M22 59H68.61A26 26 0 0 1 52 65H44V87H22Z" fill="#A7F3D0"></path>
                </svg>
                <span class="font-bold text-2xl tracking-tight text-white -mt-1 font-sora">ledgerpay</span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-ledgerpay-fog">
                <a href="{{ route('home') }}" class="transition hover:text-white {{ request()->routeIs('home') ? 'text-white font-semibold' : 'text-ledgerpay-fog' }}">
                    Home
                </a>

                <!-- Products Dropdown -->
                <div class="relative group">
                    <button class="flex items-center gap-1.5 transition hover:text-white text-ledgerpay-fog group-hover:text-white py-2">
                        <span>Products</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-ledgerpay-steel group-hover:text-white group-hover:rotate-180 transition-transform duration-200"></i>
                    </button>
                    <div class="absolute left-0 mt-1 w-72 bg-ledgerpay-navy border border-ledgerpay-navy700 rounded-2xl shadow-xl py-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-150 z-50">
                        <a href="{{ route('products.wallet') }}" class="flex items-start gap-3 px-4 py-2.5 hover:bg-ledgerpay-navy700 text-white transition">
                            <i data-lucide="wallet" class="w-5 h-5 text-ledgerpay-mint shrink-0 mt-0.5"></i>
                            <div>
                                <div class="font-semibold text-sm">LedgerPay Wallet</div>
                                <div class="text-xs text-ledgerpay-steel">Balances & virtual accounts</div>
                            </div>
                        </a>
                        <a href="{{ route('products.transfers') }}" class="flex items-start gap-3 px-4 py-2.5 hover:bg-ledgerpay-navy700 text-white transition">
                            <i data-lucide="send" class="w-5 h-5 text-ledgerpay-mint shrink-0 mt-0.5"></i>
                            <div>
                                <div class="font-semibold text-sm">Money Transfers</div>
                                <div class="text-xs text-ledgerpay-steel">Instant NIP bank settlement</div>
                            </div>
                        </a>
                        <a href="{{ route('products.bills') }}" class="flex items-start gap-3 px-4 py-2.5 hover:bg-ledgerpay-navy700 text-white transition">
                            <i data-lucide="receipt" class="w-5 h-5 text-ledgerpay-mint shrink-0 mt-0.5"></i>
                            <div>
                                <div class="font-semibold text-sm">Bill Payments</div>
                                <div class="text-xs text-ledgerpay-steel">Airtime, data, electricity & cable</div>
                            </div>
                        </a>
                        <div class="border-t border-ledgerpay-navy700 my-1"></div>
                        <a href="{{ route('products') }}" class="flex items-center justify-between px-4 py-2 text-xs font-semibold text-ledgerpay-mint hover:bg-ledgerpay-navy700 transition">
                            <span>All Products Overview</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

                <!-- Company Dropdown -->
                <div class="relative group">
                    <button class="flex items-center gap-1.5 transition hover:text-white text-ledgerpay-fog group-hover:text-white py-2">
                        <span>Company</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-ledgerpay-steel group-hover:text-white group-hover:rotate-180 transition-transform duration-200"></i>
                    </button>
                    <div class="absolute left-0 mt-1 w-56 bg-ledgerpay-navy border border-ledgerpay-navy700 rounded-2xl shadow-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-150 z-50">
                        <a href="{{ route('about') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">About LedgerPay</a>
                        <a href="{{ route('careers') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">Careers</a>
                        <a href="{{ route('partnerships') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">Partnerships</a>
                        <a href="{{ route('referral') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">Referral Programme</a>
                    </div>
                </div>

                <!-- Resources Dropdown -->
                <div class="relative group">
                    <button class="flex items-center gap-1.5 transition hover:text-white text-ledgerpay-fog group-hover:text-white py-2">
                        <span>Resources</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-ledgerpay-steel group-hover:text-white group-hover:rotate-180 transition-transform duration-200"></i>
                    </button>
                    <div class="absolute left-0 mt-1 w-64 bg-ledgerpay-navy border border-ledgerpay-navy700 rounded-2xl shadow-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-150 z-50">
                        <a href="{{ route('blog.index') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">Newsroom & Blog</a>
                        <a href="{{ route('faqs') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">Frequently Asked Questions</a>
                        <a href="{{ route('security') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">Security & Architecture</a>
                        <a href="{{ route('fees') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">Fees & Limits</a>
                        <a href="{{ route('compliance') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">Compliance & Legal</a>
                    </div>
                </div>

                <!-- Support Dropdown -->
                <div class="relative group">
                    <button class="flex items-center gap-1.5 transition hover:text-white text-ledgerpay-fog group-hover:text-white py-2">
                        <span>Support</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-ledgerpay-steel group-hover:text-white group-hover:rotate-180 transition-transform duration-200"></i>
                    </button>
                    <div class="absolute right-0 mt-1 w-64 bg-ledgerpay-navy border border-ledgerpay-navy700 rounded-2xl shadow-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-150 z-50">
                        <a href="{{ route('help') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">Help Center</a>
                        <a href="{{ route('contact') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-white text-sm">Contact Support</a>
                        <a href="{{ route('report-issue') }}" class="block px-4 py-2 hover:bg-ledgerpay-navy700 text-red-300 hover:text-white">
                            <span class="font-semibold">Report a Transaction Issue</span>
                            <div class="text-xs text-ledgerpay-steel">Direct dispute resolution</div>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Right CTAs -->
            <div class="hidden lg:flex items-center gap-6">
                <a href="{{ route('app.login') }}" class="text-sm font-medium text-ledgerpay-fog hover:text-white transition py-2">
                    Log in
                </a>
                <a href="{{ route('app.register') }}" class="inline-flex items-center justify-center px-6 py-2.5 rounded-full text-sm font-semibold text-ledgerpay-navy bg-ledgerpay-mint hover:bg-emerald-200 transition shadow-sm font-sora">
                    Sign Up
                </a>
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="lg:hidden flex items-center">
                <button @click="sidebarOpen = true" class="text-white p-2 rounded-lg hover:bg-ledgerpay-navy700 focus:outline-none" aria-label="Open Sidebar Menu">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Off-Canvas Sidebar Menu -->
    <div x-show="sidebarOpen" x-cloak class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-black/70 backdrop-blur-sm"></div>

        <div class="fixed inset-0 flex justify-end">
            <!-- Sidebar Panel -->
            <div x-show="sidebarOpen"
                 x-transition:enter="transition ease-in-out duration-300 transform"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="relative ml-auto w-full max-w-xs bg-ledgerpay-navy h-full shadow-2xl flex flex-col justify-between overflow-y-auto border-l border-ledgerpay-navy700 p-6">

                <!-- Header / Close -->
                <div>
                    <div class="flex items-center justify-between pb-6 border-b border-ledgerpay-navy700">
                        <div class="flex items-center gap-2">
                            <svg viewBox="22 13 56 74" class="h-6 w-auto">
                                <path d="M22 13H52A26 26 0 0 1 76.39 30H22Z" fill="#FFFFFF"></path>
                                <path d="M22 36H77.83A26 26 0 0 1 73.91 53H22Z" fill="#FFFFFF"></path>
                                <path d="M22 59H68.61A26 26 0 0 1 52 65H44V87H22Z" fill="#A7F3D0"></path>
                            </svg>
                            <span class="font-bold text-xl text-white font-sora">ledgerpay</span>
                        </div>
                        <button @click="sidebarOpen = false" class="p-2 text-ledgerpay-fog hover:text-white rounded-lg hover:bg-ledgerpay-navy700">
                            <i data-lucide="x" class="w-6 h-6"></i>
                        </button>
                    </div>

                    <!-- Sidebar Navigation Links -->
                    <div class="py-6 space-y-6">
                        <!-- Home -->
                        <div>
                            <a href="{{ route('home') }}" class="flex items-center gap-2.5 py-2 text-sm font-semibold text-ledgerpay-mint">
                                <i data-lucide="home" class="w-4 h-4"></i>
                                <span>Home</span>
                            </a>
                        </div>

                        <!-- Products -->
                        <div class="space-y-2">
                            <div class="text-[11px] font-bold text-ledgerpay-mint uppercase tracking-wider">Products</div>
                            <div class="pl-2 space-y-1">
                                <a href="{{ route('products.wallet') }}" class="flex items-center gap-2.5 py-1.5 text-sm text-ledgerpay-fog hover:text-white">
                                    <i data-lucide="wallet" class="w-4 h-4 text-ledgerpay-mint"></i>
                                    <span>LedgerPay Wallet</span>
                                </a>
                                <a href="{{ route('products.transfers') }}" class="flex items-center gap-2.5 py-1.5 text-sm text-ledgerpay-fog hover:text-white">
                                    <i data-lucide="send" class="w-4 h-4 text-ledgerpay-mint"></i>
                                    <span>Money Transfers</span>
                                </a>
                                <a href="{{ route('products.bills') }}" class="flex items-center gap-2.5 py-1.5 text-sm text-ledgerpay-fog hover:text-white">
                                    <i data-lucide="receipt" class="w-4 h-4 text-ledgerpay-mint"></i>
                                    <span>Bill Payments (Airtime, Power & TV)</span>
                                </a>
                                <a href="{{ route('products') }}" class="block py-1.5 text-sm text-ledgerpay-mint font-semibold">
                                    All Products Overview &rarr;
                                </a>
                            </div>
                        </div>

                        <!-- Company -->
                        <div class="space-y-2">
                            <div class="text-[11px] font-bold text-ledgerpay-mint uppercase tracking-wider">Company</div>
                            <div class="pl-2 space-y-1">
                                <a href="{{ route('about') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">About Us</a>
                                <a href="{{ route('careers') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">Careers</a>
                                <a href="{{ route('partnerships') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">Partnerships</a>
                                <a href="{{ route('referral') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">Referral Programme</a>
                            </div>
                        </div>

                        <!-- Resources & Legal -->
                        <div class="space-y-2">
                            <div class="text-[11px] font-bold text-ledgerpay-mint uppercase tracking-wider">Resources & Trust</div>
                            <div class="pl-2 space-y-1">
                                <a href="{{ route('blog.index') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">Newsroom & Blog</a>
                                <a href="{{ route('faqs') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">Frequently Asked Questions</a>
                                <a href="{{ route('security') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">Security Architecture</a>
                                <a href="{{ route('fees') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">Fees & Limits</a>
                                <a href="{{ route('compliance') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">Compliance & Legal</a>
                            </div>
                        </div>

                        <!-- Support -->
                        <div class="space-y-2">
                            <div class="text-[11px] font-bold text-ledgerpay-mint uppercase tracking-wider">Support</div>
                            <div class="pl-2 space-y-1">
                                <a href="{{ route('help') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">Help Center</a>
                                <a href="{{ route('contact') }}" class="block py-1.5 text-sm text-ledgerpay-fog hover:text-white">Contact Us</a>
                                <a href="{{ route('report-issue') }}" class="block py-1.5 text-sm text-red-300 font-semibold hover:text-white">Report Transaction Issue</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom CTA Buttons -->
                <div class="pt-6 border-t border-ledgerpay-navy700 flex flex-col gap-2.5">
                    <a href="{{ route('app.register') }}" class="flex items-center justify-center gap-2 w-full py-3 bg-ledgerpay-mint text-ledgerpay-navy rounded-full text-center font-bold text-sm hover:bg-emerald-200 transition font-sora shadow-md">
                        <span>Sign Up</span>
                    </a>
                    <a href="{{ route('app.login') }}" class="flex items-center justify-center gap-2 w-full py-3 border border-ledgerpay-navy700 text-white rounded-full text-center font-semibold text-sm hover:bg-ledgerpay-navy700 transition">
                        <span>Log In</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Yield -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Corporate Footer -->
    <footer class="bg-ledgerpay-navy900 text-ledgerpay-fog pt-16 pb-12 border-t border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 mb-12">
                <!-- Col 1: Brand & Regulatory Statement -->
                <div class="col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <svg viewBox="22 13 56 74" class="h-7 w-auto">
                            <path d="M22 13H52A26 26 0 0 1 76.39 30H22Z" fill="#FFFFFF"></path>
                            <path d="M22 36H77.83A26 26 0 0 1 73.91 53H22Z" fill="#FFFFFF"></path>
                            <path d="M22 59H68.61A26 26 0 0 1 52 65H44V87H22Z" fill="#A7F3D0"></path>
                        </svg>
                        <span class="font-bold text-2xl tracking-tight text-white font-sora">ledgerpay</span>
                    </div>
                    <p class="text-sm text-ledgerpay-steel max-w-sm leading-relaxed mb-4">
                        Pay it. Plan it. Keep it. The calm financial companion designed for modern Nigerian everyday money.
                    </p>
                    <div class="p-3.5 bg-ledgerpay-navy border border-ledgerpay-navy700 rounded-xl text-xs text-ledgerpay-fog leading-relaxed max-w-sm mb-4">
                        <strong class="text-white block mb-1">Partner & Regulatory Transparency</strong>
                        LedgerPay Technologies Ltd. operates financial technology services. Payment processing, settlement pipelines, and funds safeguarding are executed in partnership with licensed financial institutions and switch operators.
                    </div>
                </div>

                <!-- Col 2: Products -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Products</h4>
                    <ul class="space-y-2 text-sm text-ledgerpay-fog">
                        <li><a href="{{ route('products.wallet') }}" class="hover:text-white transition">LedgerPay Wallet</a></li>
                        <li><a href="{{ route('products.transfers') }}" class="hover:text-white transition">Money Transfers</a></li>
                        <li><a href="{{ route('products.bills') }}" class="hover:text-white transition">Bill Payments</a></li>
                        <li class="pl-2 text-xs text-ledgerpay-steel">• Airtime & Data</li>
                        <li class="pl-2 text-xs text-ledgerpay-steel">• Electricity (Power)</li>
                        <li class="pl-2 text-xs text-ledgerpay-steel">• Cable TV</li>
                    </ul>
                </div>

                <!-- Col 3: Company -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Company</h4>
                    <ul class="space-y-2 text-sm text-ledgerpay-fog">
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">About LedgerPay</a></li>
                        <li><a href="{{ route('careers') }}" class="hover:text-white transition">Careers</a></li>
                        <li><a href="{{ route('partnerships') }}" class="hover:text-white transition">Partnerships</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-white transition">Newsroom & Blog</a></li>
                        <li><a href="{{ route('referral') }}" class="hover:text-white transition">Referral Programme</a></li>
                    </ul>
                </div>

                <!-- Col 4: Trust & Legal -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Trust & Legal</h4>
                    <ul class="space-y-2 text-sm text-ledgerpay-fog">
                        <li><a href="{{ route('security') }}" class="hover:text-white transition">Security Architecture</a></li>
                        <li><a href="{{ route('fees') }}" class="hover:text-white transition">Fees & Charges</a></li>
                        <li><a href="{{ route('compliance') }}" class="hover:text-white transition">Compliance & Legal</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}" class="hover:text-white transition">Terms & Conditions</a></li>
                    </ul>
                </div>

                <!-- Col 5: Support -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Support</h4>
                    <ul class="space-y-2 text-sm text-ledgerpay-fog">
                        <li><a href="{{ route('help') }}" class="hover:text-white transition">Help Center</a></li>
                        <li><a href="{{ route('faqs') }}" class="hover:text-white transition">FAQs</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact Us</a></li>
                        <li><a href="{{ route('report-issue') }}" class="text-red-300 hover:text-white font-medium transition">Report Issue</a></li>
                        <li><a href="{{ route('download') }}" class="hover:text-white transition">Download App</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Subfooter -->
            <div class="pt-8 border-t border-ledgerpay-navy700 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-ledgerpay-steel">
                <div>
                    &copy; {{ date('Y') }} LedgerPay Technologies Ltd. All rights reserved. Registered under Nigerian laws.
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('privacy') }}" class="hover:text-white transition">Privacy</a>
                    <a href="{{ route('terms') }}" class="hover:text-white transition">Terms</a>
                    <a href="{{ route('compliance') }}" class="hover:text-white transition">Compliance</a>
                    <a href="{{ route('security') }}" class="hover:text-white transition">Security</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Brand Flash Alert (Toast - matches LedgerPay Web App DC) -->
    @if(session('success') || session('status') || session('error'))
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
            @if(session('error'))
                <span class="text-red-400 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                </span>
                <span>{{ session('error') }}</span>
            @elseif(session('status'))
                <span class="text-ledgerpay-mint flex items-center justify-center shrink-0">
                    <i data-lucide="info" class="w-4 h-4"></i>
                </span>
                <span>{{ session('status') }}</span>
            @else
                <span class="text-ledgerpay-mint flex items-center justify-center shrink-0">
                    <i data-lucide="check" class="w-4 h-4"></i>
                </span>
                <span>{{ session('success') }}</span>
            @endif
            <button @click="show = false" class="ml-2 text-ledgerpay-fog hover:text-white p-0.5 rounded-full" aria-label="Close notification">
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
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
                    if (window.lucide) window.lucide.createIcons();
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
