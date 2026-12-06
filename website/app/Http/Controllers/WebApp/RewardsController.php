<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class RewardsController extends Controller
{
    /**
     * Page 92: Rewards Dashboard
     */
    public function dashboard()
    {
        $user = auth()->user();
        $code = 'PTR-' . strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $user->first_name ?: 'USER'), 0, 4)) . $user->id;
        $referralLink = url("/join/{$code}");

        $totalEarned = 8500.00;
        $cashbackBalance = 1250.00;
        $totalInvited = 4;
        $pendingInvited = 1;

        $activeOffers = $this->getActiveOffersList();
        $recentRewards = $this->getRewardsLedger();

        return view('webapp.rewards.dashboard', compact(
            'code',
            'referralLink',
            'totalEarned',
            'cashbackBalance',
            'totalInvited',
            'pendingInvited',
            'activeOffers',
            'recentRewards'
        ));
    }

    /**
     * Page 93: Referral Programme
     */
    public function referral()
    {
        $user = auth()->user();
        $code = 'PTR-' . strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $user->first_name ?: 'USER'), 0, 4)) . $user->id;
        $referralLink = url("/join/{$code}");

        return view('webapp.rewards.referral', compact('code', 'referralLink'));
    }

    /**
     * Page 94: Referral History
     */
    public function referrals()
    {
        $referrals = [
            [
                'name' => 'Chinedu Nwosu',
                'phone' => '0803 ••• 1928',
                'joined_at' => '12 Nov 2026',
                'status' => 'Rewarded',
                'bonus' => '₦2,000.00',
                'funded' => '₦15,000.00',
            ],
            [
                'name' => 'Tunde Bakare',
                'phone' => '0802 ••• 4410',
                'joined_at' => '05 Nov 2026',
                'status' => 'Rewarded',
                'bonus' => '₦2,000.00',
                'funded' => '₦8,000.00',
            ],
            [
                'name' => 'Ngozi Adebayo',
                'phone' => '0810 ••• 7721',
                'joined_at' => '28 Oct 2026',
                'status' => 'Rewarded',
                'bonus' => '₦2,500.00',
                'funded' => '₦25,000.00',
            ],
            [
                'name' => 'Funke Akindelu',
                'phone' => '0901 ••• 3312',
                'joined_at' => '14 Oct 2026',
                'status' => 'Rewarded',
                'bonus' => '₦2,000.00',
                'funded' => '₦5,000.00',
            ],
            [
                'name' => 'Emeka Okafor',
                'phone' => '0812 ••• 9901',
                'joined_at' => 'Just now',
                'status' => 'Pending funding',
                'bonus' => 'Pending ₦2,000.00',
                'funded' => '₦0.00',
            ],
        ];

        return view('webapp.rewards.referrals', compact('referrals'));
    }

    /**
     * Page 95: Promo Codes & Redemption
     */
    public function promoCodes()
    {
        $promos = [
            [
                'code' => 'PAYTREL500',
                'bonus' => '₦500 Wallet Credit',
                'desc' => 'Valid on your first electricity bill payment over ₦3,000.',
                'expires' => '31 Dec 2026',
                'status' => 'Active',
            ],
            [
                'code' => 'AIRTIME10',
                'bonus' => '10% Cashback',
                'desc' => 'Instant cashback on any MTN, Airtel, Glo or 9mobile recharge above ₦2,000.',
                'expires' => '30 Nov 2026',
                'status' => 'Active',
            ],
            [
                'code' => 'BOOST20',
                'bonus' => '20% Discount',
                'desc' => 'Applied on all TikTok, Instagram and YouTube social boost campaigns.',
                'expires' => '15 Dec 2026',
                'status' => 'Active',
            ],
            [
                'code' => 'WELCOME1000',
                'bonus' => '₦1,000 Welcome Bonus',
                'desc' => 'Credited upon completing Tier 2 KYC verification.',
                'expires' => 'Permanent',
                'status' => 'Active',
            ],
        ];

        return view('webapp.rewards.promo', compact('promos'));
    }

    /**
     * Process Promo Code Redemption
     */
    public function redeemPromo(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $code = strtoupper(trim($request->code));
        $user = auth()->user();

        $validCodes = [
            'PAYTREL500' => 500.00,
            'AIRTIME10' => 250.00,
            'BOOST20' => 400.00,
            'WELCOME1000' => 1000.00,
            'WELCOME' => 500.00,
        ];

        if (!array_key_exists($code, $validCodes)) {
            return back()->with('error', "Promo code '{$code}' is invalid or expired.");
        }

        $bonus = $validCodes[$code];
        $user->increment('wallet_balance', $bonus);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Promo Bonus Credited!',
            'message' => "Congratulations! ₦" . number_format($bonus, 2) . " has been credited to your wallet via code {$code}.",
            'category' => 'rewards',
        ]);

        return back()->with('success', "Promo code {$code} applied! ₦" . number_format($bonus, 2) . " has been added to your wallet balance.");
    }

    /**
     * Page 96: Offers
     */
    public function offers()
    {
        $offers = $this->getActiveOffersList();
        return view('webapp.rewards.offers', compact('offers'));
    }

    /**
     * Page 97: Rewards History
     */
    public function history()
    {
        $ledger = $this->getRewardsLedger();
        return view('webapp.rewards.history', compact('ledger'));
    }

    private function getActiveOffersList(): array
    {
        return [
            [
                'title' => '₦500 Power Relief',
                'tag' => 'Electricity',
                'benefit' => '₦500 Off',
                'desc' => 'Enjoy ₦500 discount on your Ikeja, Eko, Abuja or Ibadan DISCO meter token.',
                'cta' => 'Pay bill now',
                'route' => 'app.services.electricity',
            ],
            [
                'title' => '10% Airtime Cashback',
                'tag' => 'Telecoms',
                'benefit' => '10% Back',
                'desc' => 'Recharge any line with ₦2,000 or more and get instant 10% cash return.',
                'cta' => 'Recharge airtime',
                'route' => 'app.services.airtime',
            ],
            [
                'title' => 'Zero-Fee Virtual Card',
                'tag' => 'Cards',
                'benefit' => 'Free Issuance',
                'desc' => 'Create your first NGN virtual card with zero issuance charge today.',
                'cta' => 'Get virtual card',
                'route' => 'app.cards.dashboard',
            ],
            [
                'title' => 'Social Growth Boost 20%',
                'tag' => 'Social Boost',
                'benefit' => '20% Extra',
                'desc' => 'Receive 20% bonus followers and engagements on every campaign order.',
                'cta' => 'Explore boost',
                'route' => 'app.social.dashboard',
            ],
        ];
    }

    private function getRewardsLedger(): array
    {
        return [
            [
                'title' => 'Referral Bonus · Chinedu Nwosu',
                'type' => 'Referral',
                'amount' => '+₦2,000.00',
                'date' => '12 Nov 2026, 14:20',
                'status' => 'Credited',
                'ref' => 'REW-REF-9921',
            ],
            [
                'title' => 'Electricity Bill Cashback',
                'type' => 'Cashback',
                'amount' => '+₦500.00',
                'date' => '09 Nov 2026, 18:45',
                'status' => 'Credited',
                'ref' => 'REW-CB-8812',
            ],
            [
                'title' => 'Referral Bonus · Tunde Bakare',
                'type' => 'Referral',
                'amount' => '+₦2,000.00',
                'date' => '05 Nov 2026, 09:15',
                'status' => 'Credited',
                'ref' => 'REW-REF-7741',
            ],
            [
                'title' => 'Promo Code · WELCOME',
                'type' => 'Promo Code',
                'amount' => '+₦500.00',
                'date' => '01 Nov 2026, 11:00',
                'status' => 'Credited',
                'ref' => 'REW-PRM-1029',
            ],
            [
                'title' => 'Referral Bonus · Ngozi Adebayo',
                'type' => 'Referral',
                'amount' => '+₦2,500.00',
                'date' => '28 Oct 2026, 16:30',
                'status' => 'Credited',
                'ref' => 'REW-REF-6623',
            ],
            [
                'title' => 'Airtime Purchase Cashback',
                'type' => 'Cashback',
                'amount' => '+₦200.00',
                'date' => '20 Oct 2026, 12:10',
                'status' => 'Credited',
                'ref' => 'REW-CB-5519',
            ],
        ];
    }
}
