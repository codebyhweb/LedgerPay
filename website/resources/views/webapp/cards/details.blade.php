@extends('layouts.webapp')

@section('title', "Card Details — {$card->brand} ({$card->card_id}) — LedgerPay")

@section('content')
<div class="space-y-6 max-w-4xl mx-auto" x-data="{
    revealed: false,
    revealing: false,
    revealError: '',
    pan: '{{ $card->masked_pan }}',
    cvv: '•••',
    pin: '',
    showModal: false,
    copied: '',
    copyText(text, label) {
        navigator.clipboard.writeText(text);
        this.copied = label;
        setTimeout(() => this.copied = '', 2000);
    },
    async revealDetails() {
        this.revealing = true;
        this.revealError = '';
        try {
            let res = await fetch('{{ route('app.cards.reveal', $card->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ transaction_pin: this.pin })
            });
            let data = await res.json();
            if (data.success) {
                this.pan = data.pan;
                this.cvv = data.cvv;
                this.revealed = true;
                this.showModal = false;
                this.pin = '';
            } else {
                this.revealError = data.message || 'Verification failed';
            }
        } catch (e) {
            this.revealError = 'Connection error, please try again.';
        } finally {
            this.revealing = false;
        }
    }
}">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.cards.dashboard') }}" class="hover:text-ledgerpay-navy">Virtual Cards</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">{{ $card->card_id }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                {{ $card->brand }} {{ $card->currency }} Card Details
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Cardholder information, billing address, security controls and real-time transaction records.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.cards.fund', $card->id) }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-mint text-ledgerpay-navy font-bold text-xs hover:bg-emerald-200 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Fund Card</span>
            </a>
            <a href="{{ route('app.cards.settings', $card->id) }}" class="px-4 py-2.5 rounded-full bg-white border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="settings" class="w-4 h-4 text-ledgerpay-steel"></i>
                <span>Card Settings</span>
            </a>
        </div>
    </div>

    <!-- Main Card & Specs Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- 3D Card Skin -->
        <div class="space-y-4">
            <div class="relative rounded-3xl p-7 text-white shadow-xl overflow-hidden {{ $card->brand === 'VISA' ? 'bg-gradient-to-br from-[#101D32] via-[#1c3254] to-[#0a1320]' : 'bg-gradient-to-br from-[#241332] via-[#432057] to-[#140b1e]' }} border border-white/10">
                <div class="flex items-center justify-between relative z-10">
                    <div class="flex items-center gap-2">
                        <span class="font-sora font-extrabold tracking-tight text-white text-xl">ledgerpay</span>
                        <span class="text-[10px] font-mono uppercase px-2 py-0.5 rounded bg-white/15 text-ledgerpay-mint">{{ $card->currency }}</span>
                    </div>
                    <span class="text-sm font-bold tracking-widest uppercase font-mono text-white/90">
                        {{ $card->brand }}
                    </span>
                </div>

                <!-- EMV Chip & Contactless -->
                <div class="mt-8 flex items-center justify-between relative z-10">
                    <div class="w-11 h-8 rounded-md bg-amber-300/80 border border-amber-200 flex items-center justify-center">
                        <div class="w-7 h-5 border-t border-b border-amber-600/50"></div>
                    </div>
                    <i data-lucide="wifi" class="w-6 h-6 text-white/70 rotate-90"></i>
                </div>

                <!-- 16-Digit Card Number with Reveal -->
                <div class="mt-8 relative z-10">
                    <div class="flex items-center justify-between">
                        <p class="font-mono text-lg sm:text-xl tracking-[0.2em] font-bold text-white/95" x-text="pan">
                            {{ $card->masked_pan }}
                        </p>
                        <button type="button" @click="copyText(pan, 'pan')" class="text-xs text-ledgerpay-mint hover:underline font-mono ml-2 shrink-0" title="Copy Card Number">
                            <span x-show="copied === 'pan'">Copied!</span>
                            <span x-show="copied !== 'pan'"><i data-lucide="copy" class="w-4 h-4"></i></span>
                        </button>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="mt-8 flex items-end justify-between relative z-10">
                    <div>
                        <span class="text-[9px] uppercase tracking-wider text-ledgerpay-fog/70 block">Cardholder</span>
                        <span class="font-sora text-xs font-bold tracking-wide text-white uppercase">{{ $card->cardholder_name }}</span>
                    </div>
                    <div class="flex items-center gap-5 text-right">
                        <div>
                            <span class="text-[9px] uppercase tracking-wider text-ledgerpay-fog/70 block">Expires</span>
                            <span class="font-mono text-xs font-bold text-white">{{ $card->expiry_month }}/{{ substr($card->expiry_year, -2) }}</span>
                        </div>
                        <div>
                            <span class="text-[9px] uppercase tracking-wider text-ledgerpay-fog/70 block">CVV</span>
                            <span class="font-mono text-xs font-bold text-ledgerpay-mint" x-text="cvv">•••</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reveal & Freeze Toggle Actions -->
            <div class="flex items-center gap-3">
                <button type="button" @click="showModal = true" x-show="!revealed" class="flex-1 py-3 px-4 rounded-2xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition flex items-center justify-center gap-2 shadow-sm">
                    <i data-lucide="lock" class="w-4 h-4 text-ledgerpay-mint"></i>
                    <span>Securely Reveal Full Number & CVV</span>
                </button>
                <div x-show="revealed" class="flex-1 py-3 px-4 rounded-2xl bg-emerald-50 text-ledgerpay-evergreen text-xs font-bold flex items-center justify-center gap-2 border border-emerald-200">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Credentials Unlocked</span>
                </div>

                <form method="POST" action="{{ route('app.cards.freeze', $card->id) }}">
                    @csrf
                    <button type="submit" class="py-3 px-4 rounded-2xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-xs font-bold hover:bg-ledgerpay-mist transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="{{ $card->status === 'active' ? 'snowflake' : 'sun' }}" class="w-4 h-4 text-sky-600"></i>
                        <span>{{ $card->status === 'active' ? 'Freeze' : 'Unfreeze' }}</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Card Balances & Billing Address -->
        <div class="space-y-4">
            <!-- Balance Card -->
            <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-3">
                <span class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Available Card Balance</span>
                <div class="flex items-baseline justify-between">
                    <div class="text-3xl font-bold font-sora text-ledgerpay-navy">
                        {{ $card->currency === 'USD' ? '$' : '₦' }}{{ number_format($card->balance, 2) }}
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $card->status === 'active' ? 'bg-emerald-100 text-ledgerpay-evergreen' : 'bg-amber-100 text-amber-800' }}">
                        {{ ucfirst($card->status) }}
                    </span>
                </div>
                <div class="text-xs text-ledgerpay-steel border-t border-ledgerpay-fog pt-2.5 flex items-center justify-between">
                    <span>Card Identifier: <strong class="font-mono text-ledgerpay-navy">{{ $card->card_id }}</strong></span>
                    <a href="{{ route('app.cards.withdraw', $card->id) }}" class="font-bold text-ledgerpay-evergreen hover:underline">
                        Sweep to Wallet &rarr;
                    </a>
                </div>
            </div>

            <!-- Billing Address (Essential for US & Global checkout) -->
            <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-ledgerpay-steel">Official Billing Address</h3>
                    <span class="text-[10px] font-semibold text-ledgerpay-steel">Use for online checkouts</span>
                </div>
                <div class="space-y-1.5 text-xs">
                    <div class="flex items-center justify-between py-1 border-b border-ledgerpay-fog/60">
                        <span class="text-ledgerpay-steel">Street</span>
                        <span class="font-bold text-ledgerpay-navy">{{ $card->billing_address['street'] ?? '1201 N Orange St' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-ledgerpay-fog/60">
                        <span class="text-ledgerpay-steel">City & State</span>
                        <span class="font-bold text-ledgerpay-navy">{{ $card->billing_address['city'] ?? 'Wilmington' }}, {{ $card->billing_address['state'] ?? 'DE' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-ledgerpay-fog/60">
                        <span class="text-ledgerpay-steel">Postal Code / Zip</span>
                        <span class="font-mono font-bold text-ledgerpay-navy">{{ $card->billing_address['postal_code'] ?? '19801' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1">
                        <span class="text-ledgerpay-steel">Country</span>
                        <span class="font-bold text-ledgerpay-navy">{{ $card->billing_address['country'] ?? 'United States' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Spending Limits & Controls Overview -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold font-sora text-ledgerpay-navy">Security Controls & Limits</h3>
            <a href="{{ route('app.cards.settings', $card->id) }}" class="text-xs font-bold text-ledgerpay-evergreen hover:underline">
                Adjust Limits &rarr;
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
            <div class="p-3 rounded-2xl bg-ledgerpay-mist">
                <span class="text-ledgerpay-steel block text-[10px] font-bold uppercase">Daily Limit</span>
                <strong class="text-ledgerpay-navy text-sm font-sora">{{ $card->currency === 'USD' ? '$' : '₦' }}{{ number_format($card->daily_limit, 2) }}</strong>
            </div>
            <div class="p-3 rounded-2xl bg-ledgerpay-mist">
                <span class="text-ledgerpay-steel block text-[10px] font-bold uppercase">Monthly Limit</span>
                <strong class="text-ledgerpay-navy text-sm font-sora">{{ $card->currency === 'USD' ? '$' : '₦' }}{{ number_format($card->monthly_limit, 2) }}</strong>
            </div>
            <div class="p-3 rounded-2xl bg-ledgerpay-mist">
                <span class="text-ledgerpay-steel block text-[10px] font-bold uppercase">Online Payments</span>
                <strong class="text-ledgerpay-evergreen text-sm">{{ $card->online_payments_enabled ? 'Enabled' : 'Disabled' }}</strong>
            </div>
            <div class="p-3 rounded-2xl bg-ledgerpay-mist">
                <span class="text-ledgerpay-steel block text-[10px] font-bold uppercase">Intl Transactions</span>
                <strong class="text-ledgerpay-evergreen text-sm">{{ $card->international_enabled ? 'Enabled' : 'Disabled' }}</strong>
            </div>
        </div>
    </div>

    <!-- Recent Card Transactions -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold font-sora text-ledgerpay-navy">Transaction Activity</h3>
            <a href="{{ route('app.cards.transactions', $card->id) }}" class="text-xs font-bold text-ledgerpay-evergreen hover:underline">
                View Full Log &rarr;
            </a>
        </div>

        @if($transactions->isEmpty())
            <div class="py-8 text-center text-xs text-ledgerpay-steel">
                No activity yet on this card.
            </div>
        @else
            <div class="divide-y divide-ledgerpay-fog">
                @foreach($transactions as $tx)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-ledgerpay-mist flex items-center justify-center text-ledgerpay-navy shrink-0">
                                <i data-lucide="shopping-bag" class="w-4 h-4 text-ledgerpay-steel"></i>
                            </div>
                            <div>
                                <p class="font-bold text-xs text-ledgerpay-navy font-sora">{{ $tx->merchant_name }}</p>
                                <span class="text-[10px] text-ledgerpay-steel">{{ $tx->merchant_category ?? 'Card Transaction' }} • {{ $tx->created_at->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-xs font-mono text-ledgerpay-navy">
                                {{ $tx->currency === 'USD' ? '$' : '₦' }}{{ number_format($tx->amount, 2) }}
                            </div>
                            <span class="text-[10px] font-semibold {{ $tx->status === 'successful' ? 'text-ledgerpay-evergreen' : 'text-ledgerpay-error' }}">
                                {{ ucfirst($tx->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Danger Zone: Terminate Card -->
    <div class="p-5 rounded-2xl border border-red-200 bg-red-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h4 class="text-xs font-bold text-red-900 font-sora">Permanently Close This Card</h4>
            <p class="text-[11px] text-red-700 mt-0.5">
                Closing this card will immediately cancel all pending authorizations. Any remaining balance will be swept back to your wallet.
            </p>
        </div>
        <a href="{{ route('app.cards.terminate', $card->id) }}" class="px-4 py-2 rounded-xl bg-red-600 text-white font-bold text-xs hover:bg-red-700 transition shrink-0">
            Terminate Card
        </a>
    </div>

    <!-- Secure Reveal Modal (Alpine.js) -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @click.self="showModal = false">
        <div class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </div>
                    <h3 class="font-bold font-sora text-sm text-ledgerpay-navy">Authorization Required</h3>
                </div>
                <button type="button" @click="showModal = false" class="text-ledgerpay-steel hover:text-ledgerpay-navy">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <p class="text-xs text-ledgerpay-steel">
                Please enter your 4-digit transaction PIN to reveal full unmasked PAN and CVV security code.
            </p>

            <div x-show="revealError" class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold" x-text="revealError"></div>

            <div class="space-y-1.5">
                <label class="block text-[11px] font-bold uppercase text-ledgerpay-steel">Transaction PIN</label>
                <input type="password" maxlength="4" x-model="pin" placeholder="••••"
                       class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog text-center tracking-[0.5em] text-lg font-bold font-mono text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-navy">
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="button" @click="showModal = false" class="flex-1 py-2.5 rounded-xl border border-ledgerpay-fog text-ledgerpay-navy text-xs font-bold hover:bg-ledgerpay-mist transition">
                    Cancel
                </button>
                <button type="button" @click="revealDetails()" :disabled="revealing || pin.length < 4" class="flex-1 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition disabled:opacity-50">
                    <span x-show="!revealing">Reveal</span>
                    <span x-show="revealing">Verifying...</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
