@extends('layouts.webapp')

@section('title', 'Product Order History — LedgerPay')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-ledgerpay-steel uppercase tracking-wider mb-1">
                <a href="{{ route('app.products.explore') }}" class="hover:text-ledgerpay-navy">Products Hub</a>
                <span>/</span>
                <span class="text-ledgerpay-evergreen">Order History</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Product Orders
            </h1>
            <p class="text-xs text-ledgerpay-steel mt-0.5">
                Audit history of all exam PINs, software gift cards, lifestyle passes and digital vouchers.
            </p>
        </div>

        <a href="{{ route('app.products.explore') }}" class="px-4 py-2.5 rounded-full bg-ledgerpay-navy text-white font-bold text-xs hover:bg-ledgerpay-navy700 transition flex items-center gap-1.5 shadow-sm">
            <i data-lucide="plus-circle" class="w-4 h-4 text-ledgerpay-mint"></i>
            <span>Browse Products</span>
        </a>
    </div>

    <!-- Orders Table -->
    <div class="p-6 rounded-3xl bg-white border border-ledgerpay-fog shadow-sm space-y-4">
        @if($orders->isEmpty())
            <div class="py-12 text-center space-y-2">
                <i data-lucide="receipt" class="w-10 h-10 text-ledgerpay-steel/40 mx-auto"></i>
                <h3 class="font-bold text-sm text-ledgerpay-navy font-sora">No Product Orders Found</h3>
                <p class="text-xs text-ledgerpay-steel">Your purchased e-PINs, gift vouchers, and codes will appear here.</p>
                <a href="{{ route('app.products.explore') }}" class="inline-block px-5 py-2 rounded-xl bg-ledgerpay-navy text-white text-xs font-bold">
                    Explore Catalogue
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-ledgerpay-fog text-ledgerpay-steel uppercase text-[10px] font-bold">
                            <th class="pb-3">Order Ref & Date</th>
                            <th class="pb-3">Product</th>
                            <th class="pb-3">Category</th>
                            <th class="pb-3">Quantity</th>
                            <th class="pb-3 text-right">Amount</th>
                            <th class="pb-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ledgerpay-fog/60">
                        @foreach($orders as $ord)
                            <tr class="hover:bg-ledgerpay-mist/40 transition">
                                <td class="py-3.5">
                                    <span class="font-bold text-ledgerpay-navy block">{{ $ord->created_at->format('M d, Y') }}</span>
                                    <span class="text-[10px] font-mono text-ledgerpay-steel">{{ $ord->order_ref }}</span>
                                </td>
                                <td class="py-3.5">
                                    <span class="font-bold text-ledgerpay-navy block font-sora">{{ $ord->product_title }}</span>
                                    <span class="text-[10px] text-ledgerpay-steel">₦{{ number_format($ord->denomination) }} each</span>
                                </td>
                                <td class="py-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-ledgerpay-mist text-ledgerpay-steel">
                                        {{ ucfirst($ord->category) }}
                                    </span>
                                </td>
                                <td class="py-3.5 font-bold text-ledgerpay-navy">
                                    {{ $ord->quantity }}
                                </td>
                                <td class="py-3.5 text-right font-mono font-bold text-ledgerpay-navy text-sm">
                                    ₦{{ number_format($ord->total_amount, 2) }}
                                </td>
                                <td class="py-3.5 text-right">
                                    <a href="{{ route('app.products.receipt', $ord->order_ref) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-ledgerpay-navy text-white text-[11px] font-bold hover:bg-ledgerpay-navy700 transition">
                                        <i data-lucide="eye" class="w-3.5 h-3.5 text-ledgerpay-mint"></i>
                                        <span>View Voucher</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-ledgerpay-fog">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
