<!-- Support Desk Sub-Tabs Navigation (Pages 111 - 119) -->
<div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-paytrel-cloud scrollbar-none text-sm">
    <a href="{{ route('app.support.help') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.help') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Help Center
    </a>
    <a href="{{ route('app.support.faqs') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.faqs') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        FAQs
    </a>
    <a href="{{ route('app.support.contact') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.contact') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Contact Channels
    </a>
    <a href="{{ route('app.support.ticket') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.ticket') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Create Ticket
    </a>
    <a href="{{ route('app.support.tickets') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.tickets') || request()->routeIs('app.support.ticket.show') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        My Tickets
    </a>
    <a href="{{ route('app.support.dispute') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.dispute') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Dispute Transaction
    </a>
    <a href="{{ route('app.support.security-report') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.security-report') ? 'bg-red-600 text-white shadow-sm' : 'bg-white text-paytrel-error hover:bg-red-50 border border-paytrel-cloud' }}">
        Security Report
    </a>
    <a href="{{ route('app.support.status') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.support.status') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Service Status
    </a>
</div>
