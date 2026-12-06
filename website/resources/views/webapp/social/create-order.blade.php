@extends('layouts.webapp')

@section('title', 'Create Boost Order — Social Boost — LedgerPay')

@section('content')
<div class="max-w-2xl mx-auto space-y-7">
    <!-- Header -->
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.social.dashboard') }}" class="hover:text-ledgerpay-navy">Social Boost</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">New Order</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Create Boost Campaign
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Configure target profile or post, select quantity, and calculate pricing transparently.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6"
         x-data="{
             platform: '{{ $platformKey }}',
             service: '{{ $serviceKey }}',
             platformsData: {{ json_encode($platforms) }},
             quantity: 1000,
             targetUrl: '',
             notes: '',
             get currentServices() {
                 return (this.platformsData[this.platform] && this.platformsData[this.platform].services) || {};
             },
             get currentServiceObj() {
                 return this.currentServices[this.service] || Object.values(this.currentServices)[0] || {};
             },
             get rate() {
                 return this.currentServiceObj.rate_per_1000 || 4500;
             },
             get totalPrice() {
                 let qty = Number(this.quantity) || 0;
                 let calculated = (qty / 1000) * this.rate;
                 return Math.max(100, Math.round(calculated * 100) / 100);
             },
             init() {
                 if (!this.currentServices[this.service]) {
                     let firstKey = Object.keys(this.currentServices)[0];
                     if (firstKey) this.service = firstKey;
                 }
             }
         }">

        <form action="{{ route('app.social.order-confirm') }}" method="POST" class="space-y-6">
            @csrf

            <!-- 1. Platform Selector -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2.5">1. Target Social Platform</label>
                <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5">
                    @foreach($platforms as $pName => $p)
                        <button type="button" @click="platform = '{{ $pName }}'; let first = Object.keys(currentServices)[0]; if(first) service = first;"
                                :class="platform === '{{ $pName }}' ? 'border-ledgerpay-evergreen bg-emerald-50/50 shadow-sm' : 'border-ledgerpay-fog bg-white'"
                                class="flex flex-col items-center p-3 rounded-2xl border-2 transition text-center hover:border-ledgerpay-mint">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold text-white mb-1"
                                 style="background-color: {{ $p['color'] }};">
                                <i data-lucide="{{ $p['icon'] }}" class="w-4 h-4"></i>
                            </div>
                            <span class="font-bold text-[11px] text-ledgerpay-navy">{{ $pName }}</span>
                        </button>
                    @endforeach
                </div>
                <input type="hidden" name="platform" :value="platform">
            </div>

            <!-- 2. Service Selection -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">2. Service Type</label>
                <select name="service" x-model="service" required
                        class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-xs font-semibold text-ledgerpay-navy">
                    <template x-for="(sObj, sKey) in currentServices" :key="sKey">
                        <option :value="sKey" x-text="sObj.name + ' — ₦' + Number(sObj.rate_per_1000).toLocaleString() + ' / 1k'"></option>
                    </template>
                </select>
            </div>

            <!-- 3. Target Link URL -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">3. Target Profile / Post / Video URL</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ledgerpay-steel">
                        <i data-lucide="link-2" class="w-4 h-4"></i>
                    </div>
                    <input type="url" name="target_url" x-model="targetUrl" placeholder="https://instagram.com/yourhandle or https://tiktok.com/@user/video/..." required
                           class="w-full pl-10 pr-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-xs font-semibold text-ledgerpay-navy">
                </div>
                <p class="text-[11px] text-ledgerpay-steel mt-1">Make sure the account or post is set to <strong>Public</strong> before launching.</p>
            </div>

            <!-- 4. Quantity Selection -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-ledgerpay-navy">4. Desired Quantity</label>
                    <span class="text-xs text-ledgerpay-steel" x-text="'Min: ' + (currentServiceObj.min || 100) + ' | Max: ' + Number(currentServiceObj.max || 50000).toLocaleString()"></span>
                </div>

                <div class="relative mb-3">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ledgerpay-steel">
                        <i data-lucide="users" class="w-4 h-4"></i>
                    </div>
                    <input type="number" name="quantity" x-model="quantity" min="50" max="1000000" step="50" required
                           class="w-full pl-10 pr-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-base font-bold font-mono text-ledgerpay-navy">
                </div>

                <!-- Quantity Presets matching brand artboard -->
                <div class="grid grid-cols-5 gap-2">
                    @foreach([500, 1000, 2500, 5000, 10000] as $qPill)
                        <button type="button" @click="quantity = {{ $qPill }}"
                                :class="quantity == {{ $qPill }} ? 'bg-ledgerpay-navy text-white' : 'bg-white border border-ledgerpay-fog text-ledgerpay-navy hover:bg-ledgerpay-mist'"
                                class="py-2 rounded-xl font-bold font-mono text-xs transition text-center shadow-xs">
                            {{ number_format($qPill) }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Optional Campaign Notes -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Campaign Instructions (Optional)</label>
                <textarea name="notes" x-model="notes" rows="2" placeholder="e.g. Drip feed over 48 hours, focus on Nigerian music followers"
                          class="w-full px-4 py-2.5 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-xs text-ledgerpay-navy"></textarea>
            </div>

            <!-- Price & Delivery Summary Box -->
            <div class="p-5 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog space-y-2 text-xs">
                <div class="flex justify-between items-center">
                    <span class="text-ledgerpay-steel">Calculated Campaign Cost:</span>
                    <span class="font-bold font-mono text-xl text-ledgerpay-navy" x-text="'₦' + Number(totalPrice).toLocaleString(undefined, {minimumFractionDigits: 2})"></span>
                </div>
                <div class="flex justify-between text-ledgerpay-steel text-[11px]">
                    <span>Estimated Initiation:</span>
                    <span class="font-bold text-ledgerpay-navy">Within 1-4 hours</span>
                </div>
                <div class="flex justify-between text-ledgerpay-steel text-[11px]">
                    <span>Pacing / Velocity:</span>
                    <span class="font-bold text-ledgerpay-navy" x-text="currentServiceObj.speed || 'Organic Pace'"></span>
                </div>
            </div>

            <!-- Safe notice -->
            <div class="flex items-center gap-2 text-xs text-ledgerpay-steel">
                <i data-lucide="shield-check" class="w-4 h-4 text-ledgerpay-evergreen shrink-0"></i>
                <span>We never ask for your password. Delivery speed varies naturally to preserve account safety.</span>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-md">
                <span>Review Order Details</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-ledgerpay-mint"></i>
            </button>
        </form>
    </div>
</div>
@endsection
