@extends('layouts.webapp')

@section('title', 'Electricity Bill Payment — LedgerPay')

@section('content')
<div class="max-w-2xl mx-auto space-y-7">
    <!-- Header -->
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.services.electricity') }}" class="hover:text-ledgerpay-navy">Electricity</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Bill Payment</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Pay Electricity Bill
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Prepaid token generation and postpaid bill settlement with instant verification.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6"
         x-data="{
             disco: '{{ $selectedDisco }}',
             meterNumber: '{{ $meterNumber }}',
             meterType: '{{ $meterType }}',
             amount: '',
             customerName: 'ADAEZE N. OKAFOR',
             address: '14 Admiralty Way, Lekki Phase 1, Lagos',
             verified: true,
             verifying: false,
             verifyMeter() {
                 if (this.meterNumber.length < 8) return;
                 this.verifying = true;
                 fetch('{{ route('app.services.electricity.verify') }}?disco=' + encodeURIComponent(this.disco) + '&meter=' + encodeURIComponent(this.meterNumber), {
                     headers: { 'Accept': 'application/json' }
                 })
                 .then(r => r.json())
                 .then(data => {
                     this.verifying = false;
                     if (data.success) {
                         this.customerName = data.data.customer_name;
                         this.address = data.data.address;
                         this.verified = true;
                     }
                 })
                 .catch(() => {
                     this.verifying = false;
                     this.customerName = 'ADAEZE N. OKAFOR';
                     this.verified = true;
                 });
             }
         }">

        <form action="{{ route('app.services.electricity.process') }}" method="POST" class="space-y-6">
            @csrf

            <!-- 1. DISCO Selection -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">1. Electricity Distribution Company (DISCO)</label>
                <div class="relative">
                    <select name="disco" x-model="disco" @change="verifyMeter()" required
                            class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-xs font-semibold text-ledgerpay-navy">
                        @foreach($discos as $code => $d)
                            <option value="{{ $code }}" {{ $selectedDisco === $code ? 'selected' : '' }}>
                                {{ $d['name'] }} — ({{ $d['coverage'] }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- 2. Meter Type -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">2. Meter Type</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer flex items-center justify-center p-3 rounded-2xl border-2 transition"
                           :class="meterType === 'prepaid' ? 'border-ledgerpay-evergreen bg-emerald-50/50' : 'border-ledgerpay-fog bg-white'">
                        <input type="radio" name="meter_type" value="prepaid" x-model="meterType" class="sr-only">
                        <span class="font-bold text-xs text-ledgerpay-navy flex items-center gap-2">
                            <i data-lucide="key" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                            Prepaid (Token)
                        </span>
                    </label>

                    <label class="cursor-pointer flex items-center justify-center p-3 rounded-2xl border-2 transition"
                           :class="meterType === 'postpaid' ? 'border-ledgerpay-evergreen bg-emerald-50/50' : 'border-ledgerpay-fog bg-white'">
                        <input type="radio" name="meter_type" value="postpaid" x-model="meterType" class="sr-only">
                        <span class="font-bold text-xs text-ledgerpay-navy flex items-center gap-2">
                            <i data-lucide="file-text" class="w-4 h-4 text-ledgerpay-navy"></i>
                            Postpaid (Bill)
                        </span>
                    </label>
                </div>
            </div>

            <!-- 3. Meter Number & Verification -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">3. Meter / Account Number</label>
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ledgerpay-steel">
                            <i data-lucide="hash" class="w-4 h-4"></i>
                        </div>
                        <input type="text" name="meter_number" x-model="meterNumber" placeholder="451299081234" required
                               class="w-full pl-10 pr-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-sm font-bold font-mono text-ledgerpay-navy">
                    </div>
                    <button type="button" @click="verifyMeter()" :disabled="verifying"
                            class="px-4 py-3 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog hover:bg-ledgerpay-mint text-ledgerpay-navy font-bold text-xs transition shrink-0 flex items-center gap-1.5">
                        <span x-show="!verifying">Validate Meter</span>
                        <span x-show="verifying" x-cloak>Checking...</span>
                    </button>
                </div>
            </div>

            <!-- Meter Verification Info Card -->
            <div x-show="verified" class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-ledgerpay-steel">Validated Customer Name:</span>
                    <span class="font-bold text-ledgerpay-navy" x-text="customerName"></span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-ledgerpay-steel">Installation Address:</span>
                    <span class="font-semibold text-ledgerpay-navy truncate max-w-[260px]" x-text="address"></span>
                </div>
                <input type="hidden" name="customer_name" :value="customerName">
                <input type="hidden" name="address" :value="address">
            </div>

            <!-- 4. Amount -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">4. Payment Amount (NGN)</label>
                <div class="relative mb-3">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ledgerpay-navy font-bold font-mono text-sm">
                        ₦
                    </div>
                    <input type="number" name="amount" x-model="amount" min="500" max="250000" step="100" placeholder="5000" required
                           class="w-full pl-10 pr-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-base font-bold font-mono text-ledgerpay-navy">
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach([2000, 5000, 10000, 20000] as $preset)
                        <button type="button" @click="amount = '{{ $preset }}'"
                                class="py-2 px-3 rounded-xl border border-ledgerpay-fog bg-white hover:bg-ledgerpay-mint/30 hover:border-ledgerpay-mint text-xs font-bold font-mono text-ledgerpay-navy transition text-center">
                            ₦{{ number_format($preset) }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Save Meter Checkbox -->
            <div class="flex items-center gap-2">
                <input type="checkbox" name="save_meter" id="save_meter" value="1" checked class="rounded border-ledgerpay-fog text-ledgerpay-evergreen focus:ring-ledgerpay-mint w-4 h-4">
                <label for="save_meter" class="text-xs text-ledgerpay-steel">
                    Save this meter number for future one-click recharges
                </label>
            </div>

            <!-- Fee & Summary Notice -->
            <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog space-y-1.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-ledgerpay-steel">Processing Fee:</span>
                    <span class="font-bold font-mono text-ledgerpay-navy">₦100.00</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-ledgerpay-steel">Wallet Balance:</span>
                    <span class="font-bold font-mono text-ledgerpay-navy">₦{{ number_format($user->wallet_balance, 2) }}</span>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-md">
                <i data-lucide="zap" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Generate Electricity Token</span>
            </button>
        </form>
    </div>
</div>
@endsection
