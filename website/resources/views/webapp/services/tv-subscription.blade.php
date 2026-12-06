@extends('layouts.webapp')

@section('title', 'Cable TV Subscription — Paytrel')

@section('content')
<div class="max-w-2xl mx-auto space-y-7">
    <!-- Header -->
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.cable') }}" class="hover:text-paytrel-navy">Cable TV</a>
            <span>/</span>
            <span class="text-paytrel-evergreen">Subscription</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
            TV Subscription & Renewal
        </h1>
        <p class="text-xs text-paytrel-steel mt-0.5">
            Instant reactivation and package renewal directly to your decoder.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-paytrel-fog shadow-sm space-y-6"
         x-data="{
             provider: '{{ $provider }}',
             providersData: {{ json_encode($providers) }},
             smartcard: '{{ request('smartcard', '7023441985') }}',
             selectedPackage: '',
             customerName: 'OKAFOR FAMILY',
             currentPackage: 'DStv Compact',
             dueDate: '18 Nov 2026',
             verified: true,
             verifying: false,
             get currentPackages() {
                 return (this.providersData[this.provider] && this.providersData[this.provider].packages) || [];
             },
             init() {
                 if (this.currentPackages.length > 0) {
                     this.selectedPackage = this.currentPackages[0].name;
                 }
             },
             verifyDecoder() {
                 if (this.smartcard.length < 8) return;
                 this.verifying = true;
                 fetch('{{ route('app.services.cable.verify') }}?provider=' + encodeURIComponent(this.provider) + '&smartcard=' + encodeURIComponent(this.smartcard))
                     .then(r => r.json())
                     .then(data => {
                         this.verifying = false;
                         if (data.success) {
                             this.customerName = data.data.customer_name;
                             this.currentPackage = data.data.current_package;
                             this.dueDate = data.data.due_date;
                             this.verified = true;
                         }
                     })
                     .catch(() => {
                         this.verifying = false;
                         this.customerName = 'OKAFOR FAMILY';
                         this.verified = true;
                     });
             },
             getPackagePrice() {
                 let pkg = this.currentPackages.find(p => p.name === this.selectedPackage);
                 return pkg ? pkg.price : 0;
             }
         }">

        <form action="{{ route('app.services.cable.confirm') }}" method="POST" class="space-y-6">
            @csrf

            <!-- 1. TV Provider Selection -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-2">1. Select Television Provider</label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach($providers as $pKey => $p)
                        <button type="button" @click="provider = '{{ $pKey }}'; if(currentPackages.length) selectedPackage = currentPackages[0].name; verifyDecoder();"
                                :class="provider === '{{ $pKey }}' ? 'border-paytrel-evergreen bg-emerald-50/50' : 'border-paytrel-fog bg-white'"
                                class="p-3.5 rounded-2xl border-2 transition text-center hover:border-paytrel-mint font-bold text-xs text-paytrel-navy">
                            {{ $pKey }}
                        </button>
                    @endforeach
                </div>
                <input type="hidden" name="provider" :value="provider">
            </div>

            <!-- 2. Smartcard / IUC Number -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-2">2. Smartcard / IUC Number</label>
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-paytrel-steel">
                            <i data-lucide="hash" class="w-4 h-4"></i>
                        </div>
                        <input type="text" name="smartcard_number" x-model="smartcard" placeholder="7023441985" required
                               class="w-full pl-10 pr-4 py-3 rounded-2xl border border-paytrel-fog bg-paytrel-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-paytrel-mint text-sm font-bold font-mono text-paytrel-navy">
                    </div>
                    <button type="button" @click="verifyDecoder()" :disabled="verifying"
                            class="px-4 py-3 rounded-2xl bg-paytrel-mist border border-paytrel-fog hover:bg-paytrel-mint text-paytrel-navy font-bold text-xs transition shrink-0 flex items-center gap-1.5">
                        <span x-show="!verifying">Verify IUC</span>
                        <span x-show="verifying" x-cloak>Checking...</span>
                    </button>
                </div>

                @if(isset($savedDecoders) && $savedDecoders->count() > 0)
                    <div class="flex flex-wrap gap-2 mt-2.5">
                        @foreach($savedDecoders as $sd)
                            <button type="button" @click="smartcard = '{{ $sd->smartcard_number }}'; verifyDecoder();"
                                    class="text-[11px] px-3 py-1 rounded-full bg-paytrel-mist border border-paytrel-fog text-paytrel-navy font-semibold hover:bg-paytrel-mint/30 transition">
                                {{ $sd->customer_name }} ({{ $sd->smartcard_number }})
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Customer Verification Card -->
            <div x-show="verified" class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-paytrel-steel">Subscriber Name:</span>
                    <span class="font-bold text-paytrel-navy" x-text="customerName"></span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-paytrel-steel">Current Package:</span>
                    <span class="font-semibold text-paytrel-navy" x-text="currentPackage"></span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-paytrel-steel">Expiration Due Date:</span>
                    <span class="font-mono text-paytrel-steel" x-text="dueDate"></span>
                </div>
                <input type="hidden" name="customer_name" :value="customerName">
            </div>

            <!-- 3. Package Bouquet Selection -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-2">3. Select Package / Bouquet</label>
                <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
                    <template x-for="pkg in currentPackages" :key="pkg.name">
                        <label class="cursor-pointer block p-3.5 rounded-2xl border-2 transition"
                               :class="selectedPackage === pkg.name ? 'border-paytrel-evergreen bg-emerald-50/40' : 'border-paytrel-fog bg-white hover:border-paytrel-mint'">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="package_name" :value="pkg.name" x-model="selectedPackage" class="sr-only">
                                    <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center"
                                         :class="selectedPackage === pkg.name ? 'border-paytrel-evergreen' : 'border-paytrel-steel/40'">
                                        <div class="w-2 h-2 rounded-full bg-paytrel-evergreen" x-show="selectedPackage === pkg.name"></div>
                                    </div>
                                    <div>
                                        <div class="font-bold text-xs text-paytrel-navy" x-text="pkg.name"></div>
                                        <div class="text-[10px] text-paytrel-steel" x-text="pkg.channels"></div>
                                    </div>
                                </div>
                                <div class="font-bold font-mono text-sm text-paytrel-navy" x-text="'₦' + Number(pkg.price).toLocaleString(undefined, {minimumFractionDigits: 2})"></div>
                            </div>
                        </label>
                    </template>
                </div>
                <input type="hidden" name="amount" :value="getPackagePrice()">
            </div>

            <!-- Save Decoder -->
            <div class="flex items-center gap-2">
                <input type="checkbox" name="save_decoder" id="save_decoder" value="1" checked class="rounded border-paytrel-fog text-paytrel-evergreen focus:ring-paytrel-mint w-4 h-4">
                <label for="save_decoder" class="text-xs text-paytrel-steel">
                    Save smartcard to decoders list for rapid monthly renewals
                </label>
            </div>

            <!-- Summary & Wallet Info -->
            <div class="p-4 rounded-2xl bg-paytrel-mist border border-paytrel-fog space-y-1.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-paytrel-steel">Subscription Cost:</span>
                    <span class="font-bold font-mono text-paytrel-navy" x-text="'₦' + Number(getPackagePrice()).toLocaleString(undefined, {minimumFractionDigits: 2})"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-paytrel-steel">Convenience Fee:</span>
                    <span class="font-bold font-mono text-paytrel-navy">₦100.00</span>
                </div>
                <div class="flex justify-between border-t border-paytrel-fog pt-1.5">
                    <span class="text-paytrel-steel">Total Debit:</span>
                    <span class="font-bold font-mono text-paytrel-navy" x-text="'₦' + Number(getPackagePrice() + 100).toLocaleString(undefined, {minimumFractionDigits: 2})"></span>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-full bg-paytrel-navy hover:bg-paytrel-navy700 text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-md">
                <span>Review & Confirm Subscription</span>
                <i data-lucide="arrow-right" class="w-4 h-4 text-paytrel-mint"></i>
            </button>
        </form>
    </div>
</div>
@endsection
