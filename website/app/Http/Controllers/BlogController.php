<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    private array $articles = [
        'introducing-ledgerpay-everyday-money-calm' => [
            'slug' => 'introducing-ledgerpay-everyday-money-calm',
            'title' => 'Introducing LedgerPay: Everyday Money, Made Calm and Transparent',
            'category' => 'Product Updates',
            'published_at' => 'November 15, 2026',
            'read_time' => '4 min read',
            'excerpt' => 'Why we built LedgerPay from the ground up to solve transaction anxiety, delayed alerts, and opaque banking fees for everyday Nigerians.',
            'content' => 'Financial apps shouldn’t stress you out. For millions of Nigerians, checking account balances, waiting for delayed transfer alerts, or dealing with failed electricity recharges causes daily friction. At LedgerPay, we believe money management should feel calm, clear, and completely under your control. We designed LedgerPay around three simple tenets: Pay it, Plan it, and Keep it.',
        ],
        'how-ledgerpay-protects-your-finances' => [
            'slug' => 'how-ledgerpay-protects-your-finances',
            'title' => 'Under the Hood: How LedgerPay Protects Your Account and Data',
            'category' => 'Security',
            'published_at' => 'November 10, 2026',
            'read_time' => '5 min read',
            'excerpt' => 'A transparent overview of our security architecture, data encryption standards, biometric locks, and dispute settlement pipelines.',
            'content' => 'Security in financial technology is not a marketing checkbox—it is the baseline of our relationship with you. LedgerPay employs AES-256 military-grade encryption, strict session token validation, and multi-factor biometric authorization. Every NIP transfer produces cryptographic reference receipts that make dispute resolution instant and auditable.',
        ],
        'navigating-nip-bank-transfers-nigeria' => [
            'slug' => 'navigating-nip-bank-transfers-nigeria',
            'title' => 'Understanding Bank Transfer Settlements and Delayed Reversals in Nigeria',
            'category' => 'Financial Literacy',
            'published_at' => 'November 04, 2026',
            'read_time' => '6 min read',
            'excerpt' => 'What actually happens between Nigerian banks during an instant transfer, and how LedgerPay automates status tracking to protect your money.',
            'content' => 'When you press send on a transfer, the transaction traverses the switch, recipient bank switch, and core banking system. Learn how LedgerPay provides real-time transaction query endpoints so you never have to wonder whether your recipient received their payment.',
        ],
    ];

    public function index(): View
    {
        return view('pages.blog.index', ['articles' => $this->articles]);
    }

    public function show(string $slug): View
    {
        if (!isset($this->articles[$slug])) {
            abort(404);
        }

        return view('pages.blog.show', ['article' => $this->articles[$slug]]);
    }
}
