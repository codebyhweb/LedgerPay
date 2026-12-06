<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\VirtualNumber;
use App\Models\VirtualNumberMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class VirtualNumbersController extends Controller
{
    protected array $supportedCountries = [
        'US' => ['name' => 'United States', 'code' => '+1', 'flag' => '🇺🇸', 'available' => 38, 'price' => 2500.00],
        'GB' => ['name' => 'United Kingdom', 'code' => '+44', 'flag' => '🇬🇧', 'available' => 24, 'price' => 2800.00],
        'CA' => ['name' => 'Canada', 'code' => '+1', 'flag' => '🇨🇦', 'available' => 19, 'price' => 2600.00],
        'NG' => ['name' => 'Nigeria', 'code' => '+234', 'flag' => '🇳🇬', 'available' => 45, 'price' => 2200.00],
        'KE' => ['name' => 'Kenya', 'code' => '+254', 'flag' => '🇰🇪', 'available' => 15, 'price' => 2400.00],
        'DE' => ['name' => 'Germany', 'code' => '+49', 'flag' => '🇩🇪', 'available' => 12, 'price' => 3200.00],
        'FR' => ['name' => 'France', 'code' => '+33', 'flag' => '🇫🇷', 'available' => 10, 'price' => 3200.00],
        'NL' => ['name' => 'Netherlands', 'code' => '+31', 'flag' => '🇳🇱', 'available' => 14, 'price' => 3000.00],
    ];

    protected array $supportedServices = [
        'all_services' => ['name' => 'Standard All Services', 'multiplier' => 1.0, 'badge' => 'Full SMS Access'],
        'whatsapp' => ['name' => 'WhatsApp & WA Business', 'multiplier' => 1.15, 'badge' => 'Instant OTP'],
        'telegram' => ['name' => 'Telegram Messenger', 'multiplier' => 1.10, 'badge' => 'Instant OTP'],
        'google' => ['name' => 'Google / Gmail / YouTube', 'multiplier' => 1.05, 'badge' => '2-Step Auth'],
        'openai' => ['name' => 'OpenAI / ChatGPT', 'multiplier' => 1.20, 'badge' => 'AI Verification'],
        'microsoft' => ['name' => 'Microsoft / Outlook / Azure', 'multiplier' => 1.05, 'badge' => 'Identity Check'],
        'twitter' => ['name' => 'X (Twitter)', 'multiplier' => 1.05, 'badge' => 'SMS Verification'],
    ];

    /**
     * Page 68: Virtual Numbers Dashboard
     * Active numbers, available numbers and usage overview.
     */
    public function dashboard()
    {
        /** @var User $user */
        $user = Auth::user();

        $activeNumbers = VirtualNumber::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest()
            ->get();

        $numberIds = $activeNumbers->pluck('id')->toArray();

        $recentMessages = VirtualNumberMessage::where('user_id', $user->id)
            ->latest('received_at')
            ->take(6)
            ->get();

        $unreadCount = VirtualNumberMessage::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        $totalCountries = count($this->supportedCountries);
        $totalStock = array_sum(array_column($this->supportedCountries, 'available'));

        return view('webapp.numbers.dashboard', [
            'user' => $user,
            'activeNumbers' => $activeNumbers,
            'recentMessages' => $recentMessages,
            'unreadCount' => $unreadCount,
            'countries' => $this->supportedCountries,
            'totalCountries' => $totalCountries,
            'totalStock' => $totalStock,
        ]);
    }

    /**
     * Page 69: Browse Numbers
     * Available countries and number types.
     */
    public function browse()
    {
        $user = Auth::user();

        return view('webapp.numbers.browse', [
            'user' => $user,
            'countries' => $this->supportedCountries,
            'services' => $this->supportedServices,
        ]);
    }

    /**
     * Page 70: Select Country
     * Choose supported country.
     */
    public function country(Request $request, $code = 'US')
    {
        $user = Auth::user();
        $code = strtoupper($code);

        if (!isset($this->supportedCountries[$code])) {
            $code = 'US';
        }

        $country = $this->supportedCountries[$code];

        return view('webapp.numbers.country', [
            'user' => $user,
            'selectedCode' => $code,
            'country' => $country,
            'countries' => $this->supportedCountries,
            'services' => $this->supportedServices,
        ]);
    }

    /**
     * Page 71: Select Number / Service
     * Choose available number and supported use case.
     */
    public function service(Request $request)
    {
        $user = Auth::user();
        $countryCode = strtoupper($request->query('country', 'US'));
        if (!isset($this->supportedCountries[$countryCode])) {
            $countryCode = 'US';
        }

        $serviceKey = $request->query('service', 'all_services');
        if (!isset($this->supportedServices[$serviceKey])) {
            $serviceKey = 'all_services';
        }

        $country = $this->supportedCountries[$countryCode];
        $service = $this->supportedServices[$serviceKey];
        $price = round($country['price'] * $service['multiplier'], 2);

        return view('webapp.numbers.service', [
            'user' => $user,
            'countryCode' => $countryCode,
            'country' => $country,
            'serviceKey' => $serviceKey,
            'service' => $service,
            'price' => $price,
            'services' => $this->supportedServices,
        ]);
    }

    /**
     * Page 72: Number Details
     * Price, validity, capabilities and limitations.
     */
    public function details(Request $request)
    {
        $user = Auth::user();
        $countryCode = strtoupper($request->query('country', 'US'));
        $serviceKey = $request->query('service', 'all_services');

        $country = $this->supportedCountries[$countryCode] ?? $this->supportedCountries['US'];
        $service = $this->supportedServices[$serviceKey] ?? $this->supportedServices['all_services'];
        $price = round($country['price'] * $service['multiplier'], 2);

        return view('webapp.numbers.details', [
            'user' => $user,
            'countryCode' => $countryCode,
            'country' => $country,
            'serviceKey' => $serviceKey,
            'service' => $service,
            'price' => $price,
        ]);
    }

    /**
     * Page 73: Purchase Number Confirmation & Processing
     * Confirm number purchase and process wallet deduction.
     */
    public function confirmPurchase(Request $request)
    {
        $user = Auth::user();
        $countryCode = strtoupper($request->country ?? 'US');
        $serviceKey = $request->service ?? 'all_services';

        $country = $this->supportedCountries[$countryCode] ?? $this->supportedCountries['US'];
        $service = $this->supportedServices[$serviceKey] ?? $this->supportedServices['all_services'];
        $price = round($country['price'] * $service['multiplier'], 2);

        return view('webapp.numbers.confirm', [
            'user' => $user,
            'countryCode' => $countryCode,
            'country' => $country,
            'serviceKey' => $serviceKey,
            'service' => $service,
            'price' => $price,
        ]);
    }

    public function processPurchase(Request $request)
    {
        $request->validate([
            'country_code' => 'required|string',
            'service_type' => 'required|string',
            'transaction_pin' => 'required|digits:4',
            'compliance_agreed' => 'accepted',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if ($user->transaction_pin && !Hash::check($request->transaction_pin, $user->transaction_pin)) {
            return back()->withErrors(['transaction_pin' => 'Incorrect transaction PIN entered.']);
        }

        $countryCode = strtoupper($request->country_code);
        $serviceKey = $request->service_type;

        $country = $this->supportedCountries[$countryCode] ?? $this->supportedCountries['US'];
        $service = $this->supportedServices[$serviceKey] ?? $this->supportedServices['all_services'];
        $price = round($country['price'] * $service['multiplier'], 2);

        if ($user->wallet_balance < $price) {
            return back()->withErrors(['wallet' => "Insufficient wallet balance. Total required: ₦" . number_format($price, 2)]);
        }

        // Deduct wallet
        $user->wallet_balance -= $price;
        $user->save();

        // Generate synthetic phone number with proper country prefix
        $cleanPrefix = $country['code'];
        if ($countryCode === 'US' || $countryCode === 'CA') {
            $areaCode = rand(201, 858);
            $phoneNumber = "{$cleanPrefix} ({$areaCode}) " . rand(200, 999) . '-' . rand(1000, 9999);
        } elseif ($countryCode === 'GB') {
            $phoneNumber = "{$cleanPrefix} 7" . rand(100, 999) . ' ' . rand(100000, 999999);
        } elseif ($countryCode === 'NG') {
            $phoneNumber = "{$cleanPrefix} 80" . rand(2, 9) . ' ' . rand(100, 999) . ' ' . rand(1000, 9999);
        } else {
            $phoneNumber = "{$cleanPrefix} " . rand(100, 999) . ' ' . rand(1000, 9999) . ' ' . rand(10, 99);
        }

        $numberRef = 'VNUM-' . rand(1000, 9999);

        // Record main wallet transaction
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'TX-VNUM-' . strtoupper(Str::random(10)),
            'title' => "Virtual Number Purchase ({$country['name']})",
            'type' => 'debit',
            'category' => 'virtual_number',
            'amount' => $price,
            'fee' => 0.00,
            'status' => 'successful',
            'narration' => "Purchased 30-Day Virtual Number {$phoneNumber} ({$country['name']})",
        ]);

        $virtualNumber = VirtualNumber::create([
            'user_id' => $user->id,
            'number_ref' => $numberRef,
            'phone_number' => $phoneNumber,
            'country_code' => $countryCode,
            'country_name' => $country['name'],
            'flag_emoji' => $country['flag'],
            'service_type' => $serviceKey,
            'service_name' => $service['name'],
            'number_type' => 'rental_monthly',
            'price' => $price,
            'currency' => 'NGN',
            'status' => 'active',
            'expires_at' => now()->addDays(30),
            'auto_renew' => false,
        ]);

        // Welcome system message in inbox
        VirtualNumberMessage::create([
            'virtual_number_id' => $virtualNumber->id,
            'user_id' => $user->id,
            'sender' => 'LedgerPay Systems',
            'code' => null,
            'message_body' => "Welcome! Your {$country['name']} virtual number {$phoneNumber} is now activated and ready to receive incoming SMS messages for {$service['name']}.",
            'received_at' => now(),
            'is_read' => false,
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Virtual Number Activated',
            'message' => "Your new {$country['name']} number {$phoneNumber} is active for 30 days.",
            'type' => 'service',
        ]);

        return redirect()->route('app.numbers.inbox', $virtualNumber->id)->with('success', "Virtual number {$phoneNumber} leased successfully! You can now receive incoming SMS in your inbox.");
    }

    /**
     * Page 74: SMS Inbox
     * Receive and view supported incoming messages.
     */
    public function inbox(Request $request, $id = null)
    {
        $user = Auth::user();
        $numbers = VirtualNumber::where('user_id', $user->id)->get();

        $selectedNumber = $id ? VirtualNumber::where('user_id', $user->id)->find($id) : $numbers->first();

        $query = VirtualNumberMessage::where('user_id', $user->id);
        if ($selectedNumber) {
            $query->where('virtual_number_id', $selectedNumber->id);
        }

        $messages = $query->latest('received_at')->paginate(20)->withQueryString();

        // Mark unread as read
        VirtualNumberMessage::where('user_id', $user->id)
            ->when($selectedNumber, function ($q) use ($selectedNumber) {
                $q->where('virtual_number_id', $selectedNumber->id);
            })
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('webapp.numbers.inbox', [
            'user' => $user,
            'numbers' => $numbers,
            'selectedNumber' => $selectedNumber,
            'messages' => $messages,
        ]);
    }

    /**
     * Interactive Simulation Helper: Generate incoming test OTP
     */
    public function simulateMessage(Request $request, $id)
    {
        $user = Auth::user();
        $number = VirtualNumber::where('user_id', $user->id)->findOrFail($id);

        $senders = ['WhatsApp', 'Telegram', 'Google', 'OpenAI', 'Microsoft', 'Twitter'];
        $sender = $senders[array_rand($senders)];
        $code = rand(100, 999) . '-' . rand(100, 999);

        $message = VirtualNumberMessage::create([
            'virtual_number_id' => $number->id,
            'user_id' => $user->id,
            'sender' => $sender,
            'code' => $code,
            'message_body' => "Your {$sender} security verification code is {$code}. Do not share this code with anyone.",
            'received_at' => now(),
            'is_read' => false,
        ]);

        return back()->with('success', "Simulated incoming SMS received from {$sender}: Code [{$code}]");
    }

    /**
     * Page 75: Active Numbers
     * Manage currently active numbers.
     */
    public function active()
    {
        $user = Auth::user();
        $activeNumbers = VirtualNumber::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest()
            ->get();

        return view('webapp.numbers.active', [
            'user' => $user,
            'numbers' => $activeNumbers,
        ]);
    }

    /**
     * Page 76: Number Renewal
     * Extend number validity where supported.
     */
    public function renew($id)
    {
        $user = Auth::user();
        $number = VirtualNumber::where('user_id', $user->id)->findOrFail($id);

        return view('webapp.numbers.renew', [
            'user' => $user,
            'number' => $number,
        ]);
    }

    public function processRenew(Request $request, $id)
    {
        $request->validate([
            'transaction_pin' => 'required|digits:4',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $number = VirtualNumber::where('user_id', $user->id)->findOrFail($id);

        if ($user->transaction_pin && !Hash::check($request->transaction_pin, $user->transaction_pin)) {
            return back()->withErrors(['transaction_pin' => 'Incorrect transaction PIN entered.']);
        }

        $cost = (float)$number->price;
        if ($user->wallet_balance < $cost) {
            return back()->withErrors(['wallet' => "Insufficient wallet balance to renew (₦" . number_format($cost, 2) . " required)."]);
        }

        // Deduct wallet
        $user->wallet_balance -= $cost;
        $user->save();

        // Extend validity
        $currentExpiry = $number->expires_at > now() ? $number->expires_at : now();
        $newExpiry = $currentExpiry->copy()->addDays(30);

        $number->update([
            'expires_at' => $newExpiry,
            'status' => 'active',
        ]);

        // Record wallet transaction
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'TX-RNW-' . strtoupper(Str::random(10)),
            'title' => "Virtual Number Renewal",
            'type' => 'debit',
            'category' => 'virtual_number_renewal',
            'amount' => $cost,
            'fee' => 0.00,
            'status' => 'successful',
            'narration' => "Renewed Virtual Number {$number->phone_number} for 30 days until " . $newExpiry->format('M d, Y'),
        ]);

        return redirect()->route('app.numbers.active')->with('success', "Number {$number->phone_number} renewed successfully until " . $newExpiry->format('M d, Y') . "!");
    }

    /**
     * Page 77: Number History
     * Previous purchases and expired numbers.
     */
    public function history()
    {
        $user = Auth::user();
        $historyNumbers = VirtualNumber::where('user_id', $user->id)
            ->latest()
            ->paginate(15);

        return view('webapp.numbers.history', [
            'user' => $user,
            'numbers' => $historyNumbers,
        ]);
    }

    /**
     * Page 78: Number Management
     * Release, cancel or manage numbers.
     */
    public function manage($id)
    {
        $user = Auth::user();
        $number = VirtualNumber::where('user_id', $user->id)->findOrFail($id);

        return view('webapp.numbers.manage', [
            'user' => $user,
            'number' => $number,
        ]);
    }

    public function toggleAutoRenew(Request $request, $id)
    {
        $user = Auth::user();
        $number = VirtualNumber::where('user_id', $user->id)->findOrFail($id);

        $number->auto_renew = !$number->auto_renew;
        $number->save();

        $statusStr = $number->auto_renew ? 'enabled' : 'disabled';
        return back()->with('success', "Auto-renewal {$statusStr} for {$number->phone_number}.");
    }

    public function releaseNumber(Request $request, $id)
    {
        $request->validate([
            'transaction_pin' => 'required|digits:4',
            'confirm_release' => 'accepted',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $number = VirtualNumber::where('user_id', $user->id)->findOrFail($id);

        if ($user->transaction_pin && !Hash::check($request->transaction_pin, $user->transaction_pin)) {
            return back()->withErrors(['transaction_pin' => 'Incorrect transaction PIN entered.']);
        }

        $number->update([
            'status' => 'released',
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Virtual Number Released',
            'message' => "Virtual number {$number->phone_number} has been released and deactivated.",
            'type' => 'security',
        ]);

        return redirect()->route('app.numbers.dashboard')->with('success', "Number {$number->phone_number} has been released and returned to pool.");
    }
}
