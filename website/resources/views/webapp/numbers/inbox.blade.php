@extends('layouts.webapp')

@section('title', 'SMS Inbox — Virtual Numbers — LedgerPay')

@section('content')
<div class="space-y-6" x-data="{
    copied: '',
    copyCode(code) {
        navigator.clipboard.writeText(code);
        this.copied = code;
        setTimeout(() => this.copied = '', 2000);
    }
}">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.numbers.dashboard') }}" class="hover:text-ledgerpay-navy">Virtual Numbers</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">SMS Inbox</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Virtual SMS Inbox
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Real-time inbound SMS messages, OTP tokens, and carrier verifications.
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if($selectedNumber)
                <form method="POST" action="{{ route('app.numbers.simulate', $selectedNumber->id) }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-full bg-ledgerpay-mist border border-ledgerpay-fog text-ledgerpay-navy font-bold text-xs hover:bg-ledgerpay-mint/30 transition flex items-center gap-1.5 shadow-sm" title="Simulate incoming test SMS">
                        <i data-lucide="play" class="w-3.5 h-3.5 text-ledgerpay-evergreen"></i>
                        <span>Simulate Incoming SMS</span>
                    </button>
                </form>
            @endif
            <a href="{{ route('app.numbers.browse') }}" class="px-4 py-2 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
                <span>Get Another Number</span>
            </a>
        </div>
    </div>

    <!-- Number Filter Bar -->
    @if($numbers->isNotEmpty())
        <div class="flex items-center gap-2 overflow-x-auto pb-2">
            <a href="{{ route('app.numbers.inbox') }}" class="px-4 py-2 rounded-full text-xs font-bold transition {{ !$selectedNumber || request()->route('id') === null ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white border border-ledgerpay-fog text-ledgerpay-steel hover:text-ledgerpay-navy' }}">
                All Active Numbers
            </a>
            @foreach($numbers as $num)
                <a href="{{ route('app.numbers.inbox', $num->id) }}" class="px-3.5 py-2 rounded-full text-xs font-bold transition flex items-center gap-1.5 shrink-0 {{ $selectedNumber && $selectedNumber->id === $num->id ? 'bg-ledgerpay-navy text-white shadow-sm' : 'bg-white border border-ledgerpay-fog text-ledgerpay-steel hover:text-ledgerpay-navy' }}">
                    <span>{{ $num->flag_emoji }}</span>
                    <span class="font-mono">{{ $num->phone_number }}</span>
                </a>
            @endforeach
        </div>
    @endif

    <!-- Inbox Messages Stream -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
        @if($messages->isEmpty())
            <div class="py-12 text-center space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-ledgerpay-mist text-ledgerpay-steel flex items-center justify-center mx-auto">
                    <i data-lucide="mail-open" class="w-6 h-6"></i>
                </div>
                <h3 class="font-bold text-sm text-ledgerpay-navy font-sora">Inbox is Empty</h3>
                <p class="text-xs text-ledgerpay-steel max-w-sm mx-auto">
                    Any SMS sent to your virtual number will instantly appear here with the verification code detected.
                </p>
                @if($selectedNumber)
                    <form method="POST" action="{{ route('app.numbers.simulate', $selectedNumber->id) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-ledgerpay-mint text-ledgerpay-navy text-xs font-bold hover:bg-emerald-200 transition">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            <span>Test Live SMS Reception</span>
                        </button>
                    </form>
                @endif
            </div>
        @else
            <div class="divide-y divide-ledgerpay-fog/60">
                @foreach($messages as $msg)
                    <div class="py-4 space-y-2 hover:bg-ledgerpay-mist/20 rounded-xl px-2 transition">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-ledgerpay-navy text-ledgerpay-mint flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(substr($msg->sender, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-bold text-xs font-sora text-ledgerpay-navy">{{ $msg->sender }}</h4>
                                        <span class="text-[10px] font-mono text-ledgerpay-steel">via {{ $msg->virtualNumber?->phone_number }}</span>
                                    </div>
                                    <span class="text-[10px] text-ledgerpay-steel">{{ $msg->received_at->format('M d, Y • H:i:s') }} ({{ $msg->received_at->diffForHumans() }})</span>
                                </div>
                            </div>

                            @if($msg->code)
                                <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-xl">
                                    <span class="text-[10px] uppercase font-bold text-ledgerpay-evergreen tracking-wider">Code:</span>
                                    <span class="font-mono font-bold text-xs text-ledgerpay-navy tracking-wider">{{ $msg->code }}</span>
                                    <button type="button" @click="copyCode('{{ $msg->code }}')" class="text-ledgerpay-evergreen hover:text-emerald-800 text-xs font-bold font-sora ml-1" title="Copy code">
                                        <span x-show="copied === '{{ $msg->code }}'">Copied!</span>
                                        <span x-show="copied !== '{{ $msg->code }}'"><i data-lucide="copy" class="w-3.5 h-3.5"></i></span>
                                    </button>
                                </div>
                            @endif
                        </div>

                        <!-- Message Body -->
                        <div class="pl-10 text-xs text-ledgerpay-navy leading-relaxed bg-ledgerpay-mist/30 p-3 rounded-xl border border-ledgerpay-fog/40">
                            {{ $msg->message_body }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-ledgerpay-fog">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
