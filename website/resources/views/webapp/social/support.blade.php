@extends('layouts.webapp')

@section('title', 'Social Boost Support & Dispute — LedgerPay')

@section('content')
<div class="max-w-2xl mx-auto space-y-7">
    <!-- Header -->
    <div>
        <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
            <a href="{{ route('app.social.dashboard') }}" class="hover:text-ledgerpay-navy">Social Boost</a>
            <span>/</span>
            <span class="text-ledgerpay-evergreen">Support & Resolution</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
            Campaign Support Desk
        </h1>
        <p class="text-xs text-ledgerpay-steel mt-0.5">
            Report delayed delivery, partial counts, or link issues. Our operations team audits tickets under a 4-hour SLA.
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-ledgerpay-fog shadow-sm space-y-6">
        <form action="{{ route('app.social.support.submit') }}" method="POST" class="space-y-6">
            @csrf

            <!-- 1. Related Campaign Order -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">1. Select Associated Campaign (Optional)</label>
                <select name="order_ref" class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-xs font-semibold text-ledgerpay-navy">
                    <option value="">-- General Campaign Question / Non-Order Related --</option>
                    @foreach($orders as $o)
                        <option value="{{ $o->order_ref }}" {{ ($orderRef === $o->order_ref) ? 'selected' : '' }}>
                            {{ $o->order_ref }} — {{ $o->platform }} {{ $o->package_name }} ({{ number_format($o->quantity) }} Qty)
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 2. Issue Type -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-2">2. Nature of Issue</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <label class="cursor-pointer flex items-center gap-2.5 p-3.5 rounded-2xl border border-ledgerpay-fog hover:border-ledgerpay-mint transition has-[:checked]:border-ledgerpay-evergreen has-[:checked]:bg-emerald-50/50">
                        <input type="radio" name="issue_type" value="delivery_delay" checked class="text-ledgerpay-evergreen focus:ring-ledgerpay-mint">
                        <span class="font-bold text-ledgerpay-navy">Delivery Delayed past SLA</span>
                    </label>

                    <label class="cursor-pointer flex items-center gap-2.5 p-3.5 rounded-2xl border border-ledgerpay-fog hover:border-ledgerpay-mint transition has-[:checked]:border-ledgerpay-evergreen has-[:checked]:bg-emerald-50/50">
                        <input type="radio" name="issue_type" value="count_discrepancy" class="text-ledgerpay-evergreen focus:ring-ledgerpay-mint">
                        <span class="font-bold text-ledgerpay-navy">Count Underdelivery / Drop</span>
                    </label>

                    <label class="cursor-pointer flex items-center gap-2.5 p-3.5 rounded-2xl border border-ledgerpay-fog hover:border-ledgerpay-mint transition has-[:checked]:border-ledgerpay-evergreen has-[:checked]:bg-emerald-50/50">
                        <input type="radio" name="issue_type" value="wrong_link" class="text-ledgerpay-evergreen focus:ring-ledgerpay-mint">
                        <span class="font-bold text-ledgerpay-navy">Incorrect Link Provided</span>
                    </label>

                    <label class="cursor-pointer flex items-center gap-2.5 p-3.5 rounded-2xl border border-ledgerpay-fog hover:border-ledgerpay-mint transition has-[:checked]:border-ledgerpay-evergreen has-[:checked]:bg-emerald-50/50">
                        <input type="radio" name="issue_type" value="billing_refund" class="text-ledgerpay-evergreen focus:ring-ledgerpay-mint">
                        <span class="font-bold text-ledgerpay-navy">Billing & Wallet Refund</span>
                    </label>
                </div>
            </div>

            <!-- 3. Subject -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">3. Ticket Subject</label>
                <input type="text" name="subject" value="{{ $selectedOrder ? 'Inquiry regarding ' . $selectedOrder->order_ref : '' }}" placeholder="Summary of what occurred..." required
                       class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-xs font-semibold text-ledgerpay-navy">
            </div>

            <!-- 4. Message -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">4. Detailed Description</label>
                <textarea name="message" rows="4" placeholder="Please provide exact details, timestamps, or screenshot links to speed up our investigation..." required
                          class="w-full px-4 py-3 rounded-2xl border border-ledgerpay-fog bg-ledgerpay-mist/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ledgerpay-mint text-xs text-ledgerpay-navy leading-relaxed"></textarea>
            </div>

            <!-- SLA Commitment Card -->
            <div class="p-4 rounded-2xl bg-ledgerpay-mist border border-ledgerpay-fog flex items-center gap-3 text-xs">
                <i data-lucide="clock" class="w-5 h-5 text-ledgerpay-evergreen shrink-0"></i>
                <div class="text-ledgerpay-steel leading-snug">
                    <strong class="text-ledgerpay-navy block">Guaranteed 4-Hour Response Window</strong>
                    If an order is confirmed non-deliverable due to network constraints, your wallet is refunded automatically.
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-full bg-ledgerpay-navy hover:bg-ledgerpay-navy700 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-md">
                <i data-lucide="send" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Submit Support Ticket</span>
            </button>
        </form>
    </div>
</div>
@endsection
