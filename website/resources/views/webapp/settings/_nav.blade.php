<!-- Settings & Profile Sub-Tabs Navigation (Pages 98 - 110) -->
<div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-ledgerpay-cloud scrollbar-none text-sm">
    <a href="{{ route('app.settings.profile') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.profile') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        My Profile
    </a>
    <a href="{{ route('app.settings.profile.edit') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.profile.edit') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Edit Details
    </a>
    <a href="{{ route('app.settings.verification') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.verification') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Verification / KYC
    </a>
    <a href="{{ route('app.settings.security') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.security') || request()->routeIs('app.settings.password') || request()->routeIs('app.settings.pin') || request()->routeIs('app.settings.biometrics') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Security & PIN
    </a>
    <a href="{{ route('app.settings.notifications') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.notifications') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Notifications
    </a>
    <a href="{{ route('app.settings.privacy') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.privacy') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Privacy & Consent
    </a>
    <a href="{{ route('app.settings.region') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.region') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Language & Region
    </a>
    <a href="{{ route('app.settings.linked-accounts') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.linked-accounts') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Linked Accounts
    </a>
    <a href="{{ route('app.settings.limits') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.limits') ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white text-ledgerpay-steel hover:text-ledgerpay-navy hover:bg-ledgerpay-cloud border border-ledgerpay-cloud' }}">
        Account Limits
    </a>
    <a href="{{ route('app.settings.deactivate') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.deactivate') ? 'bg-red-600 text-white shadow-sm' : 'bg-white text-ledgerpay-error hover:bg-red-50 border border-ledgerpay-cloud' }}">
        Deactivate Account
    </a>
</div>
