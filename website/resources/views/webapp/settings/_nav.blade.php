<!-- Settings & Profile Sub-Tabs Navigation (Pages 98 - 110) -->
<div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-paytrel-cloud scrollbar-none text-sm">
    <a href="{{ route('app.settings.profile') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.profile') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        My Profile
    </a>
    <a href="{{ route('app.settings.profile.edit') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.profile.edit') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Edit Details
    </a>
    <a href="{{ route('app.settings.verification') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.verification') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Verification / KYC
    </a>
    <a href="{{ route('app.settings.security') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.security') || request()->routeIs('app.settings.password') || request()->routeIs('app.settings.pin') || request()->routeIs('app.settings.biometrics') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Security & PIN
    </a>
    <a href="{{ route('app.settings.notifications') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.notifications') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Notifications
    </a>
    <a href="{{ route('app.settings.privacy') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.privacy') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Privacy & Consent
    </a>
    <a href="{{ route('app.settings.region') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.region') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Language & Region
    </a>
    <a href="{{ route('app.settings.linked-accounts') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.linked-accounts') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Linked Accounts
    </a>
    <a href="{{ route('app.settings.limits') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.limits') ? 'bg-paytrel-navy text-white shadow-sm' : 'bg-white text-paytrel-steel hover:text-paytrel-navy hover:bg-paytrel-cloud border border-paytrel-cloud' }}">
        Account Limits
    </a>
    <a href="{{ route('app.settings.deactivate') }}" class="px-4 py-2 rounded-xl font-semibold transition shrink-0 {{ request()->routeIs('app.settings.deactivate') ? 'bg-red-600 text-white shadow-sm' : 'bg-white text-paytrel-error hover:bg-red-50 border border-paytrel-cloud' }}">
        Deactivate Account
    </a>
</div>
