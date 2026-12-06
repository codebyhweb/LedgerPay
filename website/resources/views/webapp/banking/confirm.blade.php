@extends('layouts.webapp')

@section('title', 'Transaction Confirmation — LedgerPay')

@section('content')
    <div class="max-w-md mx-auto space-y-7">
        <div>
            <a href="{{ route('app.banking.transfer') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ledgerpay-steel hover:text-ledgerpay-navy mb-2">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Edit Details</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Confirm Transaction
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Verify the recipient and settlement amount before PIN entry.
            </p>
        </div>

        <div class="bg-white rounded-3xl border border-ledgerpay-cloud p-6 sm:p-8 shadow-sm space-y-6">
            <div class="text-center py-2 space-y-1">
                <span class="text-xs text-ledgerpay-steel font-medium">Transaction Amount</span>
                <div class="text-4xl font-bold font-sora text-ledgerpay-navy font-mono">
                    ₦{{ number_format((float) ($details['amount'] ?? 45000), 2) }}
                </div>
            </div>

            <div class="bg-ledgerpay-mist rounded-2xl p-5 space-y-3 text-xs">
                <div class="flex justify-between text-ledgerpay-slate">
                    <span>Beneficiary Name:</span>
                    <strong class="text-ledgerpay-navy font-bold text-sm">{{ $details['account_name'] ?? 'CHINEDU EMEKA NWOSU' }}</strong>
                </div>
                <div class="flex justify-between text-ledgerpay-slate">
                    <span>Bank:</span>
                    <span class="font-semibold text-ledgerpay-navy">{{ $details['bank_name'] ?? 'Guaranty Trust Bank' }}</span>
                </div>
                <div class="flex justify-between text-ledgerpay-slate">
                    <span>Account Number:</span>
                    <span class="font-mono text-ledgerpay-navy">{{ $details['account_number'] ?? '0234 567 891' }}</span>
                </div>
                <div class="flex justify-between text-ledgerpay-slate">
                    <span>Narration:</span>
                    <span class="text-ledgerpay-steel">{{ $details['narration'] ?? 'Bank transfer' }}</span>
                </div>
                <div class="flex justify-between text-ledgerpay-slate">
                    <span>Transfer Surcharge:</span>
                    <span class="font-mono text-ledgerpay-navy">₦10.00</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-ledgerpay-cloud text-sm font-bold text-ledgerpay-navy">
                    <span>Total Debit:</span>
                    <span class="font-mono">₦{{ number_format((float) ($details['amount'] ?? 45000) + 10, 2) }}</span>
                </div>
            </div>

            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] leading-relaxed">
                <strong>Important:</strong> Interbank settlements via NIP are processed immediately and are irreversible once authorized with your transaction PIN.
            </div>

            <form action="{{ route('app.banking.transfer.execute') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="bank_name" value="{{ $details['bank_name'] ?? 'Guaranty Trust Bank' }}">
                <input type="hidden" name="account_number" value="{{ $details['account_number'] ?? '0234567891' }}">
                <input type="hidden" name="account_name" value="{{ $details['account_name'] ?? 'CHINEDU EMEKA NWOSU' }}">
                <input type="hidden" name="amount" value="{{ $details['amount'] ?? '45000' }}">
                <input type="hidden" name="narration" value="{{ $details['narration'] ?? 'Bank transfer' }}">

                <div>
                    <label class="block text-xs font-bold text-ledgerpay-navy uppercase tracking-wider mb-2 text-center">
                        Enter 4-Digit Transaction PIN
                    </label>
                    <input type="password" name="pin" maxlength="4" placeholder="••••" required autofocus
                           class="w-full max-w-xs mx-auto block py-3 px-4 bg-white border-2 border-ledgerpay-navy rounded-2xl text-center font-mono text-2xl tracking-widest text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    <div class="text-[11px] text-ledgerpay-steel text-center mt-1.5">
                        Demo PIN: <code class="text-ledgerpay-evergreen font-bold">1234</code>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <a href="{{ route('app.banking.transfer') }}" class="py-3.5 rounded-full bg-ledgerpay-mist text-ledgerpay-navy font-bold text-xs text-center hover:bg-ledgerpay-cloud transition">
                        Cancel
                    </a>
                    <button type="submit" class="py-3.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition shadow-md">
                        Authorize Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
