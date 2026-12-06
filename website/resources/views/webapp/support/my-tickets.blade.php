@extends('layouts.webapp')

@section('title', 'My Support Tickets - Paytrel')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.support.help') }}" class="hover:text-paytrel-navy">Support</a>
                <span>/</span>
                <span class="text-paytrel-evergreen font-bold">My Tickets</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-paytrel-navy">Support Tickets</h1>
            <p class="text-sm text-paytrel-steel mt-0.5">Track and view updates for your previously reported enquiries and complaints.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('app.support.ticket') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-paytrel-navy text-white text-sm font-semibold hover:bg-paytrel-navy700 transition shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4 text-paytrel-mint"></i>
                <span>Create New Ticket</span>
            </a>
        </div>
    </div>

    @include('webapp.support._nav')

    @if(session('success'))
        <div class="p-4 rounded-xl bg-paytrel-mint/30 border border-paytrel-evergreen/30 text-paytrel-navy text-sm font-medium flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-paytrel-evergreen shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Table of Tickets (Page 115: My Support Tickets) -->
    <div class="bg-white rounded-3xl border border-paytrel-fog shadow-sm overflow-hidden">
        @if($tickets->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-paytrel-mist/40 text-paytrel-steel text-xs uppercase font-semibold border-b border-paytrel-cloud">
                        <th class="py-3.5 px-6">Ticket ID</th>
                        <th class="py-3.5 px-6">Category & Subject</th>
                        <th class="py-3.5 px-6">Transaction Ref</th>
                        <th class="py-3.5 px-6">Date Logged</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paytrel-cloud">
                    @foreach($tickets as $tkt)
                    <tr class="hover:bg-paytrel-mist/20 transition">
                        <td class="py-4 px-6 font-mono font-bold text-paytrel-navy text-xs">
                            {{ $tkt->ticket_number }}
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-bold text-paytrel-navy">{{ $tkt->transaction_type ?: 'General Support' }}</div>
                            <div class="text-xs text-paytrel-steel line-clamp-1 max-w-xs">{{ $tkt->description }}</div>
                        </td>
                        <td class="py-4 px-6 font-mono text-xs text-paytrel-steel">
                            {{ $tkt->transaction_ref ?: '—' }}
                        </td>
                        <td class="py-4 px-6 text-xs text-paytrel-steel">
                            {{ $tkt->created_at ? $tkt->created_at->format('M d, Y · h:i A') : 'Just now' }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $tkt->status === 'resolved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ ucfirst($tkt->status ?: 'Open') }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('app.support.ticket.show', $tkt->ticket_number) }}" class="px-3 py-1.5 rounded-lg bg-white border border-paytrel-fog text-xs font-semibold text-paytrel-navy hover:bg-paytrel-mist transition">
                                View Thread
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-paytrel-cloud">
            {{ $tickets->links() }}
        </div>
        @else
        <div class="p-12 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-paytrel-mist flex items-center justify-center text-paytrel-steel mb-3">
                <i data-lucide="inbox" class="w-7 h-7 text-paytrel-evergreen"></i>
            </div>
            <h3 class="text-base font-bold font-sora text-paytrel-navy">No Support Tickets Logged</h3>
            <p class="text-sm text-paytrel-steel mt-1 max-w-sm mx-auto">You currently have no open disputes or support tickets with Paytrel.</p>
            <div class="mt-4">
                <a href="{{ route('app.support.ticket') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-paytrel-navy text-white text-xs font-semibold hover:bg-paytrel-navy700 transition">
                    Log a Complaint
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
