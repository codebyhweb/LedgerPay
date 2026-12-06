@extends('layouts.webapp')

@section('title', 'Global Search — Paytrel')

@section('content')
    <div class="space-y-7 max-w-4xl mx-auto">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-paytrel-evergreen font-mono">Platform Finder</span>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-paytrel-navy tracking-tight mt-1">
                Global Search
            </h1>
            <p class="text-xs text-paytrel-steel mt-0.5">
                Search transactions by reference, saved beneficiaries, and Paytrel products.
            </p>
        </div>

        <!-- Search Bar Input Card -->
        <div class="bg-white p-4 sm:p-5 rounded-3xl border border-paytrel-cloud shadow-sm">
            <form action="{{ route('app.search') }}" method="GET" class="relative">
                <i data-lucide="search" class="w-5 h-5 text-paytrel-steel absolute left-4 top-3.5"></i>
                <input type="text" name="q" value="{{ $query }}" autofocus placeholder="Type e.g. Chinedu, MTN, electricity, Providus, transfer..."
                       class="w-full pl-12 pr-28 py-3 bg-paytrel-mist border border-paytrel-cloud rounded-2xl text-sm font-medium text-paytrel-navy focus:outline-none focus:border-paytrel-evergreen">
                <button type="submit" class="absolute right-2 top-2 px-4 py-2 bg-paytrel-navy text-white text-xs font-bold rounded-xl hover:bg-paytrel-navy700 transition">
                    Search
                </button>
            </form>

            <div class="flex items-center gap-2 pt-3 text-xs text-paytrel-steel">
                <span class="font-semibold text-paytrel-navy">Suggestions:</span>
                <a href="{{ route('app.search', ['q' => 'transfer']) }}" class="hover:underline text-paytrel-evergreen">transfer</a> •
                <a href="{{ route('app.search', ['q' => 'MTN']) }}" class="hover:underline text-paytrel-evergreen">MTN</a> •
                <a href="{{ route('app.search', ['q' => 'electricity']) }}" class="hover:underline text-paytrel-evergreen">electricity</a> •
                <a href="{{ route('app.search', ['q' => 'Providus']) }}" class="hover:underline text-paytrel-evergreen">Providus</a>
            </div>
        </div>

        @if($query !== '')
            <!-- Search Results -->
            <div class="space-y-6">
                <!-- Matching Transactions -->
                <div class="bg-white rounded-3xl border border-paytrel-cloud shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-paytrel-cloud flex items-center justify-between">
                        <h3 class="font-bold font-sora text-sm text-paytrel-navy flex items-center gap-2">
                            <i data-lucide="history" class="w-4 h-4 text-paytrel-evergreen"></i>
                            <span>Transactions ({{ $transactions->count() }})</span>
                        </h3>
                    </div>

                    <div class="divide-y divide-paytrel-cloud">
                        @forelse($transactions as $tx)
                            <a href="{{ route('app.banking.receipt', $tx->reference) }}" class="p-4 sm:px-6 flex items-center justify-between gap-4 hover:bg-paytrel-mist/40 transition">
                                <div>
                                    <div class="font-bold text-sm text-paytrel-navy font-sora">{{ $tx->title }}</div>
                                    <div class="text-xs text-paytrel-steel">{{ $tx->category }} • Ref: <span class="font-mono text-paytrel-slate">{{ $tx->reference }}</span></div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold font-sora text-sm {{ $tx->is_credit ? 'text-paytrel-evergreen' : 'text-paytrel-navy' }}">
                                        {{ $tx->is_credit ? '+' : '-' }}{{ $tx->formatted_amount }}
                                    </div>
                                    <span class="text-[10px] text-paytrel-steel">{{ $tx->created_at->format('d M Y') }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="p-8 text-center text-xs text-paytrel-steel">
                                No transactions matched "{{ $query }}".
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Matching Beneficiaries -->
                @if($beneficiaries->isNotEmpty())
                    <div class="bg-white rounded-3xl border border-paytrel-cloud shadow-sm overflow-hidden">
                        <div class="p-5 border-b border-paytrel-cloud">
                            <h3 class="font-bold font-sora text-sm text-paytrel-navy flex items-center gap-2">
                                <i data-lucide="users" class="w-4 h-4 text-paytrel-evergreen"></i>
                                <span>Saved Beneficiaries ({{ $beneficiaries->count() }})</span>
                            </h3>
                        </div>
                        <div class="divide-y divide-paytrel-cloud">
                            @foreach($beneficiaries as $ben)
                                <div class="p-4 sm:px-6 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-paytrel-mint text-paytrel-navy font-bold font-sora text-xs flex items-center justify-center">
                                            {{ $ben->initials }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-sm text-paytrel-navy">{{ $ben->name }}</div>
                                            <div class="text-xs text-paytrel-steel">{{ $ben->bank_name }} • {{ $ben->account_number }}</div>
                                        </div>
                                    </div>
                                    <a href="{{ route('app.banking.transfer') }}?account={{ $ben->account_number }}&bank={{ urlencode($ben->bank_name) }}" class="px-3.5 py-1.5 rounded-full bg-paytrel-navy text-white text-xs font-bold hover:bg-paytrel-navy700 transition">
                                        Send Money
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Services & Products Directory -->
        <div class="bg-white rounded-3xl border border-paytrel-cloud shadow-sm p-6 space-y-4">
            <h3 class="font-bold font-sora text-sm text-paytrel-navy">Products, Services & Features</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @foreach($services as $svc)
                    <a href="{{ $svc['url'] }}" class="p-4 rounded-2xl border border-paytrel-cloud hover:border-paytrel-evergreen hover:bg-paytrel-mist/40 transition flex items-center gap-3.5 group">
                        <div class="w-10 h-10 rounded-xl bg-paytrel-successBg text-paytrel-evergreen flex items-center justify-center shrink-0 group-hover:scale-105 transition">
                            <i data-lucide="{{ $svc['icon'] }}" class="w-5 h-5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-sm text-paytrel-navy font-sora">{{ $svc['name'] }}</span>
                                <span class="text-[10px] font-bold text-paytrel-steel uppercase">{{ $svc['category'] }}</span>
                            </div>
                            <p class="text-xs text-paytrel-steel mt-0.5 truncate">{{ $svc['description'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
