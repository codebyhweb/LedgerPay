@extends('layouts.app')

@section('title', 'Report a Transaction Issue — Dispute Resolution Desk | Paytrel')
@section('meta_description', 'Dedicated customer dispute desk for delayed bank transfers, missing electricity tokens, or billing discrepancies. Direct ticket generation and tracking.')

@section('content')
    <section class="bg-paytrel-navy text-white py-16 sm:py-20 border-b border-paytrel-navy700">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-red-300">Direct Dispute Desk</span>
            <h1 class="text-3xl sm:text-4xl font-bold font-sora tracking-tight mt-2 mb-3">
                Report a Transaction Issue
            </h1>
            <p class="text-base text-paytrel-fog">
                Experiencing a delayed interbank transfer, missing token, or unacknowledged debit? Submit your reference code below. Our dispute automation desk will immediately query the central switch.
            </p>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Ticket Success Alert -->
            @if(session('ticket_success'))
                <div class="mb-8 p-6 rounded-2xl bg-paytrel-successBg border-2 border-paytrel-evergreen text-paytrel-navy space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-paytrel-evergreen text-white flex items-center justify-center">
                            <i data-lucide="check" class="w-5 h-5"></i>
                        </div>
                        <h3 class="font-bold font-sora text-lg text-paytrel-evergreen">Dispute Ticket Successfully Logged</h3>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-paytrel-mint font-mono text-sm">
                        Ticket Reference: <strong class="text-paytrel-evergreen text-base">{{ session('ticket_success')['ticket'] }}</strong>
                    </div>
                    <p class="text-sm text-paytrel-slate leading-relaxed">
                        {{ session('ticket_success')['message'] }} You will receive automated status updates at your email address.
                    </p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-8 p-4 rounded-xl bg-paytrel-errorBg border border-red-300 text-paytrel-error text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-paytrel-mist p-8 sm:p-10 rounded-3xl border border-paytrel-cloud">
                <form action="{{ route('report-issue.submit') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Your Full Name *</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="e.g. Oluwaseun Adeleke" class="w-full px-4 py-3 rounded-xl bg-white border border-paytrel-fog text-sm text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Email Address (for ticket updates) *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com" class="w-full px-4 py-3 rounded-xl bg-white border border-paytrel-fog text-sm text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Phone Number</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="0803 555 0142" class="w-full px-4 py-3 rounded-xl bg-white border border-paytrel-fog text-sm text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Transaction Type *</label>
                            <select name="transaction_type" required class="w-full px-4 py-3 rounded-xl bg-white border border-paytrel-fog text-sm text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                                <option value="">Select Category...</option>
                                <option value="Bank Transfer (Outbound)">Bank Transfer (Outbound NIP)</option>
                                <option value="Wallet Top-Up (Inbound)">Wallet Top-Up (Inbound Transfer)</option>
                                <option value="Electricity Token">Electricity Meter Token</option>
                                <option value="Airtime or Data">Airtime or Data Bundle</option>
                                <option value="Cable TV Subscription">Cable TV Renewal</option>
                                <option value="Other / Fee Discrepancy">Other / Billing Discrepancy</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Transaction Reference Number *</label>
                            <input type="text" name="transaction_ref" value="{{ old('transaction_ref') }}" required placeholder="e.g. PT-8942-7721 or Session ID" class="w-full px-4 py-3 rounded-xl bg-white border border-paytrel-fog text-sm font-mono text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                            <span class="text-[11px] text-paytrel-steel mt-1 block">Found on your Paytrel receipt or bank debit alert.</span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Amount (₦)</label>
                            <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" placeholder="25000.00" class="w-full px-4 py-3 rounded-xl bg-white border border-paytrel-fog text-sm text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-navy mb-1.5">Description of Problem *</label>
                        <textarea name="description" rows="4" required placeholder="Describe what occurred (e.g. Recipient has not received funds after 2 hours; Token was not generated on meter; etc.)" class="w-full px-4 py-3 rounded-xl bg-white border border-paytrel-fog text-sm text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">{{ old('description') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-4 bg-paytrel-navy text-white rounded-full font-bold text-sm hover:bg-paytrel-navy700 transition font-sora shadow-md">
                            Submit Dispute Ticket &rarr;
                        </button>
                    </div>
                </form>
            </div>

            <!-- Resolution Timelines Notice -->
            <div class="mt-8 p-5 bg-paytrel-mist rounded-2xl border border-paytrel-cloud text-xs text-paytrel-slate leading-relaxed space-y-1">
                <strong class="text-paytrel-navy block text-sm">Dispute Resolution Service Level Agreement (SLA):</strong>
                <div>• <strong>Automated NIP Session Query:</strong> 15 – 45 minutes</div>
                <div>• <strong>Utility / DISCO Token Re-generation:</strong> Within 1 hour</div>
                <div>• <strong>Interbank Reversal Settlement:</strong> 2 – 24 hours depending on the destination bank clearing cycle.</div>
            </div>
        </div>
    </section>
@endsection
