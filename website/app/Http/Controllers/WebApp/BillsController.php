<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\SavedDecoder;
use App\Models\SavedMeter;
use App\Models\Transaction;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillsController extends Controller
{
    protected array $discos = [
        'IKEDC' => ['name' => 'Ikeja Electric (IKEDC)', 'coverage' => 'Lagos Mainland & Environs'],
        'EKEDC' => ['name' => 'Eko Electricity (EKEDC)', 'coverage' => 'Lagos Island, Lekki & Coastal'],
        'AEDC' => ['name' => 'Abuja Electricity (AEDC)', 'coverage' => 'FCT, Niger, Kogi, Nasarawa'],
        'IBEDC' => ['name' => 'Ibadan Electricity (IBEDC)', 'coverage' => 'Oyo, Ogun, Osun, Kwara'],
        'EEDC' => ['name' => 'Enugu Electricity (EEDC)', 'coverage' => 'Enugu, Anambra, Imo, Abia, Ebonyi'],
        'KEDCO' => ['name' => 'Kano Electricity (KEDCO)', 'coverage' => 'Kano, Katsina, Jigawa'],
        'PHED' => ['name' => 'Port Harcourt Electric (PHED)', 'coverage' => 'Rivers, Bayelsa, Cross River, Akwa Ibom'],
        'BEDC' => ['name' => 'Benin Electricity (BEDC)', 'coverage' => 'Edo, Delta, Ondo, Ekiti'],
    ];

    protected array $cableProviders = [
        'DStv' => [
            'name' => 'MultiChoice DStv',
            'packages' => [
                ['name' => 'DStv Padi', 'price' => 3600.00, 'channels' => '45+ Channels'],
                ['name' => 'DStv Yanga', 'price' => 5100.00, 'channels' => '85+ Channels'],
                ['name' => 'DStv Confam', 'price' => 9300.00, 'channels' => '105+ Channels'],
                ['name' => 'DStv Compact', 'price' => 15700.00, 'channels' => '130+ Channels (EPL Included)'],
                ['name' => 'DStv Compact Plus', 'price' => 25000.00, 'channels' => '145+ Channels (Champions League)'],
                ['name' => 'DStv Premium', 'price' => 37000.00, 'channels' => '160+ Channels & Showmax'],
            ],
        ],
        'GOtv' => [
            'name' => 'GOtv Nigeria',
            'packages' => [
                ['name' => 'GOtv Smallie', 'price' => 1575.00, 'channels' => '35+ Channels'],
                ['name' => 'GOtv Jinja', 'price' => 3300.00, 'channels' => '45+ Channels'],
                ['name' => 'GOtv Jolli', 'price' => 4850.00, 'channels' => '65+ Channels'],
                ['name' => 'GOtv Max', 'price' => 7200.00, 'channels' => '75+ Channels (La Liga & Serie A)'],
                ['name' => 'GOtv Supa', 'price' => 9600.00, 'channels' => '80+ Channels'],
                ['name' => 'GOtv Supa+', 'price' => 15700.00, 'channels' => '85+ Channels (Premier League)'],
            ],
        ],
        'StarTimes' => [
            'name' => 'StarTimes TV',
            'packages' => [
                ['name' => 'Nova Antenna', 'price' => 1700.00, 'channels' => '30+ Channels'],
                ['name' => 'Basic Antenna', 'price' => 3300.00, 'channels' => '40+ Channels'],
                ['name' => 'Classic Antenna', 'price' => 5000.00, 'channels' => '60+ Channels'],
                ['name' => 'Super Dish', 'price' => 7500.00, 'channels' => '80+ Channels'],
            ],
        ],
    ];

    /**
     * Page 38: Electricity Dashboard
     */
    public function electricityDashboard()
    {
        $user = Auth::user();
        $savedMeters = SavedMeter::where('user_id', $user->id)->get();

        return view('webapp.services.electricity-dashboard', [
            'user' => $user,
            'discos' => $this->discos,
            'savedMeters' => $savedMeters,
        ]);
    }

    /**
     * Page 39: Electricity Payment
     */
    public function electricityPayment(Request $request)
    {
        $user = Auth::user();
        $selectedDisco = $request->query('disco', 'IKEDC');
        $meterNumber = $request->query('meter', '451299081234');
        $meterType = $request->query('type', 'prepaid');

        return view('webapp.services.electricity-payment', [
            'user' => $user,
            'discos' => $this->discos,
            'selectedDisco' => $selectedDisco,
            'meterNumber' => $meterNumber,
            'meterType' => $meterType,
        ]);
    }

    /**
     * Page 40: Meter Verification (JSON or View)
     */
    public function meterVerification(Request $request)
    {
        $disco = $request->query('disco', 'IKEDC');
        $meterNumber = $request->query('meter', '451299081234');

        $customerName = 'ADAEZE N. OKAFOR';
        $address = '14 Admiralty Way, Lekki Phase 1, Lagos';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'disco' => $disco,
                    'meter_number' => $meterNumber,
                    'customer_name' => $customerName,
                    'address' => $address,
                    'minimum_amount' => 1000.00,
                ],
            ]);
        }

        return view('webapp.services.meter-verification', [
            'disco' => $disco,
            'meterNumber' => $meterNumber,
            'customerName' => $customerName,
            'address' => $address,
        ]);
    }

    /**
     * Process Electricity Payment
     */
    public function processElectricity(Request $request)
    {
        $request->validate([
            'disco' => 'required|string',
            'meter_number' => 'required|string|min:8',
            'meter_type' => 'required|in:prepaid,postpaid',
            'amount' => 'required|numeric|min:500',
            'customer_name' => 'nullable|string',
            'address' => 'nullable|string',
            'save_meter' => 'nullable',
        ]);

        $user = Auth::user();
        $amount = (float) $request->amount;
        $fee = 100.00; // Standard electricity token convenience fee
        $totalDebit = $amount + $fee;

        if ($user->wallet_balance < $totalDebit) {
            return back()->withInput()->with('flash_error', 'Insufficient wallet balance for this electricity bill.');
        }

        $user->decrement('wallet_balance', $totalDebit);

        // Save meter
        if ($request->filled('save_meter')) {
            SavedMeter::firstOrCreate([
                'user_id' => $user->id,
                'meter_number' => $request->meter_number,
            ], [
                'disco_name' => $request->disco,
                'meter_type' => $request->meter_type,
                'customer_name' => $request->customer_name ?: 'ADAEZE N. OKAFOR',
                'address' => $request->address ?: '14 Admiralty Way, Lekki Phase 1',
            ]);
        }

        // Generate 20-digit token
        $tokenParts = [
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT),
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT),
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT),
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT),
            str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT),
        ];
        $token = implode('-', $tokenParts);
        $units = number_format($amount / 68.5, 1);

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->disco} Electricity Token",
            'category' => 'Electricity',
            'amount' => $amount,
            'fee' => $fee,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => $request->customer_name ?: 'ADAEZE N. OKAFOR',
            'recipient_account' => $request->meter_number,
            'recipient_bank' => $request->disco,
            'sender_name' => $user->name,
            'narration' => "Token: {$token} ({$units} kWh units)",
            'channel' => 'disco',
            'meta' => [
                'token' => $token,
                'units' => $units,
                'meter_number' => $request->meter_number,
                'meter_type' => $request->meter_type,
                'address' => $request->address ?: '14 Admiralty Way, Lekki Phase 1',
            ],
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Electricity Token Generated',
            'message' => "{$units} kWh generated for meter {$request->meter_number}. Token: {$token}",
            'category' => 'wallet',
            'action_url' => route('app.services.electricity-receipt', $ref),
        ]);

        return redirect()->route('app.services.electricity-receipt', $ref)->with('flash_success', 'Electricity token generated!');
    }

    /**
     * Page 41: Electricity Receipt
     */
    public function electricityReceipt($reference)
    {
        $user = Auth::user();
        $tx = Transaction::where('user_id', $user->id)->where('reference', $reference)->firstOrFail();

        return view('webapp.services.electricity-receipt', [
            'user' => $user,
            'transaction' => $tx,
        ]);
    }

    /**
     * Page 42: Cable TV Dashboard
     */
    public function cableTvDashboard()
    {
        $user = Auth::user();
        $savedDecoders = SavedDecoder::where('user_id', $user->id)->get();

        return view('webapp.services.cable-dashboard', [
            'user' => $user,
            'providers' => $this->cableProviders,
            'savedDecoders' => $savedDecoders,
        ]);
    }

    /**
     * Page 43: TV Subscription
     */
    public function tvSubscription(Request $request)
    {
        $user = Auth::user();
        $provider = $request->query('provider', 'DStv');
        $providerData = $this->cableProviders[$provider] ?? $this->cableProviders['DStv'];
        $savedDecoders = SavedDecoder::where('user_id', $user->id)->where('provider', $provider)->get();

        return view('webapp.services.tv-subscription', [
            'user' => $user,
            'provider' => $provider,
            'providers' => $this->cableProviders,
            'providerData' => $providerData,
            'savedDecoders' => $savedDecoders,
        ]);
    }

    /**
     * Page 44: Decoder Verification
     */
    public function decoderVerification(Request $request)
    {
        $provider = $request->query('provider', 'DStv');
        $smartcard = $request->query('smartcard', '7023441985');

        return response()->json([
            'success' => true,
            'data' => [
                'provider' => $provider,
                'smartcard' => $smartcard,
                'customer_name' => 'OKAFOR FAMILY',
                'current_package' => 'DStv Compact',
                'due_date' => now()->addDays(2)->format('d M Y'),
            ],
        ]);
    }

    /**
     * Page 45: Cable TV Confirmation
     */
    public function cableTvConfirmation(Request $request)
    {
        $user = Auth::user();
        return view('webapp.services.cable-confirm', [
            'user' => $user,
            'details' => $request->all(),
        ]);
    }

    /**
     * Process Cable TV Subscription
     */
    public function processCable(Request $request)
    {
        $request->validate([
            'provider' => 'required|in:DStv,GOtv,StarTimes',
            'smartcard_number' => 'required|string|min:8',
            'package_name' => 'required|string',
            'amount' => 'required|numeric|min:1000',
            'customer_name' => 'nullable|string',
            'save_decoder' => 'nullable',
        ]);

        $user = Auth::user();
        $amount = (float) $request->amount;
        $fee = 100.00;
        $totalDebit = $amount + $fee;

        if ($user->wallet_balance < $totalDebit) {
            return back()->withInput()->with('flash_error', 'Insufficient wallet balance for this Cable TV subscription.');
        }

        $user->decrement('wallet_balance', $totalDebit);

        if ($request->filled('save_decoder')) {
            SavedDecoder::firstOrCreate([
                'user_id' => $user->id,
                'smartcard_number' => $request->smartcard_number,
            ], [
                'provider' => $request->provider,
                'customer_name' => $request->customer_name ?: 'OKAFOR FAMILY',
            ]);
        }

        $ref = 'PT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $tx = Transaction::create([
            'user_id' => $user->id,
            'reference' => $ref,
            'title' => "{$request->provider} {$request->package_name}",
            'category' => 'Cable TV',
            'amount' => $amount,
            'fee' => $fee,
            'type' => 'debit',
            'status' => 'successful',
            'recipient_name' => $request->customer_name ?: 'OKAFOR FAMILY',
            'recipient_account' => $request->smartcard_number,
            'recipient_bank' => $request->provider,
            'sender_name' => $user->name,
            'narration' => "Subscription renewal for {$request->package_name} on IUC {$request->smartcard_number}",
            'channel' => 'cable',
            'meta' => [
                'provider' => $request->provider,
                'package' => $request->package_name,
                'smartcard' => $request->smartcard_number,
                'customer_name' => $request->customer_name ?: 'OKAFOR FAMILY',
            ],
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Cable TV Subscription Renewed',
            'message' => "{$request->provider} {$request->package_name} activated for smartcard {$request->smartcard_number}.",
            'category' => 'wallet',
            'action_url' => route('app.services.cable-receipt', $ref),
        ]);

        return redirect()->route('app.services.cable-receipt', $ref)->with('flash_success', 'Cable TV subscription renewed successfully!');
    }

    /**
     * Page 46: Cable TV Receipt
     */
    public function cableTvReceipt($reference)
    {
        $user = Auth::user();
        $tx = Transaction::where('user_id', $user->id)->where('reference', $reference)->firstOrFail();

        return view('webapp.services.cable-receipt', [
            'user' => $user,
            'transaction' => $tx,
        ]);
    }
}
