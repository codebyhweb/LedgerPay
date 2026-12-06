@props([
    'type' => 'line',
    'rows' => 4,
    'width' => 'full',
    'class' => '',
])

@if($type === 'card')
    <!-- LedgerPay Balance Hero Card Skeleton (Dark Theme) -->
    <div class="bg-ledgerpay-navy text-white p-7 sm:p-8 rounded-3xl relative overflow-hidden flex flex-col justify-between shadow-lg min-h-[220px] {{ $class }}">
        <div class="flex items-center justify-between mb-4">
            <div class="h-3.5 w-28 bg-ledgerpay-navy700 rounded-md animate-pulse"></div>
            <div class="h-5 w-16 bg-ledgerpay-navy700 rounded-full animate-pulse"></div>
        </div>
        <div class="space-y-2.5 my-3">
            <div class="h-8 w-48 bg-ledgerpay-navy700 rounded-xl animate-pulse"></div>
            <div class="h-3 w-32 bg-ledgerpay-navy700/60 rounded-md animate-pulse"></div>
        </div>
        <div class="flex items-center gap-3 pt-4 border-t border-ledgerpay-navy700/60">
            <div class="h-10 w-28 bg-ledgerpay-mint/30 rounded-full animate-pulse"></div>
            <div class="h-10 w-32 bg-ledgerpay-navy700 rounded-full animate-pulse"></div>
            <div class="h-10 w-10 bg-ledgerpay-navy700 rounded-full animate-pulse"></div>
        </div>
    </div>

@elseif($type === 'stats')
    <!-- Stat Metrics Grid Skeleton -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 {{ $class }}">
        @for($i = 0; $i < 3; $i++)
            <div class="bg-white p-5 rounded-2xl border border-ledgerpay-cloud shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <div class="h-3 w-20 bg-ledgerpay-cloud rounded animate-pulse"></div>
                    <div class="w-8 h-8 rounded-xl bg-ledgerpay-mist animate-pulse"></div>
                </div>
                <div class="h-6 w-32 bg-ledgerpay-cloud rounded-lg animate-pulse"></div>
                <div class="h-2.5 w-24 bg-ledgerpay-mist rounded animate-pulse"></div>
            </div>
        @endfor
    </div>

@elseif($type === 'table' || $type === 'list')
    <!-- Unified Transactions / List Skeleton -->
    <div class="bg-white rounded-2xl border border-ledgerpay-cloud p-4 sm:p-6 divide-y divide-ledgerpay-cloud {{ $class }}">
        @for($i = 0; $i < $rows; $i++)
            <div class="py-3.5 flex items-center justify-between gap-4 first:pt-0 last:pb-0">
                <div class="flex items-center gap-3.5 min-w-0 flex-1">
                    <div class="w-10 h-10 rounded-xl bg-ledgerpay-mist shrink-0 animate-pulse"></div>
                    <div class="space-y-1.5 flex-1 min-w-0">
                        <div class="h-4 {{ $i % 2 === 0 ? 'w-44' : 'w-36' }} bg-ledgerpay-cloud rounded animate-pulse"></div>
                        <div class="h-2.5 w-28 bg-ledgerpay-mist rounded animate-pulse"></div>
                    </div>
                </div>
                <div class="text-right space-y-1.5 shrink-0">
                    <div class="h-4 w-20 bg-ledgerpay-cloud rounded ml-auto animate-pulse"></div>
                    <div class="h-2.5 w-14 bg-ledgerpay-mist rounded ml-auto animate-pulse"></div>
                </div>
            </div>
        @endfor
    </div>

@elseif($type === 'form')
    <!-- Form Inputs Skeleton -->
    <div class="space-y-4 {{ $class }}">
        @for($i = 0; $i < $rows; $i++)
            <div class="space-y-1.5">
                <div class="h-3 w-28 bg-ledgerpay-cloud rounded animate-pulse"></div>
                <div class="h-12 w-full bg-white border border-ledgerpay-cloud rounded-xl animate-pulse"></div>
            </div>
        @endfor
        <div class="h-12 w-full bg-ledgerpay-navy/20 rounded-full animate-pulse mt-4"></div>
    </div>

@elseif($type === 'band')
    <!-- LedgerPay Brand Hero Band Skeleton -->
    <div class="h-12 rounded-r-[24px] bg-ledgerpay-cloud animate-pulse {{ $class }}" style="width: {{ $width }};"></div>

@elseif($type === 'circle')
    <!-- Circular Skeleton -->
    <div class="rounded-full bg-ledgerpay-cloud animate-pulse {{ $class }}"></div>

@else
    <!-- Text Line Skeleton -->
    <div class="h-3.5 bg-ledgerpay-cloud rounded-md animate-pulse {{ $class }}" style="width: {{ $width }};"></div>
@endif
