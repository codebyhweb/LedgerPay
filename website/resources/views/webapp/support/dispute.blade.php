@extends('layouts.webapp')

@section('title', 'Report Transaction Dispute - LedgerPay')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.support.help') }}" class="hover:text-ledgerpay-navy">Support</a>
                <span>/</span>
                <span class="text-ledgerpay-error font-bold">Dispute</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Report Transaction Problem</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Submit a formal investigation request for delayed, failed or disputed transactions.</p>
        </div>

        <a href="{{ route('app.transactions.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mist transition shadow-sm">
            <i data-lucide="list" class="w-3.5 h-3.5 text-ledgerpay-steel"></i>
            <span>All Transactions</span>
        </a>
    </div>

    @include('webapp.support._nav')

    <!-- Zero Loss Policy Card -->
    <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-start gap-3">
        <i data-lucide="shield-check" class="w-5 h-5 text-ledgerpay-evergreen shrink-0 mt-0.5"></i>
        <div class="text-xs text-emerald-950 leading-relaxed">
            <span class="font-bold">Interbank Dispute Protection:</span> Once a dispute is logged, our switch operations team pings the recipient bank clearing switch via NIP Session ID. Under CBN guidelines, unconfirmed interbank debits are reversed within 24 to 48 business hours.
        </div>
    </div>

    <!-- Dispute Form (Page 117: Report Transaction Problem) -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8">
        <form method="POST" action="{{ route('app.support.ticket.submit') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="category" value="Transaction Dispute">
            <input type="hidden" name="priority" value="High">

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Transaction Reference</label>
                <input type="text" name="transaction_ref" value="{{ old('transaction_ref', $selectedRef) }}" required placeholder="e.g. PTR-173829104" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm font-mono">
                <span class="text-[11px] text-ledgerpay-steel mt-1 block">Copy the reference code from your transaction details or bank statement.</span>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Select Dispute Reason</label>
                <select name="subject" required class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm bg-white">
                    <option value="Debited but recipient bank not credited">Account debited but beneficiary bank not credited (NIP Delay)</option>
                    <option value="Electricity bill paid but no token generated">Electricity bill paid but no meter token generated</option>
                    <option value="Airtime or data purchased but line not credited">Airtime / Data bundle deducted but line not credited</option>
                    <option value="Cable TV subscription not activated">Cable TV payment confirmed but viewing not restored</option>
                    <option value="Duplicate or double debit on wallet">Duplicate / double debit on wallet balance</option>
                    <option value="Unauthorized / Suspicious debit">Unauthorized debit / Suspicious transfer</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Additional Details & Context</label>
                <textarea name="description" rows="4" required placeholder="Please provide recipient account number, meter number or phone number, and any error message displayed..." class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm"></textarea>
            </div>

            <div class="pt-4 border-t border-ledgerpay-cloud flex items-center justify-between">
                <span class="text-xs text-ledgerpay-steel">Dispute reference will be assigned immediately.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition shadow-sm">
                    Submit Dispute Request
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
