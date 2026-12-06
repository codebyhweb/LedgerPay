@extends('layouts.webapp')

@section('title', 'Buy Data Bundle — Paytrel')

@section('content')
<div class="max-w-2xl mx-auto space-y-7">
    <!-- Header -->
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.data') }}" class="hover:text-paytrel-navy">Data Dashboard</a>
            <span>/</span>
            <span class="text-paytrel-evergreen">Buy Data</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
            Buy Data Bundle
        </h1>
        <p class="text-xs text-paytrel-steel mt-0.5">
            Select network carrier, choose bundle, and recharge immediately from your wallet.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-paytrel-fog shadow-sm space-y-6"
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
                <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-3">1. Select Network Carrier</label>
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
                                :class="selectedNetwork === '{{ $net }}' ? 'border-paytrel-evergreen bg-emerald-50/50' : 'border-paytrel-fog bg-white'"
                                class="flex flex-col items-center p-3.5 rounded-2xl border-2 transition text-center hover:border-paytrel-mint">
                            <div class="w-10 h-10 rounded-full {{ $colors[$net] ?? 'bg-paytrel-navy text-white' }} flex items-center justify-center font-bold font-sora text-xs mb-1.5 shadow-sm">
                                {{ $net }}
                            </div>
                            <span class="font-bold text-xs text-paytrel-navy">{{ $net }}</span>
                        </button>
                    @endforeach
                </div>
                <input type="hidden" name="network" :value="selectedNetwork">
            </div>

            <!-- 2. Phone Number -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-2">2. Recipient Phone Number</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-paytrel-steel">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                    </div>
                    <input type="tel" name="phone" id="phone_field" value="{{ $phone ?? '' }}" placeholder="08012345678" required
                           class="w-full pl-10 pr-4 py-3 rounded-2xl border border-paytrel-fog bg-paytrel-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-paytrel-mint text-sm font-semibold text-paytrel-navy">
                </div>

                @if(isset($savedPhones) && $savedPhones->count() > 0)
                    <div class="flex flex-wrap gap-2 mt-2.5">
                        @foreach($savedPhones as $sp)
                            <button type="button" onclick="document.getElementById('phone_field').value='{{ $sp->phone }}'" class="text-[11px] px-3 py-1 rounded-full bg-paytrel-mist border border-paytrel-fog text-paytrel-navy font-semibold hover:bg-paytrel-mint/30 transition">
                                {{ $sp->label ?: $sp->network }}: {{ $sp->phone }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 3. Bundle Selection -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-2">3. Choose Data Package</label>
                <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                    <template x-for="p in currentPlans" :key="p.id">
                        <label class="cursor-pointer block p-3.5 rounded-2xl border-2 transition"
                               :class="selectedPlanId === p.id ? 'border-paytrel-evergreen bg-emerald-50/40' : 'border-paytrel-fog bg-white hover:border-paytrel-mint'">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="plan_id" :value="p.id" x-model="selectedPlanId" class="sr-only">
                                    <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center"
                                         :class="selectedPlanId === p.id ? 'border-paytrel-evergreen' : 'border-paytrel-steel/40'">
                                        <div class="w-2 h-2 rounded-full bg-paytrel-evergreen" x-show="selectedPlanId === p.id"></div>
                                    </div>
                                    <div>
                                        <div class="font-bold text-xs text-paytrel-navy" x-text="p.name"></div>
                                        <div class="text-[10px] text-paytrel-steel" x-text="'Validity: ' + p.validity"></div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold font-mono text-sm text-paytrel-navy" x-text="'₦' + Number(p.price).toLocaleString(undefined, {minimumFractionDigits: 2})"></div>
                                    <span class="text-[9px] uppercase font-bold text-emerald-600">Instant</span>
                                </div>
                            </div>
                        </label>
                    </template>
                </div>
            </div>

            <!-- Save phone -->
            <div class="flex items-center gap-2">
                <input type="checkbox" name="save_phone" id="save_phone" value="1" class="rounded border-paytrel-fog text-paytrel-evergreen focus:ring-paytrel-mint w-4 h-4">
                <label for="save_phone" class="text-xs text-paytrel-steel">
                    Save this phone number to beneficiaries
                </label>
            </div>

            <!-- Wallet Balance Notice -->
            <div class="p-4 rounded-2xl bg-paytrel-mist border border-paytrel-fog flex items-center justify-between text-xs">
                <span class="text-paytrel-steel">Wallet Balance:</span>
                <span class="font-bold font-mono text-paytrel-navy">₦{{ number_format($user->wallet_balance ?? 0, 2) }}</span>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-full bg-paytrel-navy hover:bg-paytrel-navy700 text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-md">
                <span>Continue to Confirmation</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-paytrel-mint"></i>
            </button>
        </form>
    </div>
</div>
@endsection
