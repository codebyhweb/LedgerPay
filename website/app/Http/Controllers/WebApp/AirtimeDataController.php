<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\SavedPhone;
use App\Models\Transaction;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AirtimeDataController extends Controller
{
    protected array $networks = ['MTN', 'Airtel', 'Glo', '9mobile'];

    protected array $dataPlans = [
        'MTN' => [
            ['id' => 'mtn-1', 'name' => '1GB Daily', 'data' => '1 GB', 'validity' => '1 Day', 'price' => 350.00],
            ['id' => 'mtn-2', 'name' => '2.5GB 2-Day', 'data' => '2.5 GB', 'validity' => '2 Days', 'price' => 600.00],
            ['id' => 'mtn-3', 'name' => '6GB Weekly', 'data' => '6 GB', 'validity' => '7 Days', 'price' => 1500.00],
            ['id' => 'mtn-4', 'name' => '10GB Monthly (Best Value)', 'data' => '10 GB', 'validity' => '30 Days', 'price' => 3500.00],
            ['id' => 'mtn-5', 'name' => '20GB Monthly', 'data' => '20 GB', 'validity' => '30 Days', 'price' => 6000.00],
            ['id' => 'mtn-6', 'name' => '40GB Monthly Power Plan', 'data' => '40 GB', 'validity' => '30 Days', 'price' => 11000.00],
        ],
        'Airtel' => [
            ['id' => 'airtel-1', 'name' => '1.5GB Daily', 'data' => '1.5 GB', 'validity' => '1 Day', 'price' => 500.00],
            ['id' => 'airtel-2', 'name' => '5GB Weekly', 'data' => '5 GB', 'validity' => '7 Days', 'price' => 1500.00],
            ['id' => 'airtel-3', 'name' => '10GB Monthly', 'data' => '10 GB', 'validity' => '30 Days', 'price' => 3500.00],
            ['id' => 'airtel-4', 'name' => '25GB Monthly', 'data' => '25 GB', 'validity' => '30 Days', 'price' => 7500.00],
        ],
        'Glo' => [
            ['id' => 'glo-1', 'name' => '2GB Special', 'data' => '2 GB', 'validity' => '2 Days', 'price' => 500.00],
            ['id' => 'glo-2', 'name' => '7GB Weekly', 'data' => '7 GB', 'validity' => '7 Days', 'price' => 1500.00],
            ['id' => 'glo-3', 'name' => '12.5GB Monthly', 'data' => '12.5 GB', 'validity' => '30 Days', 'price' => 3500.00],
        ],
        '9mobile' => [
            ['id' => '9mob-1', 'name' => '1GB Daily', 'data' => '1 GB', 'validity' => '1 Day', 'price' => 400.00],
            ['id' => '9mob-2', 'name' => '7GB Weekly', 'data' => '7 GB', 'validity' => '7 Days', 'price' => 1500.00],
            ['id' => '9mob-3', 'name' => '11GB Monthly', 'data' => '11 GB', 'validity' => '30 Days', 'price' => 3500.00],
        ],
    ];

    /**
     * Page 30: Airtime Dashboard
     */
    public function airtimeDashboard()
    {
        $user = Auth::user();
        $savedPhones = SavedPhone::where('user_id', $user->id)->take(6)->get();

        $recentAirtime = Transaction::where('user_id', $user->id)
            ->where('category', 'Airtime & Data')
            ->where('title', 'like', '%Airtime%')
            ->latest()
            ->take(5)
            ->get();

        return view('webapp.services.airtime-dashboard', [
            'user' => $user,
            'networks' => $this->networks,
            'savedPhones' => $savedPhones,
            'recentAirtime' => $recentAirtime,
        ]);
    }

    /**
     * Page 31: Buy Airtime
     */
    public function buyAirtime(Request $request)
    {
        $user = Auth::user();
        $network = $request->query('network', 'MTN');
        $savedPhones = SavedPhone::where('user_id', $user->id)->get();

        return view('webapp.services.buy-airtime', [
            'user' => $user,
            'network' => $network,
            'networks' => $this->networks,
            'savedPhones' => $savedPhones,
        ]);
    }

    /**
     * Page 35: Airtime Confirmation
     */
    public function confirmAirtime(Request $request)
    {
        $request->validate([
            'network' => 'required|in:MTN,Airtel,Glo,9mobile',
            'phone' => 'nullable|string',
            'phone_number' => 'nullable|string',
            'amount' => 'required|numeric|min:50',
            'save_phone' => 'nullable',
        ]);

        $user = Auth::user();
        $phone = $request->phone ?: $request->phone_number;

        return view('webapp.services.airtime-confirm', [
            'user' => $user,
            'type' => 'airtime',
            'network' => $request->network,
            'phone' => $phone,
            'amount' => (float)$request->amount,
            'savePhone' => (bool)$request->save_phone,
            'processRoute' => route('app.services.airtime.process'),
        ]);
    }

    /**
     * Process Airtime Recharge
     */
    public function processAirtime(Request $request)
    {
        $request->validate([
            'network' => 'required|in:MTN,Airtel,Glo,9mobile',
            'phone' => 'nullable|string',
            'phone_number' => 'nullable|string',
            'amount' => 'required|numeric|min:50|max:50000',
            'save_phone' => 'nullable',
        ]);

        $phoneNumber = $request->phone ?: $request->phone_number;
        if (!$phoneNumber) {
            return back()->withInput()->with('flash_error', 'Phone number is required.');
        }

        $user = Auth::user();
        $amount = (float) $request->amount;

        if ($user->wallet_balance < $amount) {
            return back()->withInput()->with('flash_error', 'Insufficient wallet balance for this airtime recharge.');
        }

        $user->decrement('wallet_balance', $amount);

        if ($request->filled('save_phone')) {
            SavedPhone::firstOrCreate([
                'user_id' => $user->id,
                'phone_number' => $phoneNumber,
            ], [
                'name' => $request->network . ' - ' . substr($phoneNumber, -4),
                'network' => $request->network,
            ]);
        }

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->network} Airtime Recharge",
            'category' => 'Airtime & Data',
            'amount' => $amount,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "{$request->network} ({$phoneNumber})",
            'recipient_account' => $phoneNumber,
            'recipient_bank' => $request->network,
            'sender_name' => $user->name,
            'narration' => "Instant airtime recharge of ₦{$amount} to {$phoneNumber}",
            'channel' => 'vtu',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Airtime Recharge Successful',
            'message' => "₦" . number_format($amount, 2) . " {$request->network} airtime sent to {$phoneNumber}.",
            'category' => 'wallet',
            'action_url' => route('app.services.airtime-receipt', $ref),
        ]);

        return redirect()->route('app.services.airtime-receipt', $ref)->with('flash_success', 'Airtime sent successfully!');
    }

    /**
     * Page 32: Data Dashboard
     */
    public function dataDashboard()
    {
        $user = Auth::user();
        $savedPhones = SavedPhone::where('user_id', $user->id)->take(6)->get();

        $recentData = Transaction::where('user_id', $user->id)
            ->where('category', 'Airtime & Data')
            ->where('title', 'like', '%Data%')
            ->latest()
            ->take(5)
            ->get();

        return view('webapp.services.data-dashboard', [
            'user' => $user,
            'networks' => $this->networks,
            'dataPlans' => $this->dataPlans,
            'savedPhones' => $savedPhones,
            'recentData' => $recentData,
        ]);
    }

    /**
     * Page 33: Buy Data
     */
    public function buyData(Request $request)
    {
        $user = Auth::user();
        $network = $request->query('network', 'MTN');
        $plans = $this->dataPlans[$network] ?? $this->dataPlans['MTN'];
        $savedPhones = SavedPhone::where('user_id', $user->id)->get();

        return view('webapp.services.buy-data', [
            'user' => $user,
            'selectedNetwork' => $network,
            'network' => $network,
            'networks' => $this->networks,
            'plans' => $plans,
            'dataPlans' => $this->dataPlans,
            'savedPhones' => $savedPhones,
        ]);
    }

    /**
     * Page 34: Data Plan Details
     */
    public function dataPlanDetails(Request $request)
    {
        $user = Auth::user();
        $planId = $request->query('plan_id', 'mtn-4');

        $foundPlan = null;
        $foundNetwork = 'MTN';
        foreach ($this->dataPlans as $net => $plans) {
            foreach ($plans as $p) {
                if ($p['id'] === $planId) {
                    $foundPlan = $p;
                    $foundNetwork = $net;
                    break 2;
                }
            }
        }

        if (!$foundPlan) {
            $foundPlan = $this->dataPlans['MTN'][3];
        }

        return view('webapp.services.data-plan-details', [
            'user' => $user,
            'plan' => $foundPlan,
            'network' => $foundNetwork,
        ]);
    }

    /**
     * Page 35: Data Confirmation
     */
    public function confirmData(Request $request)
    {
        $request->validate([
            'network' => 'required|in:MTN,Airtel,Glo,9mobile',
            'phone' => 'nullable|string',
            'phone_number' => 'nullable|string',
            'plan_id' => 'required|string',
            'save_phone' => 'nullable',
        ]);

        $user = Auth::user();
        $phone = $request->phone ?: $request->phone_number;

        $plan = null;
        foreach ($this->dataPlans[$request->network] ?? [] as $p) {
            if ($p['id'] === $request->plan_id) {
                $plan = $p;
                break;
            }
        }

        if (!$plan) {
            $plan = $this->dataPlans['MTN'][0];
        }

        return view('webapp.services.airtime-confirm', [
            'user' => $user,
            'type' => 'data',
            'network' => $request->network,
            'phone' => $phone,
            'plan' => $plan,
            'amount' => (float)$plan['price'],
            'savePhone' => (bool)$request->save_phone,
            'processRoute' => route('app.services.data.process'),
        ]);
    }

    /**
     * Process Data Bundle Purchase
     */
    public function processData(Request $request)
    {
        $request->validate([
            'network' => 'required|in:MTN,Airtel,Glo,9mobile',
            'phone' => 'nullable|string',
            'phone_number' => 'nullable|string',
            'plan_id' => 'required|string',
            'save_phone' => 'nullable',
        ]);

        $phoneNumber = $request->phone ?: $request->phone_number;
        if (!$phoneNumber) {
            return back()->withInput()->with('flash_error', 'Phone number is required.');
        }

        $user = Auth::user();

        // Resolve plan
        $plan = null;
        foreach ($this->dataPlans[$request->network] ?? [] as $p) {
            if ($p['id'] === $request->plan_id) {
                $plan = $p;
                break;
            }
        }

        if (!$plan) {
            return back()->with('flash_error', 'Invalid data plan selected.');
        }

        $cost = (float) $plan['price'];
        if ($user->wallet_balance < $cost) {
            return back()->withInput()->with('flash_error', 'Insufficient wallet balance for this data bundle.');
        }

        $user->decrement('wallet_balance', $cost);

        if ($request->filled('save_phone')) {
            SavedPhone::firstOrCreate([
                'user_id' => $user->id,
                'phone_number' => $phoneNumber,
            ], [
                'name' => $request->network . ' - ' . substr($phoneNumber, -4),
                'network' => $request->network,
            ]);
        }

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->network} {$plan['name']} Data",
            'category' => 'Airtime & Data',
            'amount' => $cost,
            'fee' => 0.00,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => "{$request->network} Data ({$phoneNumber})",
            'recipient_account' => $phoneNumber,
            'recipient_bank' => $request->network,
            'sender_name' => $user->name,
            'narration' => "{$plan['data']} validity {$plan['validity']} to {$phoneNumber}",
            'channel' => 'vtu',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Data Bundle Activated',
            'message' => "{$plan['data']} {$request->network} data successfully credited to {$phoneNumber}.",
            'category' => 'wallet',
            'action_url' => route('app.services.airtime-receipt', $ref),
        ]);

        return redirect()->route('app.services.airtime-receipt', $ref)->with('flash_success', 'Data bundle activated!');
    }

    /**
     * Page 35: Airtime/Data Confirmation
     */
    public function airtimeDataConfirm(Request $request)
    {
        $user = Auth::user();
        return view('webapp.services.airtime-confirm', [
            'user' => $user,
            'details' => $request->all(),
        ]);
    }

    /**
     * Page 36: Airtime/Data Receipt
     */
    public function airtimeDataReceipt($reference)
    {
        $user = Auth::user();
        $tx = Transaction::where('user_id', $user->id)->where('reference', $reference)->firstOrFail();

        return view('webapp.services.airtime-receipt', [
            'user' => $user,
            'tx' => $tx,
            'transaction' => $tx,
        ]);
    }

    public function airtimeReceipt($reference)
    {
        return $this->airtimeDataReceipt($reference);
    }

    /**
     * Page 37: Saved Phone Numbers
     */
    public function savedPhones()
    {
        $user = Auth::user();
        $phones = SavedPhone::where('user_id', $user->id)->latest()->get();

        return view('webapp.services.saved-phones', [
            'user' => $user,
            'phones' => $phones,
            'savedPhones' => $phones,
            'networks' => $this->networks,
        ]);
    }

    public function storeSavedPhone(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:50',
            'label' => 'nullable|string|max:50',
            'phone' => 'nullable|string',
            'phone_number' => 'nullable|string',
            'network' => 'required|in:MTN,Airtel,Glo,9mobile',
        ]);

        $user = Auth::user();
        $phoneNo = $request->phone ?: $request->phone_number;
        $name = $request->name ?: ($request->label ?: $request->network);

        SavedPhone::create([
            'user_id' => $user->id,
            'name' => $name,
            'phone_number' => $phoneNo,
            'network' => $request->network,
        ]);

        return back()->with('flash_success', 'Phone number saved!');
    }

    public function destroySavedPhone($id)
    {
        $user = Auth::user();
        SavedPhone::where('user_id', $user->id)->findOrFail($id)->delete();
        return back()->with('flash_success', 'Saved phone number removed.');
    }
}
