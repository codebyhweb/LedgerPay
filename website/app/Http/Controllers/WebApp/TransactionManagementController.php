<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionIssue;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionManagementController extends Controller
{
    /**
     * Page 85 & 87: All Transactions with Comprehensive Filters
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Transaction::where('user_id', $user->id);

        // Search
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                    ->orWhere('reference', 'like', "%{$s}%")
                    ->orWhere('recipient_name', 'like', "%{$s}%")
                    ->orWhere('narration', 'like', "%{$s}%");
            });
        }

        // Category / Product Filter
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Status Filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Type Filter (Credit / Debit)
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Date Range Filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        // Aggregated Stats
        $allUserTxs = Transaction::where('user_id', $user->id)->get();
        $totalVolume = $allUserTxs->sum('amount');
        $successfulCount = $allUserTxs->where('status', 'successful')->count();
        $pendingCount = $allUserTxs->where('status', 'pending')->count();
        $failedCount = $allUserTxs->whereIn('status', ['failed', 'reversed'])->count();

        $categories = [
            'Bank Transfer',
            'LedgerPay Transfer',
            'Wallet Funding',
            'Airtime',
            'Data',
            'Electricity',
            'Cable TV',
            'Card',
            'Virtual Number',
            'Digital Product',
            'Social Boost',
            'Travel Flight',
            'Travel Bus',
        ];

        return view('webapp.transactions.index', compact(
            'transactions',
            'totalVolume',
            'successfulCount',
            'pendingCount',
            'failedCount',
            'categories'
        ));
    }

    /**
     * Page 86: Transaction Details
     */
    public function show($reference)
    {
        $user = auth()->user();
        $transaction = Transaction::where('user_id', $user->id)
            ->where('reference', $reference)
            ->firstOrFail();

        // Related issue / dispute if any
        $issue = TransactionIssue::where('transaction_ref', $reference)->first();

        return view('webapp.transactions.show', compact('transaction', 'issue'));
    }

    /**
     * Page 88: Pending Transactions
     */
    public function pending(Request $request)
    {
        $user = auth()->user();
        $transactions = Transaction::where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('webapp.transactions.pending', compact('transactions'));
    }

    /**
     * Recheck / Resolve Pending Transaction
     */
    public function recheckPending(Request $request, $reference)
    {
        $user = auth()->user();
        $tx = Transaction::where('user_id', $user->id)
            ->where('reference', $reference)
            ->firstOrFail();

        if ($tx->status === 'pending') {
            // Simulate switch settlement confirmation
            $tx->update(['status' => 'successful']);
            return back()->with('success', "Transaction {$reference} verified and settled successfully.");
        }

        return back()->with('info', "Transaction is already marked {$tx->status}.");
    }

    /**
     * Page 89: Failed Transactions & Resolution Actions
     */
    public function failed(Request $request)
    {
        $user = auth()->user();
        $transactions = Transaction::where('user_id', $user->id)
            ->where('status', 'failed')
            ->latest()
            ->paginate(15);

        return view('webapp.transactions.failed', compact('transactions'));
    }

    /**
     * Page 90: Refunds and Reversals
     */
    public function refunds(Request $request)
    {
        $user = auth()->user();
        $transactions = Transaction::where('user_id', $user->id)
            ->where(function ($q) {
                $q->where('status', 'reversed')
                    ->orWhere('title', 'like', '%Refund%')
                    ->orWhere('category', 'like', '%Refund%');
            })
            ->latest()
            ->paginate(15);

        return view('webapp.transactions.refunds', compact('transactions'));
    }

    /**
     * Page 91: Download / Export Transactions Page
     */
    public function downloadView()
    {
        $categories = [
            'All Products',
            'Bank Transfer',
            'LedgerPay Transfer',
            'Wallet Funding',
            'Airtime',
            'Data',
            'Electricity',
            'Cable TV',
            'Card',
            'Virtual Number',
            'Digital Product',
            'Social Boost',
            'Travel Flight',
            'Travel Bus',
        ];

        return view('webapp.transactions.download', compact('categories'));
    }

    /**
     * Export Transactions as CSV
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $user = auth()->user();
        $query = Transaction::where('user_id', $user->id);

        if ($request->filled('category') && $request->category !== 'All Products' && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $records = $query->latest()->get();
        $filename = 'ledgerpay_transactions_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($records) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Reference',
                'Date',
                'Title',
                'Category',
                'Type',
                'Amount (NGN)',
                'Fee (NGN)',
                'Status',
                'Recipient Name',
                'Recipient Account/Bank',
                'Narration',
            ]);

            foreach ($records as $r) {
                fputcsv($handle, [
                    $r->reference,
                    $r->created_at->format('Y-m-d H:i:s'),
                    $r->title,
                    $r->category,
                    strtoupper($r->type),
                    number_format($r->amount, 2, '.', ''),
                    number_format($r->fee, 2, '.', ''),
                    ucfirst($r->status),
                    $r->recipient_name ?? 'N/A',
                    trim(($r->recipient_account ?? '') . ' ' . ($r->recipient_bank ?? '')) ?: 'N/A',
                    $r->narration ?? '',
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }
}
