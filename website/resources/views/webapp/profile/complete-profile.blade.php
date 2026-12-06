@extends('layouts.auth')

@section('title', 'Complete Your Onboarding — LedgerPay')

@section('content')
    <div class="space-y-6">
        <!-- Step Progress Indicator (Step 3/3) -->
        <div class="flex gap-2">
            <span class="flex-1 h-1.5 bg-ledgerpay-navy rounded-full"></span>
            <span class="flex-1 h-1.5 bg-ledgerpay-navy rounded-full"></span>
            <span class="flex-1 h-1.5 bg-ledgerpay-navy rounded-full"></span>
        </div>

        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-evergreen font-mono">Customer Onboarding</span>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight mt-1">
                Complete your profile
            </h1>
            <p class="text-sm text-ledgerpay-slate mt-1.5">
                Set up your legal names and phone number to generate your dedicated virtual account and unlock Tier-1 limits.
            </p>
        </div>

        <form action="{{ route('app.complete-profile.submit') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Name Split: First Name, Middle Name, Last Name -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">First Name *</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $user->first_name ?? '') }}" required placeholder="Oluwaseun" class="w-full px-3.5 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Middle Name</label>
                    <input type="text" name="middle_name" value="{{ old('middle_name', $user->middle_name ?? '') }}" placeholder="Optional" class="w-full px-3.5 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Last Name *</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $user->last_name ?? '') }}" required placeholder="Adeleke" class="w-full px-3.5 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>
            </div>

            <!-- Phone Number & Date of Birth -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Phone Number *</label>
                    <div class="relative">
                        <i data-lucide="smartphone" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone ?? '') }}" required placeholder="0803 555 0142" class="w-full pl-10 pr-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Date of Birth *</label>
                    <div class="relative">
                        <i data-lucide="calendar" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d') ?? '1995-06-15') }}" required class="w-full pl-10 pr-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Residential Street Address *</label>
                <div class="relative">
                    <i data-lucide="map-pin" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input type="text" name="address" value="{{ old('address', $user->address ?? '14 Adeola Odeku Street') }}" required placeholder="e.g. 14 Adeola Odeku Street" class="w-full pl-10 pr-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">City / LGA *</label>
                    <input type="text" name="city" value="{{ old('city', $user->city ?? 'Victoria Island') }}" required placeholder="e.g. Victoria Island" class="w-full px-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">State *</label>
                    <select name="state" required class="w-full px-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                        <option value="Lagos" {{ old('state', $user->state ?? 'Lagos') === 'Lagos' ? 'selected' : '' }}>Lagos</option>
                        <option value="Abuja (FCT)" {{ old('state', $user->state) === 'Abuja (FCT)' ? 'selected' : '' }}>Abuja (FCT)</option>
                        <option value="Rivers" {{ old('state', $user->state) === 'Rivers' ? 'selected' : '' }}>Rivers</option>
                        <option value="Oyo" {{ old('state', $user->state) === 'Oyo' ? 'selected' : '' }}>Oyo</option>
                        <option value="Kano" {{ old('state', $user->state) === 'Kano' ? 'selected' : '' }}>Kano</option>
                        <option value="Enugu" {{ old('state', $user->state) === 'Enugu' ? 'selected' : '' }}>Enugu</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Occupation / Business *</label>
                <div class="relative">
                    <i data-lucide="briefcase" class="w-4 h-4 text-ledgerpay-steel absolute left-3.5 top-3.5"></i>
                    <input type="text" name="occupation" value="{{ old('occupation', $user->occupation ?? 'Software Consultant') }}" required placeholder="e.g. Software Consultant / Merchant" class="w-full pl-10 pr-4 py-3 bg-white border border-ledgerpay-fog rounded-xl text-[15px] text-ledgerpay-navy focus:outline-none focus:border-ledgerpay-evergreen">
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md flex items-center justify-center gap-2 mt-4">
                <span>Save Profile & Proceed to KYC</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>
    </div>
@endsection
