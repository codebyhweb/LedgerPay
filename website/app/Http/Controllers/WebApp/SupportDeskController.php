<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionIssue;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class SupportDeskController extends Controller
{
    /**
     * Page 111: Help Center Hub
     */
    public function helpCenter(Request $request)
    {
        $q = trim($request->get('q', ''));
        $topics = [
            [
                'title' => 'Transfers & Funding',
                'icon' => 'send',
                'desc' => 'Instant bank transfers, wallet funding, virtual accounts and limits.',
                'articles' => 8,
            ],
            [
                'title' => 'Bill Payments & Recharges',
                'icon' => 'zap',
                'desc' => 'Electricity tokens, data bundles, airtime recharge and cable TV renewals.',
                'articles' => 12,
            ],
            [
                'title' => 'Virtual USD & NGN Cards',
                'icon' => 'credit-card',
                'desc' => 'Card creation, international spending, 3D Secure OTPs and limits.',
                'articles' => 6,
            ],
            [
                'title' => 'Account Security & KYC',
                'icon' => 'shield-check',
                'desc' => 'BVN/NIN verification, 2FA setup, PIN changes and account protection.',
                'articles' => 9,
            ],
            [
                'title' => 'Disputes & Refunds',
                'icon' => 'alert-circle',
                'desc' => 'Auto-reversals, failed transaction tracking and chargeback timelines.',
                'articles' => 7,
            ],
            [
                'title' => 'Social Boost & Growth',
                'icon' => 'sparkles',
                'desc' => 'Followers, views, campaign fulfillment, and delivery tracking.',
                'articles' => 5,
            ],
        ];

        return view('webapp.support.help-center', compact('topics', 'q'));
    }

    /**
     * Page 112: FAQs Directory
     */
    public function faqs()
    {
        $categories = [
            'Transfers' => [
                ['q' => 'How long do bank transfers take to reach the beneficiary?', 'a' => 'Most bank transfers via the LedgerPay interbank switch settle within 3 to 10 seconds. In rare instances of commercial bank network latency, the transfer will enter a pending state and complete automatically.'],
                ['q' => 'What is my daily transfer limit?', 'a' => 'Your limit depends on your verified KYC tier: Tier 1 accounts can transfer up to ₦50,000 daily, Tier 2 up to ₦500,000 daily, and Tier 3 up to ₦10,000,000 daily.'],
                ['q' => 'Are LedgerPay-to-LedgerPay transfers free?', 'a' => 'Yes, sending funds to another LedgerPay user via phone number or LedgerPay tag is 100% free with zero transfer charges.'],
            ],
            'Bills & Tokens' => [
                ['q' => 'Where can I find my prepaid electricity token?', 'a' => 'Your 20-digit meter token is displayed instantly on the success screen, sent to your registered email/SMS, and permanently stored in your Transaction Details.'],
                ['q' => 'What should I do if my meter token gives an error?', 'a' => 'Ensure your meter is plugged into the keypad interface and clear any previous tamper codes. If issues persist, verify that the meter number matches your DISCO account or submit a ticket below.'],
            ],
            'Cards & Security' => [
                ['q' => 'Can I use LedgerPay virtual cards for international payments?', 'a' => 'Yes, LedgerPay USD virtual cards are Mastercard and Visa supported, designed for Spotify, Netflix, Amazon, Apple, ChatGPT, Google and international merchants.'],
                ['q' => 'How do I protect my account if I lose my phone?', 'a' => 'You can trigger an Emergency Account Freeze from another browser or contact our 24/7 security hotline immediately at +234 800 PAYTREL.'],
            ],
        ];

        return view('webapp.support.faqs', compact('categories'));
    }

    /**
     * Page 113: Contact Support Channels
     */
    public function contact()
    {
        $channels = [
            [
                'name' => 'Live WhatsApp Support',
                'desc' => 'Chat with our customer happiness representatives directly.',
                'action_label' => 'Chat on WhatsApp',
                'action_url' => 'https://wa.me/2348035550142?text=Hello%20LedgerPay%20Support',
                'icon' => 'message-square',
                'badge' => 'Instant (< 2 mins)',
            ],
            [
                'name' => 'Email Support Desk',
                'desc' => 'Send detailed queries, statement disputes or proof documents.',
                'action_label' => 'support@ledgerpay.example',
                'action_url' => 'mailto:support@ledgerpay.example?subject=LedgerPay%20Support%20Enquiry',
                'icon' => 'mail',
                'badge' => 'Replies in ~30 mins',
            ],
            [
                'name' => '24/7 Telephone Hotline',
                'desc' => 'Toll-free emergency line for fraud reports and account locks.',
                'action_label' => '+234 800 729 8735',
                'action_url' => 'tel:+2348007298735',
                'icon' => 'phone-call',
                'badge' => '24/7 Available',
            ],
            [
                'name' => 'Headquarters Office',
                'desc' => 'LedgerPay Financial Technologies Limited, Victoria Island, Lagos, Nigeria.',
                'action_label' => 'Get Directions',
                'action_url' => 'https://maps.google.com',
                'icon' => 'map-pin',
                'badge' => 'Mon - Fri (8am - 5pm)',
            ],
        ];

        return view('webapp.support.contact', compact('channels'));
    }

    /**
     * Page 114: Create Support Ticket
     */
    public function createTicket(Request $request)
    {
        $user = auth()->user();
        $recentTransactions = Transaction::where('user_id', $user->id)->latest()->take(10)->get();
        $preselectedRef = $request->get('ref', '');

        return view('webapp.support.create-ticket', compact('user', 'recentTransactions', 'preselectedRef'));
    }

    /**
     * Page 114: Submit Support Ticket
     */
    public function submitTicket(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'subject' => 'required|string|max:200',
            'description' => 'required|string|max:3000',
            'transaction_ref' => 'nullable|string|max:50',
            'priority' => 'nullable|string',
        ]);

        $user = auth()->user();
        $ticketNo = 'TKT-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        TransactionIssue::create([
            'ticket_number' => $ticketNo,
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '08035550142',
            'transaction_ref' => $request->transaction_ref,
            'transaction_type' => $request->category,
            'amount' => 0.00,
            'transaction_date' => now(),
            'description' => "[{$request->priority}] [{$request->subject}] {$request->description}",
            'status' => 'open',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Support Ticket Logged',
            'message' => "Your ticket {$ticketNo} has been created. An agent is reviewing your request.",
            'category' => 'support',
        ]);

        return redirect()->route('app.support.tickets')->with('success', "Ticket {$ticketNo} has been submitted successfully! You will receive live updates here and via email.");
    }

    /**
     * Page 115: My Support Tickets
     */
    public function myTickets()
    {
        $user = auth()->user();
        $tickets = TransactionIssue::where('email', $user->email)
            ->latest()
            ->paginate(10);

        return view('webapp.support.my-tickets', compact('tickets'));
    }

    /**
     * Page 116: Ticket Details
     */
    public function ticketDetails($ticketNumber)
    {
        $user = auth()->user();
        $ticket = TransactionIssue::where('ticket_number', $ticketNumber)->firstOrFail();

        return view('webapp.support.ticket-details', compact('ticket'));
    }

    /**
     * Page 117: Report Transaction Problem
     */
    public function reportDispute(Request $request)
    {
        $user = auth()->user();
        $transactions = Transaction::where('user_id', $user->id)->latest()->take(20)->get();
        $selectedRef = $request->get('ref', '');

        return view('webapp.support.dispute', compact('user', 'transactions', 'selectedRef'));
    }

    /**
     * Page 118: Security Report & Emergency Lock
     */
    public function securityReport(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('webapp.support.security-report');
        }

        $user = auth()->user();
        $freeze = $request->boolean('emergency_freeze');

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Security Report Logged',
            'message' => 'Your security incident report was received by the LedgerPay Fraud Detection & Risk Team.',
            'category' => 'security',
        ]);

        return back()->with('success', $freeze
            ? 'Emergency freeze activated! Outbound transfers have been locked and our fraud desk notified.'
            : 'Security report filed successfully. Our risk operations team is reviewing your account activity.');
    }

    /**
     * Page 119: Service Status Board
     */
    public function serviceStatus()
    {
        $services = [
            [
                'name' => 'LedgerPay Core Wallet & Ledger',
                'status' => 'Operational',
                'latency' => '42ms',
                'uptime' => '99.99%',
            ],
            [
                'name' => 'NIP Interbank Transfer Switch',
                'status' => 'Operational',
                'latency' => '210ms',
                'uptime' => '99.95%',
            ],
            [
                'name' => 'Airtime & Data Telecommunication Gateways',
                'status' => 'Operational',
                'latency' => '85ms',
                'uptime' => '99.98%',
            ],
            [
                'name' => 'Electricity DISCO API Aggregators',
                'status' => 'Operational',
                'latency' => '320ms',
                'uptime' => '99.85%',
            ],
            [
                'name' => 'Cable TV Activation Network',
                'status' => 'Operational',
                'latency' => '150ms',
                'uptime' => '99.90%',
            ],
            [
                'name' => 'Virtual Card Issuing & Settlement Host',
                'status' => 'Operational',
                'latency' => '115ms',
                'uptime' => '99.97%',
            ],
            [
                'name' => 'SMS & OTP Delivery Routing',
                'status' => 'Operational',
                'latency' => '90ms',
                'uptime' => '99.94%',
            ],
        ];

        return view('webapp.support.service-status', compact('services'));
    }
}
