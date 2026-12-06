@extends('layouts.webapp')

@section('title', 'Transaction PIN - Paytrel')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-paytrel-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.security') }}" class="hover:text-paytrel-navy">Security</a>
                <span>/</span>
                <span class="text-paytrel-evergreen font-bold">Transaction PIN</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-paytrel-navy">Transaction Authorization PIN</h1>
            <p class="text-sm text-paytrel-steel mt-0.5">Set or update your 4-digit secret authorization PIN.</p>
        </div>

        <a href="{{ route('app.settings.security') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-paytrel-fog text-xs font-semibold text-paytrel-navy hover:bg-paytrel-mist transition shadow-sm">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-paytrel-steel"></i>
            <span>Back</span>
        </a>
    </div>

    @include('webapp.settings._nav')

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-paytrel-error text-sm font-medium">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-paytrel-fog shadow-sm p-6 md:p-8">
        <form method="POST" action="{{ route('app.settings.pin') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-steel mb-1">New 4-Digit PIN</label>
                <input type="password" name="pin" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" required placeholder="••••" class="w-full px-4 py-2.5 rounded-xl border border-paytrel-fog focus:border-paytrel-navy focus:ring-0 text-center text-lg font-mono tracking-widest">
                <span class="text-[11px] text-paytrel-steel mt-1 block text-center">4 numeric digits only</span>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-steel mb-1">Confirm 4-Digit PIN</label>
                <input type="password" name="pin_confirmation" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" required placeholder="••••" class="w-full px-4 py-2.5 rounded-xl border border-paytrel-fog focus:border-paytrel-navy focus:ring-0 text-center text-lg font-mono tracking-widest">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-paytrel-steel mb-1">Account Password (For Authorization)</label>
                <input type="password" name="current_password" required placeholder="Enter login password" class="w-full px-4 py-2.5 rounded-xl border border-paytrel-fog focus:border-paytrel-navy focus:ring-0 text-sm">
                <span class="text-[11px] text-paytrel-steel mt-1 block">Confirm your login password to prevent unauthorized PIN modifications.</span>
            </div>

            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-950 flex items-start gap-3">
                <i data-lucide="shield-alert" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5"></i>
                <div class="leading-relaxed">
                    <span class="font-bold">Security Rule:</span> Never share this PIN with anyone, including individuals claiming to work at Paytrel or your bank. Paytrel representatives will never ask for your PIN.
                </div>
            </div>

            <div class="pt-4 border-t border-paytrel-cloud flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-paytrel-navy text-white text-xs font-bold hover:bg-paytrel-navy700 transition shadow-sm">
                    Save Transaction PIN
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
