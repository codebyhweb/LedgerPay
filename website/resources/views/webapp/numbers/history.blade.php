@extends('layouts.webapp')

@section('title', 'Number Lease History — Paytrel')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.numbers.dashboard') }}" class="hover:text-paytrel-navy">Virtual Numbers</a>
                <span>/</span>
                <span class="text-paytrel-evergreen">History</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight">
                Number Lease History
            </h1>
            <p class="text-xs text-paytrel-steel mt-0.5">
                Audit record of all previously leased numbers, expired subscriptions, and released items.
            </p>
        </div>

        <a href="{{ route('app.numbers.browse') }}" class="px-4 py-2.5 rounded-full bg-paytrel-navy text-white font-bold text-xs hover:bg-paytrel-navy700 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus-circle" class="w-4 h-4 text-paytrel-mint"></i>
            <span>Browse Numbers</span>
        </a>
    </div>

    <!-- History Table -->
    <div class="p-6 rounded-3xl bg-white border border-paytrel-fog shadow-sm space-y-4">
        @if($numbers->isEmpty())
            <div class="py-12 text-center space-y-2">
                <i data-lucide="history" class="w-10 h-10 text-paytrel-steel/40 mx-auto"></i>
                <h3 class="font-bold text-sm text-paytrel-navy font-sora">No Number History</h3>
                <p class="text-xs text-paytrel-steel">All leased numbers will be catalogued here.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-paytrel-fog text-paytrel-steel uppercase text-[10px] font-bold">
                            <th class="pb-3">Reference & Date</th>
                            <th class="pb-3">Phone Number</th>
                            <th class="pb-3">Country & Service</th>
                            <th class="pb-3">Lease Expiry</th>
                            <th class="pb-3 text-right">Fee</th>
                            <th class="pb-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paytrel-fog/60">
                        @foreach($numbers as $num)
                            <tr class="hover:bg-paytrel-mist/40 transition">
                                <td class="py-3.5">
                                    <span class="font-bold text-paytrel-navy block">{{ $num->created_at->format('M d, Y') }}</span>
                                    <span class="text-[10px] font-mono text-paytrel-steel">{{ $num->number_ref }}</span>
                                </td>
                                <td class="py-3.5">
                                    <span class="font-mono font-bold text-paytrel-navy text-sm">{{ $num->phone_number }}</span>
                                </td>
                                <td class="py-3.5">
                                    <div class="flex items-center gap-1.5">
                                        <span>{{ $num->flag_emoji }}</span>
                                        <span class="font-bold text-paytrel-navy">{{ $num->country_name }}</span>
                                    </div>
                                    <span class="text-[10px] text-paytrel-steel">{{ $num->service_name }}</span>
                                </td>
                                <td class="py-3.5">
                                    <span class="font-sora text-paytrel-navy">{{ $num->expires_at->format('M d, Y') }}</span>
                                    <span class="text-[10px] text-paytrel-steel block">{{ $num->expires_at->diffForHumans() }}</span>
                                </td>
                                <td class="py-3.5 text-right font-mono font-bold text-paytrel-navy">
                                    ₦{{ number_format($num->price, 2) }}
                                </td>
                                <td class="py-3.5 text-right">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $num->status === 'active' ? 'bg-emerald-100 text-paytrel-evergreen' : ($num->status === 'released' ? 'bg-zinc-100 text-zinc-700' : 'bg-amber-100 text-amber-800') }}">
                                        {{ ucfirst($num->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-paytrel-fog">
                {{ $numbers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
