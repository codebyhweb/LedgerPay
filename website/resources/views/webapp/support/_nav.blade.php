<!-- Support Desk Sub-Tabs Navigation (Pages 111 - 119) -->
<div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-ledgerpay-cloud scrollbar-none text-sm">
    <a href="{{ route('app.support.help') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.help') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Help Center
    </a>
    <a href="{{ route('app.support.faqs') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.faqs') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        FAQs
    </a>
    <a href="{{ route('app.support.contact') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.contact') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Contact Channels
    </a>
    <a href="{{ route('app.support.ticket') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.ticket') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Create Ticket
    </a>
    <a href="{{ route('app.support.tickets') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.tickets') || request()->routeIs('app.support.ticket.show') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        My Tickets
    </a>
    <a href="{{ route('app.support.dispute') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.dispute') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Dispute Transaction
    </a>
    <a href="{{ route('app.support.security-report') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.security-report') ? 'bg-red-600 text-white shadow-sm' : 'bg-white text-ledgerpay-error hover:bg-red-50 border border-ledgerpay-cloud' }}">
        Security Report
    </a>
    <a href="{{ route('app.support.status') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.status') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Service Status
    </a>
</div>
