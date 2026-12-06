@extends('layouts.webapp')

@section('title', 'Create Support Ticket - LedgerPay')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.support.help') }}" class="hover:text-ledgerpay-navy">Support</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">New Ticket</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Create Support Ticket</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Report a specific problem, dispute or enquiry directly to our technical support queue.</p>
        </div>

        <a href="{{ route('app.support.tickets') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mist transition shadow-sm">
            <i data-lucide="list" class="w-3.5 h-3.5 text-ledgerpay-steel"></i>
            <span>My Tickets</span>
        </a>
    </div>

    @include('webapp.support._nav')

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-ledgerpay-error text-sm font-medium">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Ticket Form Card (Page 114: Create Support Ticket) -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8">
        <form method="POST" action="{{ route('app.support.ticket.submit') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Issue Category</label>
                    <select name="category" required class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm bg-white">
                        <option value="Transfer Dispute">Transfer Dispute / Delayed Settlement</option>
                        <option value="Electricity Bill">Prepaid Electricity Token Issue</option>
                        <option value="Data & Airtime">Data Bundle / Airtime Not Delivered</option>
                        <option value="Cable TV">Cable TV Smartcard Activation</option>
                        <option value="Virtual Card">Virtual Card Decline / Funding</option>
                        <option value="KYC Verification">KYC Tier Upgrade & Verification</option>
                        <option value="General Support">General Account Enquiry</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Priority Level</label>
                    <select name="priority" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm bg-white">
                        <option value="Normal">Normal — General inquiry</option>
                        <option value="High" selected>High — Value not received</option>
                        <option value="Urgent">Urgent — Account compromised / fraud</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Subject</label>
                <input type="text" name="subject" required placeholder="e.g. Electricity token not generated for IKEDC purchase" value="{{ old('subject') }}" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Related Transaction Reference (Optional)</label>
                <input type="text" name="transaction_ref" value="{{ old('transaction_ref', $preselectedRef) }}" placeholder="e.g. PTR-17632910" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm font-mono">
                <span class="text-[11px] text-ledgerpay-steel mt-1 block">If this issue relates to a specific payment or transfer, include the reference number.</span>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Detailed Description</label>
                <textarea name="description" rows="5" required placeholder="Describe the issue in detail, including recipient bank details, meter numbers, or error messages encountered..." class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm">{{ old('description') }}</textarea>
            </div>

            <div class="pt-4 border-t border-ledgerpay-cloud flex items-center justify-between">
                <span class="text-xs text-ledgerpay-steel">Our support team replies via email & in-app thread.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition shadow-sm">
                    Submit Support Ticket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
