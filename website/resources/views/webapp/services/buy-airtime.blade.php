@extends('layouts.webapp')

@section('title', 'Buy Airtime — LedgerPay')

@section('content')
<div class="max-w-2xl mx-auto space-y-7">
    <!-- Breadcrumb -->
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.airtime') }}" class="hover:text-ledgerpay-navy">Airtime</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Buy Airtime</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Buy Airtime
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Instant top-up for MTN, Airtel, Glo, and 9mobile.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6">
        <form action="{{ route('app.services.airtime.confirm') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Carrier Selection -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-3">Carrier Network</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($networks as $net)
                        @php
                            $colors = [
                                'MTN' => 'bg-amber-400 text-amber-950',
                                'Airtel' => 'bg-red-500 text-white',
                                'Glo' => 'bg-emerald-600 text-white',
                                '9mobile' => 'bg-lime-700 text-white',
                            ];
                        @endphp
                        <label class="cursor-pointer flex flex-col items-center p-3.5 rounded-2xl border-2 border-ledgerpay-fog hover:border-ledgerpay-mint transition has-[:checked]:border-ledgerpay-evergreen has-[:checked]:bg-emerald-50/50">
                            <input type="radio" name="network" value="{{ $net }}" class="sr-only" {{ ($selectedNetwork ?? 'MTN') === $net ? 'checked' : '' }}>
                            <div class="w-10 h-10 rounded-full {{ $colors[$net] ?? 'bg-ledgerpay-navy text-white' }} flex items-center justify-center font-bold font-sora text-xs mb-1.5 shadow-sm">
                                {{ $net }}
                            </div>
                            <span class="font-bold text-xs text-ledgerpay-navy">{{ $net }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Phone Number -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">Recipient Phone Number</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ledgerpay-steel">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                    </div>
                    <input type="tel" name="phone" id="phone" value="{{ $phone ?? '' }}" placeholder="08012345678" required
                           class="w-full pl-10 pr-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-sm font-semibold text-ledgerpay-navy">
                </div>
                @if(isset($savedPhones) && $savedPhones->count() > 0)
                    <div class="flex flex-wrap gap-2 mt-2">
                        @foreach($savedPhones as $sp)
                            <button type="button" onclick="document.getElementById('phone').value='{{ $sp->phone }}'" class="text-[11px] px-2.5 py-1 rounded-full bg-ledgerpay-mist border border-ledgerpay-fog text-ledgerpay-navy font-semibold hover:bg-ledgerpay-mint/30 transition">
                                {{ $sp->label ?: $sp->phone }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Amount -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">Recharge Amount (NGN)</label>
                <div class="relative mb-3">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ledgerpay-navy font-bold font-mono text-sm">
                        ₦
                    </div>
                    <input type="number" name="amount" id="amount" min="50" max="50000" step="50" placeholder="1000" required
                           class="w-full pl-10 pr-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-base font-bold font-mono text-ledgerpay-navy">
                </div>

                <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                    @foreach([100, 200, 500, 1000, 2000, 5000] as $preset)
                        <button type="button" onclick="document.getElementById('amount').value='{{ $preset }}'"
                                class="py-2 px-3 rounded-xl border border-ledgerpay-fog bg-ledgerpay-mist/30 hover:bg-ledgerpay-mint/30 hover:border-ledgerpay-mint text-xs font-bold font-mono text-ledgerpay-navy transition text-center">
                            ₦{{ number_format($preset) }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Save Checkbox -->
            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="save_phone" id="save_phone" value="1" class="rounded border-ledgerpay-fog text-ledgerpay-evergreen focus:ring-ledgerpay-mint w-4 h-4">
                <label for="save_phone" class="text-xs text-ledgerpay-steel">
                    Save this phone number to beneficiaries
                </label>
            </div>

            <!-- Balance Preview -->
            <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog flex items-center justify-between text-xs">
                <span class="text-ledgerpay-steel">Current Wallet Balance:</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($user->wallet_balance ?? 0, 2) }}</span>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-md">
                <span>Review & Pay</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-ledgerpay-mint"></i>
            </button>
        </form>
    </div>
</div>
@endsection
