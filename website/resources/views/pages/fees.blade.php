@extends('layouts.app')

@section('title', 'Fees & Charges — Radical Transparency | Paytrel')
@section('meta_description', 'A completely transparent breakdown of all Paytrel fees, transfer charges, funding rates, and statutory taxes. Zero hidden deductions.')

@section('content')
    <section class="bg-paytrel-navy text-white py-16 sm:py-24 border-b border-paytrel-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-paytrel-mint">Radical Transparency</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    Fees and Charges: What you see is what you pay.
                </h1>
                <p class="text-lg text-paytrel-fog leading-relaxed">
                    No asterisk charges, no surprise monthly maintenance deductions, and no arbitrary card fees. Every kobo is disclosed upfront before you authorize any transaction.
                </p>
            </div>
        </div>
    </section>

    <!-- Comprehensive Fee Schedules Table -->
    <section class="py-20 sm:py-24 bg-white border-b border-paytrel-cloud">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12">
                <h2 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy">Schedule of Standard Fees</h2>
                <p class="text-sm text-paytrel-slate mt-2">All rates quoted in Nigerian Naira (NGN).</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border border-paytrel-cloud rounded-2xl overflow-hidden">
                    <thead class="bg-paytrel-navy text-white font-sora text-xs uppercase tracking-wider">
                        <tr>
                            <th class="p-4 sm:p-5">Service / Operation</th>
                            <th class="p-4 sm:p-5">Paytrel Fee</th>
                            <th class="p-4 sm:p-5">Statutory / Partner Fee</th>
                            <th class="p-4 sm:p-5">Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paytrel-cloud text-paytrel-slate">
                        <tr class="hover:bg-paytrel-mist">
                            <td class="p-4 sm:p-5 font-bold text-paytrel-navy">Account Opening & Maintenance</td>
                            <td class="p-4 sm:p-5 font-bold text-paytrel-evergreen">₦0.00 (Free)</td>
                            <td class="p-4 sm:p-5">₦0.00</td>
                            <td class="p-4 sm:p-5 text-xs">No monthly ledger fees, SMS fees, or maintenance dues.</td>
                        </tr>

                        <tr class="hover:bg-paytrel-mist">
                            <td class="p-4 sm:p-5 font-bold text-paytrel-navy">Wallet Inbound Funding (Bank Transfer)</td>
                            <td class="p-4 sm:p-5 font-bold text-paytrel-evergreen">₦0.00 (Free)</td>
                            <td class="p-4 sm:p-5">₦0.00</td>
                            <td class="p-4 sm:p-5 text-xs">Transfer from any commercial bank app to your virtual account.</td>
                        </tr>

                        <tr class="hover:bg-paytrel-mist">
                            <td class="p-4 sm:p-5 font-bold text-paytrel-navy">Bank Transfer (Below ₦5,000)</td>
                            <td class="p-4 sm:p-5 font-semibold text-paytrel-navy">₦10.00</td>
                            <td class="p-4 sm:p-5">₦0.00</td>
                            <td class="p-4 sm:p-5 text-xs">Standard interbank switching cost.</td>
                        </tr>

                        <tr class="hover:bg-paytrel-mist">
                            <td class="p-4 sm:p-5 font-bold text-paytrel-navy">Bank Transfer (₦5,001 - ₦50,000)</td>
                            <td class="p-4 sm:p-5 font-semibold text-paytrel-navy">₦25.00</td>
                            <td class="p-4 sm:p-5">₦50.00 EMTL (if &gt; ₦10,000)</td>
                            <td class="p-4 sm:p-5 text-xs">Electronic Money Transfer Levy mandated by Federal Govt.</td>
                        </tr>

                        <tr class="hover:bg-paytrel-mist">
                            <td class="p-4 sm:p-5 font-bold text-paytrel-navy">Bank Transfer (Above ₦50,000)</td>
                            <td class="p-4 sm:p-5 font-semibold text-paytrel-navy">₦50.00</td>
                            <td class="p-4 sm:p-5">₦50.00 EMTL</td>
                            <td class="p-4 sm:p-5 text-xs">Flat fee regardless of how high the transfer amount is.</td>
                        </tr>

                        <tr class="hover:bg-paytrel-mist">
                            <td class="p-4 sm:p-5 font-bold text-paytrel-navy">Airtime & Data Purchases</td>
                            <td class="p-4 sm:p-5 font-bold text-paytrel-evergreen">₦0.00 (Free)</td>
                            <td class="p-4 sm:p-5">₦0.00</td>
                            <td class="p-4 sm:p-5 text-xs text-paytrel-evergreen font-semibold">Includes up to 3% cash rebate credited to your wallet.</td>
                        </tr>

                        <tr class="hover:bg-paytrel-mist">
                            <td class="p-4 sm:p-5 font-bold text-paytrel-navy">Electricity Token Purchase</td>
                            <td class="p-4 sm:p-5 font-semibold text-paytrel-navy">₦100.00</td>
                            <td class="p-4 sm:p-5">₦0.00</td>
                            <td class="p-4 sm:p-5 text-xs">DISCO gateway vending surcharge passed at net cost.</td>
                        </tr>

                        <tr class="hover:bg-paytrel-mist">
                            <td class="p-4 sm:p-5 font-bold text-paytrel-navy">Cable TV Renewal (DStv, GOtv)</td>
                            <td class="p-4 sm:p-5 font-bold text-paytrel-evergreen">₦0.00 (Free)</td>
                            <td class="p-4 sm:p-5">₦0.00</td>
                            <td class="p-4 sm:p-5 text-xs">Pay exact bouquet price with no convenience fee.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- The Zero Hidden Fees Guarantee -->
    <section class="py-20 sm:py-24 bg-paytrel-mist">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-16 h-16 rounded-full bg-paytrel-successBg text-paytrel-evergreen flex items-center justify-center mx-auto mb-6">
                <i data-lucide="shield-check" class="w-8 h-8"></i>
            </div>
            <h2 class="text-3xl font-bold font-sora text-paytrel-navy mb-4">Our Zero Surprise Fee Guarantee</h2>
            <p class="text-base text-paytrel-slate leading-relaxed max-w-2xl mx-auto mb-8">
                If you ever notice a charge or deduction on your Paytrel statement that was not explicitly displayed on your authorization screen, report it to our desk immediately for a 100% refund.
            </p>
            <a href="{{ route('report-issue') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-full text-sm font-bold bg-paytrel-navy text-white hover:bg-paytrel-navy700 transition font-sora">
                Report a Billing Discrepancy &rarr;
            </a>
        </div>
    </section>
@endsection
