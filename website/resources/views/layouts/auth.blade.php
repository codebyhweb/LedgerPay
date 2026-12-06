<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-ledgerpay-mist">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Account Access') — LedgerPay Web App</title>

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
<body class="h-full font-sans antialiased text-ledgerpay-ink bg-ledgerpay-mist selection:bg-ledgerpay-mint selection:text-ledgerpay-navy relative">

    <div class="min-h-full grid grid-cols-1 lg:grid-cols-12">
        <!-- Brand Left Side Panel (Desktop) -->
        <div class="hidden lg:flex lg:col-span-5 xl:col-span-6 bg-ledgerpay-navy text-white p-12 xl:p-16 flex-col justify-between relative overflow-hidden">
            <!-- Subtle Ambient Glow -->
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-ledgerpay-mint/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-ledgerpay-navy700/60 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Top Logo -->
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <svg viewBox="22 13 56 74" class="h-8 w-auto">
                        <path d="M22 13H52A26 26 0 0 1 76.39 30H22Z" fill="#FFFFFF"></path>
                        <path d="M22 36H77.83A26 26 0 0 1 73.91 53H22Z" fill="#FFFFFF"></path>
                        <path d="M22 59H68.61A26 26 0 0 1 52 65H44V87H22Z" fill="#A7F3D0"></path>
                    </svg>
                    <span class="font-bold text-2xl tracking-tight text-white font-sora">ledgerpay</span>
                </a>
            </div>

            <!-- Middle Identity Stripes (LedgerPay Hero Bands: Pay it. Plan it. Keep it.) -->
            <div class="relative z-10 my-auto py-8">
                <div class="flex flex-col gap-3.5 -ml-12 xl:-ml-16 w-[calc(100%+3rem)] xl:w-[calc(100%+4rem)]">
                    <div class="h-14 xl:h-[60px] w-[72%] bg-white text-ledgerpay-navy rounded-r-[30px] flex items-center pl-12 xl:pl-16 font-bold text-lg font-sora shadow-md shadow-black/10 transition-transform">
                        Pay it.
                    </div>
                    <div class="h-14 xl:h-[60px] w-[86%] bg-ledgerpay-navy700 text-white rounded-r-[30px] flex items-center pl-12 xl:pl-16 font-bold text-lg font-sora shadow-md shadow-black/10 transition-transform">
                        Plan it.
                    </div>
                    <div class="h-14 xl:h-[60px] w-[58%] bg-ledgerpay-mint text-ledgerpay-navy rounded-r-[30px] flex items-center pl-12 xl:pl-16 font-bold text-lg font-sora shadow-md shadow-black/10 transition-transform">
                        Keep it.
                    </div>
                </div>
                <p class="text-sm text-ledgerpay-fog leading-relaxed pt-6 max-w-sm">
                    The modern web banking platform engineered for total calm, verifiable receipts, and zero hidden deductions.
                </p>
            </div>

            <!-- Bottom Security Trust Notice -->
            <div class="relative z-10 flex items-start gap-3.5 text-xs text-ledgerpay-fog max-w-md pt-8 border-t border-ledgerpay-navy700">
                <div class="w-8 h-8 rounded-xl bg-ledgerpay-navy700 text-ledgerpay-mint flex items-center justify-center shrink-0">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </div>
                <p class="leading-relaxed">
                    <strong>Security Notice:</strong> LedgerPay will never call, SMS or email you to ask for your password, PIN or one-time verification code.
                </p>
            </div>
        </div>

        <!-- Right Side Form Content -->
        <div class="lg:col-span-7 xl:col-span-6 flex flex-col justify-center min-h-screen p-6 sm:p-10 lg:p-12 xl:p-16">
            <div class="w-full max-w-full mx-auto flex flex-col">
                <!-- Mobile Brand Header -->
                <div class="flex items-center justify-between pb-5 mb-6 lg:hidden border-b border-ledgerpay-cloud w-full">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <svg viewBox="22 13 56 74" class="h-7 w-auto">
                            <path d="M22 13H52A26 26 0 0 1 76.39 30H22Z" fill="#101D32"></path>
                            <path d="M22 36H77.83A26 26 0 0 1 73.91 53H22Z" fill="#101D32"></path>
                            <path d="M22 59H68.61A26 26 0 0 1 52 65H44V87H22Z" fill="#0E7A5A"></path>
                        </svg>
                        <span class="font-bold text-xl text-ledgerpay-navy font-sora">ledgerpay</span>
                    </a>
                    <a href="{{ route('home') }}" class="text-xs font-semibold text-ledgerpay-evergreen flex items-center gap-1">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                        <span>Back to site</span>
                    </a>
                </div>

                <!-- Form Content -->
                <div class="w-full">
                    @yield('content')
                </div>

                <!-- Bottom Legal Footer -->
                <div class="mt-8 pt-5 border-t border-ledgerpay-cloud flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-ledgerpay-steel w-full">
                    <div>&copy; {{ date('Y') }} LedgerPay Technologies Ltd.</div>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('terms') }}" class="hover:text-ledgerpay-navy transition">Terms</a>
                        <a href="{{ route('privacy') }}" class="hover:text-ledgerpay-navy transition">Privacy</a>
                        <a href="{{ route('security') }}" class="hover:text-ledgerpay-navy transition">Security</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Brand Flash Alert (Toast - matches LedgerPay Web App DC) -->
    @if(session('success') || session('status') || session('error') || $errors->any())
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
                <span>{{ session('success') }}</span>
            @endif
            <button @click="show = false" class="ml-2 text-ledgerpay-fog hover:text-white p-0.5 rounded-full" aria-label="Close notification">
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        </div>
    @endif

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
