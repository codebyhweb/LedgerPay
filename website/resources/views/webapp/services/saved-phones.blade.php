@extends('layouts.webapp')

@section('title', 'Saved Phone Numbers — LedgerPay')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-ledgerpay-navy">Dashboard</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Beneficiaries</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Saved Phone Numbers
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Manage your frequent airtime and data recharge recipients.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.services.airtime') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="phone" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Buy Airtime</span>
            </a>
            <a href="{{ route('app.services.data') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-mint text-ledgerpay-navy font-bold text-xs hover:bg-emerald-200 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="wifi" class="w-4 h-4 text-ledgerpay-evergreen"></i>
                <span>Buy Data</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Add New Phone (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-7 border border-ledgerpay-fog shadow-sm space-y-5">
            <div>
                <h2 class="font-sora font-bold text-base text-ledgerpay-navy">Add New Number</h2>
                <p class="text-xs text-ledgerpay-steel">Save a line for fast 1-click recharges.</p>
            </div>

            <form action="{{ route('app.services.saved-phones.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Network</label>
                    <select name="network" required class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-xs font-semibold text-ledgerpay-navy">
                        @foreach($networks as $net)
                            <option value="{{ $net }}">{{ $net }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Phone Number</label>
                    <input type="tel" name="phone" placeholder="08012345678" required
                           class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-xs font-semibold text-ledgerpay-navy">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Label / Contact Name (Optional)</label>
                    <input type="text" name="label" placeholder="e.g. Mum's Line, Office Router"
                           class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-xs font-semibold text-ledgerpay-navy">
                </div>

                <button type="submit" class="w-full py-3 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4 text-ledgerpay-mint"></i>
                    <span>Save Phone Number</span>
                </button>
            </form>
        </div>

        <!-- Saved Numbers List (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-ledgerpay-fog shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-sora font-bold text-base text-ledgerpay-navy">Saved Numbers ({{ $savedPhones->count() }})</h2>
                <span class="text-xs text-ledgerpay-steel">Instant Auto-fill</span>
            </div>

            @if($savedPhones->isEmpty())
                <div class="py-12 text-center space-y-3">
                    <div class="w-12 h-12 rounded-full bg-ledgerpay-mist flex items-center justify-center mx-auto text-ledgerpay-steel">
                        <i data-lucide="bookmark" class="w-6 h-6"></i>
                    </div>
                    <p class="text-xs text-ledgerpay-steel">You haven't saved any numbers yet. Add one on the left!</p>
                </div>
            @else
                <div class="divide-y divide-ledgerpay-fog">
                    @foreach($savedPhones as $sp)
                        <div class="py-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog flex items-center justify-center font-bold font-sora text-xs text-ledgerpay-navy">
                                    {{ substr($sp->network, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold text-xs text-ledgerpay-navy flex items-center gap-1.5">
                                        <span>{{ $sp->label ?: $sp->network }}</span>
                                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-ledgerpay-mist border border-ledgerpay-fog text-ledgerpay-steel">{{ $sp->network }}</span>
                                    </div>
                                    <div class="text-[11px] font-mono text-ledgerpay-steel mt-0.5">{{ $sp->phone }}</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('app.services.airtime', ['phone' => $sp->phone, 'network' => $sp->network]) }}"
                                   class="px-3 py-1.5 rounded-full bg-ledgerpay-mist hover:bg-ledgerpay-mint text-ledgerpay-navy text-[11px] font-bold transition">
                                    Recharge
                                </a>
                                <form action="{{ route('app.services.saved-phones.destroy', $sp->id) }}" method="POST" onsubmit="return confirm('Remove this phone number?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-ledgerpay-steel hover:text-ledgerpay-error rounded-full transition" title="Delete">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
