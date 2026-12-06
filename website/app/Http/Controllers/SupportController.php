<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\TransactionIssue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SupportController extends Controller
{
    public function help(): View
    {
        return view('pages.help');
    }

    public function faqs(): View
    {
        return view('pages.faqs');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Thank you! Your message has been received. Our support team will reply within 24 hours.');
    }

    public function reportIssue(): View
    {
        return view('pages.report-issue');
    }

    public function submitIssue(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:20',
            'transaction_ref' => 'required|string|max:50',
            'transaction_type' => 'required|string',
            'amount' => 'nullable|numeric|min:0',
            'transaction_date' => 'nullable|date',
            'description' => 'required|string|max:3000',
        ]);

        $ticketNumber = 'PT-ISSUE-' . strtoupper(Str::random(6)) . '-' . rand(100, 999);
        $validated['ticket_number'] = $ticketNumber;

        TransactionIssue::create($validated);

        return back()->with('ticket_success', [
            'ticket' => $ticketNumber,
            'message' => 'Your complaint has been registered. Our dispute settlement desk is investigating with NIP/network partners.',
        ]);
    }
}
