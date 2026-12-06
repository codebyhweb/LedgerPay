@extends('layouts.webapp')

@section('title', 'Buy Data Bundle — LedgerPay')

@section('content')
<div class="max-w-2xl mx-auto space-y-7">
    <!-- Header -->
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.data') }}" class="hover:text-ledgerpay-navy">Data Dashboard</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Buy Data</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Buy Data Bundle
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Select network carrier, choose bundle, and recharge immediately from your wallet.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6"
         x-data="{
             selectedNetwork: '{{ $selectedNetwork ?? 'MTN' }}',
             allPlans: {{ json_encode($dataPlans) }},
             selectedPlanId: '{{ $selectedPlanId ?? 'mtn-1' }}',
             get currentPlans() {
                 return this.allPlans[this.selectedNetwork] || [];
             },
             init() {
                 if (!this.selectedPlanId && this.currentPlans.length > 0) {
                     this.selectedPlanId = this.currentPlans[0].id;
                 }
             }
         }">

        <form action="{{ route('app.services.data.confirm') }}" method="POST" class="space-y-6">
            @csrf

            <!-- 1. Network Carrier -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-3">1. Select Network Carrier</label>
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
                        <button type="button" @click="selectedNetwork = '{{ $net }}'; if(currentPlans.length) selectedPlanId = currentPlans[0].id;"
                                :class="selectedNetwork === '{{ $net }}' ? 'border-ledgerpay-evergreen bg-emerald-50/50' : 'border-ledgerpay-fog bg-white'"
                                class="flex flex-col items-center p-3.5 rounded-2xl border-2 transition text-center hover:border-ledgerpay-mint">
                            <div class="w-10 h-10 rounded-full {{ $colors[$net] ?? 'bg-ledgerpay-navy text-white' }} flex items-center justify-center font-bold font-sora text-xs mb-1.5 shadow-sm">
                                {{ $net }}
                            </div>
                            <span class="font-bold text-xs text-ledgerpay-navy">{{ $net }}</span>
                        </button>
                    @endforeach
                </div>
                <input type="hidden" name="network" :value="selectedNetwork">
            </div>

            <!-- 2. Phone Number -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">2. Recipient Phone Number</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ledgerpay-steel">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                    </div>
                    <input type="tel" name="phone" id="phone_field" value="{{ $phone ?? '' }}" placeholder="08012345678" required
                           class="w-full pl-10 pr-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-sm font-semibold text-ledgerpay-navy">
                </div>

                @if(isset($savedPhones) && $savedPhones->count() > 0)
                    <div class="flex flex-wrap gap-2 mt-2.5">
                        @foreach($savedPhones as $sp)
                            <button type="button" onclick="document.getElementById('phone_field').value='{{ $sp->phone }}'" class="text-[11px] px-3 py-1 rounded-full bg-ledgerpay-mist border border-ledgerpay-fog text-ledgerpay-navy font-semibold hover:bg-ledgerpay-mint/30 transition">
                                {{ $sp->label ?: $sp->network }}: {{ $sp->phone }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 3. Bundle Selection -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">3. Choose Data Package</label>
                <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                    <template x-for="p in currentPlans" :key="p.id">
                        <label class="cursor-pointer block p-3.5 rounded-2xl border-2 transition"
                               :class="selectedPlanId === p.id ? 'border-ledgerpay-evergreen bg-emerald-50/40' : 'border-ledgerpay-fog bg-white hover:border-ledgerpay-mint'">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="plan_id" :value="p.id" x-model="selectedPlanId" class="sr-only">
                                    <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center"
                                         :class="selectedPlanId === p.id ? 'border-ledgerpay-evergreen' : 'border-ledgerpay-steel/40'">
                                        <div class="w-2 h-2 rounded-full bg-ledgerpay-evergreen" x-show="selectedPlanId === p.id"></div>
                                    </div>
                                    <div>
                                        <div class="font-bold text-xs text-ledgerpay-navy" x-text="p.name"></div>
                                        <div class="text-[10px] text-ledgerpay-steel" x-text="'Validity: ' + p.validity"></div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold font-mono text-sm text-ledgerpay-navy" x-text="'₦' + Number(p.price).toLocaleString(undefined, {minimumFractionDigits: 2})"></div>
                                    <span class="text-[9px] uppercase font-bold text-emerald-600">Instant</span>
                                </div>
                            </div>
                        </label>
                    </template>
                </div>
            </div>

            <!-- Save phone -->
            <div class="flex items-center gap-2">
                <input type="checkbox" name="save_phone" id="save_phone" value="1" class="rounded border-ledgerpay-fog text-ledgerpay-evergreen focus:ring-ledgerpay-mint w-4 h-4">
                <label for="save_phone" class="text-xs text-ledgerpay-steel">
                    Save this phone number to beneficiaries
                </label>
            </div>

            <!-- Wallet Balance Notice -->
            <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog flex items-center justify-between text-xs">
                <span class="text-ledgerpay-steel">Wallet Balance:</span>
                <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($user->wallet_balance ?? 0, 2) }}</span>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-md">
                <span>Continue to Confirmation</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-ledgerpay-mint"></i>
            </button>
        </form>
    </div>
</div>
@endsection
