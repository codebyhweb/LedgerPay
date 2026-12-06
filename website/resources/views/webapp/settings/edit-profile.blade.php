@extends('layouts.webapp')

@section('title', 'Edit Profile - LedgerPay')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.settings.profile') }}" class="hover:text-ledgerpay-navy">Profile</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen font-bold">Edit Details</span>
            </div>
            <h1 class="text-2xl font-bold font-sora text-ledgerpay-navy">Edit Profile Details</h1>
            <p class="text-sm text-ledgerpay-steel mt-0.5">Update your permitted contact and residential profile information.</p>
        </div>

        <a href="{{ route('app.settings.profile') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mist transition shadow-sm">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-ledgerpay-steel"></i>
            <span>Cancel</span>
        </a>
    </div>

    @include('webapp.settings._nav')

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-ledgerpay-error text-sm font-medium">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card (Page 99: Edit Profile) -->
    <div class="bg-white rounded-3xl border border-ledgerpay-fog shadow-sm p-6 md:p-8">
        <form method="POST" action="{{ route('app.settings.profile.update') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Email Address (Locked)</label>
                    <input type="email" value="{{ $user->email }}" disabled class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-cloud bg-ledgerpay-mist text-ledgerpay-steel text-sm cursor-not-allowed">
                    <span class="text-[11px] text-ledgerpay-steel mt-1 block">To change email, submit a security ticket with 2FA verification.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Occupation / Profession</label>
                    <input type="text" name="occupation" value="{{ old('occupation', $user->occupation) }}" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm" placeholder="e.g. Software Engineer, Trader, Entrepreneur">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm" placeholder="e.g. Ikeja, Lekki, Abuja">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state', $user->state) }}" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm" placeholder="e.g. Lagos State">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-steel mb-1">Residential Street Address</label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}" class="w-full px-4 py-2.5 rounded-xl border border-ledgerpay-fog focus:border-ledgerpay-navy focus:ring-0 text-sm" placeholder="e.g. 14 Admiralty Way, Lekki Phase 1">
                </div>
            </div>

            <div class="pt-4 border-t border-ledgerpay-cloud flex items-center justify-end gap-3">
                <a href="{{ route('app.settings.profile') }}" class="px-5 py-2.5 rounded-xl border border-ledgerpay-fog text-xs font-semibold text-ledgerpay-navy hover:bg-ledgerpay-mist transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold hover:bg-ledgerpay-navy700 transition shadow-sm">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
