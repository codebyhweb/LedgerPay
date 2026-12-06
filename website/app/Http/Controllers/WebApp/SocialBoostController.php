<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\SocialBoostOrder;
use App\Models\Transaction;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SocialBoostController extends Controller
{
    protected array $platforms = [
        'Instagram' => [
            'name' => 'Instagram',
            'slug' => 'instagram',
            'icon' => 'instagram',
            'color' => '#E1306C',
            'tagline' => 'Creator discovery & content reach',
            'services' => [
                'profile_discovery' => ['name' => 'Profile Discovery & Followers', 'rate_per_1000' => 4500.00, 'min' => 100, 'max' => 50000, 'speed' => '500-2,000 / day', 'safe' => true],
                'post_likes' => ['name' => 'Post Impressions & Real Likes', 'rate_per_1000' => 1800.00, 'min' => 100, 'max' => 100000, 'speed' => 'Instant to 2 hrs', 'safe' => true],
                'reels_views' => ['name' => 'Reels Video Distribution & Views', 'rate_per_1000' => 950.00, 'min' => 500, 'max' => 500000, 'speed' => 'High retention organic feed', 'safe' => true],
                'story_shares' => ['name' => 'Organic Shares & Saves', 'rate_per_1000' => 2200.00, 'min' => 100, 'max' => 25000, 'speed' => 'Safe algorithmic boost', 'safe' => true],
            ],
        ],
        'TikTok' => [
            'name' => 'TikTok',
            'slug' => 'tiktok',
            'icon' => 'music',
            'color' => '#000000',
            'tagline' => 'FYP distribution & creator traction',
            'services' => [
                'video_views' => ['name' => 'FYP Algorithm Video Views', 'rate_per_1000' => 750.00, 'min' => 1000, 'max' => 1000000, 'speed' => 'Instant viral pacing', 'safe' => true],
                'followers' => ['name' => 'Account Growth & Fans', 'rate_per_1000' => 5200.00, 'min' => 100, 'max' => 50000, 'speed' => '1,000 / day organic spread', 'safe' => true],
                'likes' => ['name' => 'Authentic Post Engagement Likes', 'rate_per_1000' => 1600.00, 'min' => 100, 'max' => 50000, 'speed' => 'Safe drip feed', 'safe' => true],
                'shares' => ['name' => 'Reposts & Video Shares', 'rate_per_1000' => 2100.00, 'min' => 100, 'max' => 30000, 'speed' => 'Algorithmic trigger', 'safe' => true],
            ],
        ],
        'YouTube' => [
            'name' => 'YouTube',
            'slug' => 'youtube',
            'icon' => 'youtube',
            'color' => '#FF0000',
            'tagline' => 'High retention views & subscribers',
            'services' => [
                'channel_subs' => ['name' => 'Verified Channel Subscribers', 'rate_per_1000' => 8900.00, 'min' => 50, 'max' => 10000, 'speed' => 'Natural slow pace (Monetization safe)', 'safe' => true],
                'video_views' => ['name' => 'High Watch-Time Video Views', 'rate_per_1000' => 2800.00, 'min' => 500, 'max' => 250000, 'speed' => 'Suggested videos discovery', 'safe' => true],
                'shorts_views' => ['name' => 'YouTube Shorts Discovery', 'rate_per_1000' => 1200.00, 'min' => 1000, 'max' => 500000, 'speed' => 'Instant Shorts shelf reach', 'safe' => true],
                'likes' => ['name' => 'Video Upvotes & Engagement', 'rate_per_1000' => 2400.00, 'min' => 100, 'max' => 25000, 'speed' => 'Organic spread', 'safe' => true],
            ],
        ],
        'Facebook' => [
            'name' => 'Facebook',
            'slug' => 'facebook',
            'icon' => 'facebook',
            'color' => '#1877F2',
            'tagline' => 'Page authority & community outreach',
            'services' => [
                'page_likes' => ['name' => 'Business Page Likes & Followers', 'rate_per_1000' => 4800.00, 'min' => 100, 'max' => 50000, 'speed' => 'Real profile discovery', 'safe' => true],
                'post_likes' => ['name' => 'Post Reactions (Like, Love, Care)', 'rate_per_1000' => 1500.00, 'min' => 100, 'max' => 25000, 'speed' => '1-3 hours pacing', 'safe' => true],
                'video_views' => ['name' => 'Watch & Reel Views', 'rate_per_1000' => 1100.00, 'min' => 500, 'max' => 200000, 'speed' => 'High retention', 'safe' => true],
            ],
        ],
        'X' => [
            'name' => 'X (formerly Twitter)',
            'slug' => 'x',
            'icon' => 'twitter',
            'color' => '#0F1419',
            'tagline' => 'Trend awareness, retweets & followers',
            'services' => [
                'followers' => ['name' => 'Profile Growth & Followers', 'rate_per_1000' => 6200.00, 'min' => 100, 'max' => 25000, 'speed' => 'Compliance-safe rate', 'safe' => true],
                'reposts' => ['name' => 'Reposts (Retweets) & Quotes', 'rate_per_1000' => 2600.00, 'min' => 50, 'max' => 15000, 'speed' => 'Amplified reach', 'safe' => true],
                'likes' => ['name' => 'Post Likes & Bookmarks', 'rate_per_1000' => 1900.00, 'min' => 50, 'max' => 30000, 'speed' => 'Safe gradual pacing', 'safe' => true],
            ],
        ],
        'Spotify' => [
            'name' => 'Spotify',
            'slug' => 'spotify',
            'icon' => 'music',
            'color' => '#1DB954',
            'tagline' => 'Artist streams, playlist saves & listeners',
            'services' => [
                'track_plays' => ['name' => 'Algorithmic Track Streams (Royalty Eligible)', 'rate_per_1000' => 3400.00, 'min' => 1000, 'max' => 100000, 'speed' => 'Editorial playlist seeding', 'safe' => true],
                'artist_followers' => ['name' => 'Verified Artist Profile Followers', 'rate_per_1000' => 4900.00, 'min' => 100, 'max' => 20000, 'speed' => 'Algorithmic release radar boost', 'safe' => true],
                'playlist_saves' => ['name' => 'Track Saves & Library Adds', 'rate_per_1000' => 2800.00, 'min' => 100, 'max' => 25000, 'speed' => 'Natural organic curator adds', 'safe' => true],
            ],
        ],
    ];

    /**
     * Page 47: Social Boost Dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();

        $activeOrders = SocialBoostOrder::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])
            ->latest()
            ->take(5)
            ->get();

        $completedOrdersCount = SocialBoostOrder::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $totalSpent = SocialBoostOrder::where('user_id', $user->id)
            ->where('status', '!=', 'failed')
            ->sum('amount');

        $recentOrders = SocialBoostOrder::where('user_id', $user->id)
            ->latest()
            ->take(6)
            ->get();

        return view('webapp.social.dashboard', [
            'user' => $user,
            'platforms' => $this->platforms,
            'activeOrders' => $activeOrders,
            'completedOrdersCount' => $completedOrdersCount,
            'totalSpent' => $totalSpent,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * Page 48: Social Platforms
     */
    public function platforms()
    {
        $user = Auth::user();

        return view('webapp.social.platforms', [
            'user' => $user,
            'platforms' => $this->platforms,
        ]);
    }

    /**
     * Page 49: Service Catalogue
     */
    public function catalogue(Request $request)
    {
        $user = Auth::user();
        $selectedPlatform = $request->query('platform', 'Instagram');

        if (!isset($this->platforms[$selectedPlatform])) {
            $selectedPlatform = 'Instagram';
        }

        $platformData = $this->platforms[$selectedPlatform];
        $allServices = [];

        foreach ($this->platforms as $platName => $plat) {
            foreach ($plat['services'] as $svcKey => $svc) {
                $allServices[] = [
                    'platform' => $platName,
                    'platform_slug' => $plat['slug'],
                    'key' => $svcKey,
                    'name' => $svc['name'],
                    'rate' => $svc['rate_per_1000'],
                    'min' => $svc['min'],
                    'max' => $svc['max'],
                    'speed' => $svc['speed'],
                ];
            }
        }

        return view('webapp.social.catalogue', [
            'user' => $user,
            'platforms' => $this->platforms,
            'selectedPlatform' => $selectedPlatform,
            'platformData' => $platformData,
            'allServices' => $allServices,
        ]);
    }

    /**
     * Page 50: Service Details
     */
    public function serviceDetails(Request $request)
    {
        $user = Auth::user();
        $platformKey = $request->query('platform', 'Instagram');
        $serviceKey = $request->query('service', 'profile_discovery');

        if (!isset($this->platforms[$platformKey]) || !isset($this->platforms[$platformKey]['services'][$serviceKey])) {
            return redirect()->route('app.social.catalogue')->with('error', 'Service not found.');
        }

        $platform = $this->platforms[$platformKey];
        $service = $platform['services'][$serviceKey];

        return view('webapp.social.service-details', [
            'user' => $user,
            'platformKey' => $platformKey,
            'platform' => $platform,
            'serviceKey' => $serviceKey,
            'service' => $service,
        ]);
    }

    /**
     * Page 51: Create Boost Order
     */
    public function createOrder(Request $request)
    {
        $user = Auth::user();
        $platformKey = $request->query('platform', 'Instagram');
        $serviceKey = $request->query('service', 'profile_discovery');

        if (!isset($this->platforms[$platformKey])) {
            $platformKey = 'Instagram';
        }
        if (!isset($this->platforms[$platformKey]['services'][$serviceKey])) {
            $serviceKey = array_key_first($this->platforms[$platformKey]['services']);
        }

        $platform = $this->platforms[$platformKey];
        $service = $platform['services'][$serviceKey];

        return view('webapp.social.create-order', [
            'user' => $user,
            'platformKey' => $platformKey,
            'platform' => $platform,
            'serviceKey' => $serviceKey,
            'service' => $service,
            'platforms' => $this->platforms,
        ]);
    }

    /**
     * Page 52: Order Confirmation
     */
    public function orderConfirm(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'platform' => 'required|string',
            'service' => 'required|string',
            'target_url' => 'required|url',
            'quantity' => 'required|integer|min:50',
            'notes' => 'nullable|string|max:500',
        ]);

        $platformKey = $validated['platform'];
        $serviceKey = $validated['service'];

        if (!isset($this->platforms[$platformKey]) || !isset($this->platforms[$platformKey]['services'][$serviceKey])) {
            return back()->with('error', 'Selected service does not exist.');
        }

        $service = $this->platforms[$platformKey]['services'][$serviceKey];
        $ratePer1000 = $service['rate_per_1000'];
        $quantity = (int)$validated['quantity'];
        $amount = round(($quantity / 1000) * $ratePer1000, 2);

        if ($amount < 100.00) {
            $amount = 100.00;
        }

        return view('webapp.social.order-confirm', [
            'user' => $user,
            'platform' => $platformKey,
            'service' => $serviceKey,
            'serviceName' => $service['name'],
            'targetUrl' => $validated['target_url'],
            'quantity' => $quantity,
            'amount' => $amount,
            'speed' => $service['speed'],
            'notes' => $validated['notes'] ?? '',
        ]);
    }

    /**
     * Process Order & Deduct Wallet
     */
    public function processOrder(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'platform' => 'required|string',
            'service' => 'required|string',
            'target_url' => 'required|url',
            'quantity' => 'required|integer|min:50',
            'amount' => 'required|numeric|min:10',
            'notes' => 'nullable|string',
        ]);

        $amount = (float)$validated['amount'];

        if ($user->wallet_balance < $amount) {
            return redirect()->route('app.social.create-order', [
                'platform' => $validated['platform'],
                'service' => $validated['service'],
            ])->with('error', 'Insufficient wallet balance. Please fund your LedgerPay wallet.');
        }

        $orderRef = 'BOOST-' . strtoupper(Str::random(10));

        // Deduct wallet
        $user->wallet_balance -= $amount;
        $user->save();

        $serviceObj = $this->platforms[$validated['platform']]['services'][$validated['service']] ?? null;
        $serviceName = $serviceObj ? $serviceObj['name'] : $validated['service'];

        // Record Boost Order
        $order = SocialBoostOrder::create([
            'user_id' => $user->id,
            'order_ref' => $orderRef,
            'platform' => $validated['platform'],
            'service' => $validated['service'],
            'package_name' => $serviceName,
            'target_url' => $validated['target_url'],
            'quantity' => (int)$validated['quantity'],
            'amount' => $amount,
            'status' => 'processing',
            'progress_pct' => 15,
            'start_count' => rand(120, 850),
            'remains' => (int)$validated['quantity'] - round(((int)$validated['quantity'] * 0.15)),
            'notes' => $validated['notes'] ?? null,
        ]);

        // Record Transaction
        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $orderRef,
            'type' => 'debit',
            'category' => 'Social Boost',
            'title' => 'Social Boost: ' . $validated['platform'] . ' ' . $serviceName,
            'amount' => $amount,
            'fee' => 0.00,
            'total_amount' => $amount,
            'status' => 'successful',
            'channel' => 'Wallet',
            'description' => 'Target: ' . $validated['target_url'] . ' | Qty: ' . number_format($validated['quantity']),
            'completed_at' => now(),
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Social Boost Campaign Launched',
            'message' => 'Your campaign ' . $orderRef . ' for ' . $validated['platform'] . ' is actively propagating through compliant distribution channels.',
            'type' => 'transaction',
            'is_read' => false,
            'action_url' => route('app.social.tracking', ['orderRef' => $orderRef]),
        ]);

        return redirect()->route('app.social.tracking', ['orderRef' => $orderRef])
            ->with('success', 'Order created successfully and scheduled for distribution!');
    }

    /**
     * Page 53: Boost Order Tracking
     */
    public function orderTracking(string $orderRef)
    {
        $user = Auth::user();

        $order = SocialBoostOrder::where('user_id', $user->id)
            ->where('order_ref', $orderRef)
            ->firstOrFail();

        return view('webapp.social.order-tracking', [
            'user' => $user,
            'order' => $order,
        ]);
    }

    /**
     * Page 54: Boost Order History
     */
    public function orderHistory(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status');

        $query = SocialBoostOrder::where('user_id', $user->id)->latest();

        if ($status && in_array($status, ['pending', 'processing', 'completed', 'partial', 'failed'])) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10);

        return view('webapp.social.order-history', [
            'user' => $user,
            'orders' => $orders,
            'selectedStatus' => $status,
        ]);
    }

    /**
     * Page 55: Social Boost Wallet/Balance
     */
    public function socialWallet()
    {
        $user = Auth::user();

        $totalSpent = SocialBoostOrder::where('user_id', $user->id)
            ->where('status', '!=', 'failed')
            ->sum('amount');

        $activeCampaignsCost = SocialBoostOrder::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])
            ->sum('amount');

        $recentOrders = SocialBoostOrder::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('webapp.social.social-wallet', [
            'user' => $user,
            'totalSpent' => $totalSpent,
            'activeCampaignsCost' => $activeCampaignsCost,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * Page 56: Social Boost Support
     */
    public function support(Request $request)
    {
        $user = Auth::user();
        $orderRef = $request->query('order_ref');

        $orders = SocialBoostOrder::where('user_id', $user->id)->latest()->take(20)->get();
        $selectedOrder = null;

        if ($orderRef) {
            $selectedOrder = SocialBoostOrder::where('user_id', $user->id)
                ->where('order_ref', $orderRef)
                ->first();
        }

        return view('webapp.social.support', [
            'user' => $user,
            'orders' => $orders,
            'selectedOrder' => $selectedOrder,
            'orderRef' => $orderRef,
        ]);
    }

    /**
     * Submit Support Ticket
     */
    public function submitSupport(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'order_ref' => 'nullable|string',
            'issue_type' => 'required|string',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Support Ticket Received',
            'message' => 'We received your report regarding ' . ($validated['order_ref'] ?? 'Social Boost') . '. A marketing specialist will respond within 4 hours.',
            'type' => 'security',
            'is_read' => false,
            'action_url' => route('app.social.support'),
        ]);

        return redirect()->route('app.social.support')->with('success', 'Support request submitted successfully. Our operations desk is reviewing your ticket.');
    }
}
