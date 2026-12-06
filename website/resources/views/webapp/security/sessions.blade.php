@extends('layouts.webapp')

@section('title', 'Active Sessions & Device Security — Paytrel')

@section('content')
    <div class="max-w-4xl space-y-8">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-paytrel-successBg text-paytrel-evergreen text-xs font-bold mb-2">
                <i data-lucide="monitor" class="w-3.5 h-3.5"></i>
                <span>Session Defense</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
                Active Devices & Login Sessions
            </h1>
            <p class="text-sm text-paytrel-slate mt-1.5 leading-relaxed">
                Review all browsers and devices that currently hold active access to your Paytrel account. You can instantly revoke access to any unrecognized device.
            </p>
        </div>

        <!-- Sessions List Card -->
        <div class="bg-white rounded-3xl border border-paytrel-cloud shadow-sm overflow-hidden">
            <div class="p-6 border-b border-paytrel-cloud flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold font-sora text-base text-paytrel-navy">Authenticated Sessions</h3>
                    <p class="text-xs text-paytrel-steel mt-0.5">Sessions are automatically terminated after 30 days of inactivity.</p>
                </div>

                <form action="{{ route('app.sessions.revoke') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-full text-xs font-bold bg-paytrel-errorBg text-paytrel-error hover:bg-red-200 transition font-sora flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span>Revoke All Other Sessions</span>
                    </button>
                </form>
            </div>

            <div class="divide-y divide-paytrel-cloud">
                @foreach($sessions as $session)
                    <div class="p-6 flex items-start justify-between gap-4 {{ $session['is_current'] ? 'bg-paytrel-mist/50' : '' }}">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-paytrel-mist border border-paytrel-cloud flex items-center justify-center text-paytrel-navy shrink-0 mt-0.5">
                                @if(str_contains(strtolower($session['platform']), 'iphone') || str_contains(strtolower($session['platform']), 'android'))
                                    <i data-lucide="smartphone" class="w-6 h-6"></i>
                                @else
                                    <i data-lucide="laptop" class="w-6 h-6"></i>
                                @endif
                            </div>

                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h4 class="font-bold text-sm text-paytrel-navy font-sora">{{ $session['browser'] }}</h4>
                                    @if($session['is_current'])
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-paytrel-successBg text-paytrel-evergreen">
                                            Current Active Device
                                        </span>
                                    @endif
                                </div>
                                <div class="text-xs text-paytrel-steel">
                                    {{ $session['platform'] }} • IP: <span class="font-mono text-paytrel-slate">{{ $session['ip_address'] }}</span>
                                </div>
                                <div class="text-[11px] text-paytrel-slate pt-0.5 flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-paytrel-steel"></i>
                                    <span>Last activity: {{ $session['last_active'] }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            @if($session['is_current'])
                                <span class="text-xs font-semibold text-paytrel-evergreen flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-paytrel-evergreen animate-pulse"></span>
                                    <span>Online</span>
                                </span>
                            @else
                                <span class="text-xs text-paytrel-steel">Authorized</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Security Best Practices Notice -->
        <div class="p-5 rounded-2xl bg-paytrel-mist border border-paytrel-cloud flex items-start gap-3.5 text-xs text-paytrel-slate">
            <i data-lucide="info" class="w-5 h-5 text-paytrel-evergreen shrink-0 mt-0.5"></i>
            <p class="leading-relaxed">
                If you notice an unrecognized location or browser above, click <strong>"Revoke All Other Sessions"</strong> immediately and change your account password to secure your funds.
            </p>
        </div>
    </div>
@endsection
