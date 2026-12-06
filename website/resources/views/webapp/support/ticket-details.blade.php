@extends('layouts.webapp')

@section('title', 'Ticket ' . $ticket->ticket_number . ' - Paytrel')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.support.tickets') }}" class="hover:text-paytrel-navy">Support Tickets</a>
                <span>/</span>
                <span class="text-paytrel-evergreen font-bold font-mono">{{ $ticket->ticket_number }}</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-paytrel-navy">Ticket Details & Thread</h1>
            <p class="text-sm text-paytrel-steel mt-0.5">Live dispute conversation and technical investigation updates.</p>
        </div>

        <a href="{{ route('app.support.tickets') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-paytrel-fog text-xs font-semibold text-paytrel-navy hover:bg-paytrel-mist transition shadow-sm">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-paytrel-steel"></i>
            <span>All Tickets</span>
        </a>
    </div>

    @include('webapp.support._nav')

    <!-- Ticket Summary Banner (Page 116: Ticket Details) -->
    <div class="bg-white rounded-3xl border border-paytrel-fog shadow-sm p-6 md:p-8 space-y-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-paytrel-cloud">
            <div>
                <span class="font-mono text-xs font-bold text-paytrel-steel uppercase tracking-wider">{{ $ticket->ticket_number }}</span>
                <h2 class="text-lg font-bold font-sora text-paytrel-navy mt-0.5">{{ $ticket->transaction_type ?: 'Support Enquiry' }}</h2>
                <div class="text-xs text-paytrel-steel mt-0.5">Logged on {{ $ticket->created_at ? $ticket->created_at->format('M d, Y · h:i A') : 'Today' }}</div>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $ticket->status === 'resolved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    Status: {{ ucfirst($ticket->status ?: 'Open') }}
                </span>
            </div>
        </div>

        @if($ticket->transaction_ref)
        <div class="p-4 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud flex items-center justify-between text-xs">
            <div>
                <span class="text-paytrel-steel">Associated Transaction Reference:</span>
                <span class="font-mono font-bold text-paytrel-navy ml-1">{{ $ticket->transaction_ref }}</span>
            </div>
            <a href="{{ route('app.transactions.show', $ticket->transaction_ref) }}" class="font-bold text-paytrel-evergreen hover:text-paytrel-navy">
                View Transaction &rarr;
            </a>
        </div>
        @endif

        <!-- Message Thread -->
        <div class="pt-4 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-paytrel-steel">Conversation History</h3>

            <!-- User Initial Message -->
            <div class="p-5 rounded-2xl bg-paytrel-mist/40 border border-paytrel-cloud space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-paytrel-navy">You (Customer)</span>
                    <span class="text-paytrel-steel">{{ $ticket->created_at ? $ticket->created_at->format('h:i A') : 'Just now' }}</span>
                </div>
                <p class="text-xs text-paytrel-navy leading-relaxed whitespace-pre-line">
                    {{ $ticket->description }}
                </p>
            </div>

            <!-- Agent Reply -->
            <div class="p-5 rounded-2xl bg-emerald-50/60 border border-emerald-200 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <div class="flex items-center gap-1.5 font-bold text-emerald-950">
                        <i data-lucide="shield-check" class="w-4 h-4 text-paytrel-evergreen"></i>
                        <span>Paytrel Dispute Resolution Operations</span>
                    </div>
                    <span class="text-emerald-800 font-medium">Auto-Response</span>
                </div>
                <p class="text-xs text-emerald-950 leading-relaxed">
                    Hello {{ auth()->user()->first_name ?? 'there' }}, thank you for contacting Paytrel Customer Operations. Your complaint has been allocated ticket number <strong>{{ $ticket->ticket_number }}</strong>. Our settlement team has initiated a query with the respective banking/telecom gateway. An update will be posted here and sent to {{ $ticket->email }}.
                </p>
            </div>
        </div>

        <!-- Reply Form -->
        <div class="pt-4 border-t border-paytrel-cloud">
            <h3 class="text-xs font-bold uppercase tracking-wider text-paytrel-steel mb-3">Post a Reply / Update</h3>
            <form method="POST" action="{{ route('app.support.ticket.submit') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="category" value="{{ $ticket->transaction_type ?: 'Follow-up' }}">
                <input type="hidden" name="subject" value="Re: {{ $ticket->ticket_number }}">
                <input type="hidden" name="transaction_ref" value="{{ $ticket->transaction_ref }}">
                <textarea name="description" rows="3" required placeholder="Type additional details or attach extra bank reference notes..." class="w-full px-4 py-2.5 rounded-xl border border-paytrel-fog focus:border-paytrel-navy focus:ring-0 text-sm"></textarea>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2 rounded-xl bg-paytrel-navy text-white text-xs font-bold hover:bg-paytrel-navy700 transition">
                        Send Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
