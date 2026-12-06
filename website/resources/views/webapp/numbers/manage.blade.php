@extends('layouts.webapp')

@section('title', "Manage Number — {$number->phone_number} — LedgerPay")

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <!-- Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider">
            <a href="{{ route('app.numbers.active') }}" class="hover:text-ledgerpay-navy">Active Numbers</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Manage</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Number Management
        </h1>
        <p class="text-xs text-ledgerpay-steel">
            Controls, renewal preferences, and release options for {{ $number->phone_number }}.
        </p>
    </div>

    <!-- Number Overview Card -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-6">
        <div class="flex items-center justify-between p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog">
            <div class="flex items-center gap-3">
                <span class="text-3xl">{{ $number->flag_emoji }}</span>
                <div>
                    <h3 class="font-mono font-bold text-sm text-ledgerpay-navy">{{ $number->phone_number }}</h3>
                    <p class="text-xs text-ledgerpay-steel">{{ $number->country_name }} • {{ $number->service_name }}</p>
                </div>
            </div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $number->status === 'active' ? 'bg-emerald-100 text-ledgerpay-evergreen' : 'bg-zinc-100 text-zinc-700' }}">
                {{ ucfirst($number->status) }}
            </span>
        </div>

        <!-- Quick Links -->
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('app.numbers.inbox', $number->id) }}" class="p-3.5 rounded-2xl border border-ledgerpay-fog hover:bg-ledgerpay-mist/40 transition flex items-center gap-2 text-xs font-bold text-ledgerpay-navy">
                <i data-lucide="inbox" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>Open SMS Inbox</span>
            </a>
            <a href="{{ route('app.numbers.renew', $number->id) }}" class="p-3.5 rounded-2xl border border-ledgerpay-fog hover:bg-ledgerpay-mist/40 transition flex items-center gap-2 text-xs font-bold text-ledgerpay-navy">
                <i data-lucide="refresh-cw" class="w-4 h-4 text-ledgerpay-steel"></i>
                <span>Extend Lease (+30d)</span>
            </a>
        </div>

        <!-- Auto-Renewal Toggle Form -->
        <div class="p-5 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/20 flex items-center justify-between gap-4">
            <div>
                <h4 class="font-bold text-xs text-ledgerpay-navy">Monthly Auto-Renewal</h4>
                <p class="text-[11px] text-ledgerpay-steel">
                    Automatically renew this number before expiration if wallet balance permits.
                </p>
            </div>
            <form method="POST" action="{{ route('app.numbers.autorenew', $number->id) }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $number->auto_renew ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-white border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist' }}">
                    {{ $number->auto_renew ? 'Enabled' : 'Disabled' }}
                </button>
            </form>
        </div>

        <!-- Release Number (Danger Zone) -->
        <div class="p-5 rounded-2xl border border-red-200 bg-red-50/50 space-y-4">
            <div>
                <h4 class="font-bold text-xs text-red-900 font-sora">Release / Cancel Number</h4>
                <p class="text-[11px] text-red-700 mt-0.5">
                    Releasing this number immediately disconnects it and returns it to the carrier pool. You will no longer receive SMS messages sent to this number.
                </p>
            </div>

            <form method="POST" action="{{ route('app.numbers.release', $number->id) }}" class="space-y-4">
                @csrf

                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" name="confirm_release" value="1" required class="w-4 h-4 mt-0.5 rounded text-red-600 focus:ring-red-600 border-ledgerpay-fog">
                    <span class="text-xs text-red-800 font-medium">
                        I confirm I want to release this phone number immediately.
                    </span>
                </label>

                <div class="space-y-1">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Enter 4-Digit Transaction PIN</label>
                    <input type="password" maxlength="4" name="transaction_pin" required placeholder="••••"
                           class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog text-center tracking-[0.5em] text-lg font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-red-600">
                </div>

                <button type="submit" class="w-full py-3 rounded-full bg-red-600 text-white font-bold text-xs hover:bg-red-700 transition shadow-md flex items-center justify-center gap-1.5">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Release Number Permanently</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
