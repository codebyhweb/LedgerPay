@extends('layouts.webapp')

@section('title', 'Saved Phone Numbers — Paytrel')

@section('content')
<div class="space-y-7">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.dashboard') }}" class="hover:text-paytrel-navy">Dashboard</a>
                <span>/</span>
                <span class="text-paytrel-evergreen">Beneficiaries</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
                Saved Phone Numbers
            </h1>
            <p class="text-xs text-paytrel-steel mt-0.5">
                Manage your frequent airtime and data recharge recipients.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('app.services.airtime') }}" class="px-4 py-2.5 rounded-full bg-paytrel-navy text-white font-bold text-xs hover:bg-paytrel-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="phone" class="w-4 h-4 text-paytrel-mint"></i>
                <span>Buy Airtime</span>
            </a>
            <a href="{{ route('app.services.data') }}" class="px-4 py-2.5 rounded-full bg-paytrel-mint text-paytrel-navy font-bold text-xs hover:bg-emerald-200 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="wifi" class="w-4 h-4 text-paytrel-evergreen"></i>
                <span>Buy Data</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Add New Phone (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-7 border border-paytrel-fog shadow-sm space-y-5">
            <div>
                <h2 class="font-sora font-bold text-base text-paytrel-navy">Add New Number</h2>
                <p class="text-xs text-paytrel-steel">Save a line for fast 1-click recharges.</p>
            </div>

            <form action="{{ route('app.services.saved-phones.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Network</label>
                    <select name="network" required class="w-full px-4 py-3 rounded-2xl border border-paytrel-fog bg-paytrel-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-paytrel-mint text-xs font-semibold text-paytrel-navy">
                        @foreach($networks as $net)
                            <option value="{{ $net }}">{{ $net }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Phone Number</label>
                    <input type="tel" name="phone" placeholder="08012345678" required
                           class="w-full px-4 py-3 rounded-2xl border border-paytrel-fog bg-paytrel-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-paytrel-mint text-xs font-semibold text-paytrel-navy">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Label / Contact Name (Optional)</label>
                    <input type="text" name="label" placeholder="e.g. Mum's Line, Office Router"
                           class="w-full px-4 py-3 rounded-2xl border border-paytrel-fog bg-paytrel-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-paytrel-mint text-xs font-semibold text-paytrel-navy">
                </div>

                <button type="submit" class="w-full py-3 rounded-full bg-paytrel-navy hover:bg-paytrel-navy700 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4 text-paytrel-mint"></i>
                    <span>Save Phone Number</span>
                </button>
            </form>
        </div>

        <!-- Saved Numbers List (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-paytrel-fog shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-sora font-bold text-base text-paytrel-navy">Saved Numbers ({{ $savedPhones->count() }})</h2>
                <span class="text-xs text-paytrel-steel">Instant Auto-fill</span>
            </div>

            @if($savedPhones->isEmpty())
                <div class="py-12 text-center space-y-3">
                    <div class="w-12 h-12 rounded-full bg-paytrel-mist flex items-center justify-center mx-auto text-paytrel-steel">
                        <i data-lucide="bookmark" class="w-6 h-6"></i>
                    </div>
                    <p class="text-xs text-paytrel-steel">You haven't saved any numbers yet. Add one on the left!</p>
                </div>
            @else
                <div class="divide-y divide-paytrel-fog">
                    @foreach($savedPhones as $sp)
                        <div class="py-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-paytrel-mist border border-paytrel-fog flex items-center justify-center font-bold font-sora text-xs text-paytrel-navy">
                                    {{ substr($sp->network, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold text-xs text-paytrel-navy flex items-center gap-1.5">
                                        <span>{{ $sp->label ?: $sp->network }}</span>
                                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-paytrel-mist border border-paytrel-fog text-paytrel-steel">{{ $sp->network }}</span>
                                    </div>
                                    <div class="text-[11px] font-mono text-paytrel-steel mt-0.5">{{ $sp->phone }}</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('app.services.airtime', ['phone' => $sp->phone, 'network' => $sp->network]) }}"
                                   class="px-3 py-1.5 rounded-full bg-paytrel-mist hover:bg-paytrel-mint text-paytrel-navy text-[11px] font-bold transition">
                                    Recharge
                                </a>
                                <form action="{{ route('app.services.saved-phones.destroy', $sp->id) }}" method="POST" onsubmit="return confirm('Remove this phone number?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-paytrel-steel hover:text-paytrel-error rounded-full transition" title="Delete">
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
