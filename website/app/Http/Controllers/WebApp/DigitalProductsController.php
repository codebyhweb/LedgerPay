<?php

namespace App\Http\Controllers\WebApp;

use App\Http\Controllers\Controller;
use App\Models\DigitalProduct;
use App\Models\ProductOrder;
use App\Models\ProductWaitlist;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DigitalProductsController extends Controller
{
    /**
     * Page 79: Explore Products
     * Central catalogue of all LedgerPay products.
     */
    public function explore(Request $request)
    {
        $user = Auth::user();

        $query = DigitalProduct::where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('provider', 'like', "%{$s}%");
            });
        }

        $products = $query->get();
        $comingSoonCount = DigitalProduct::where('is_coming_soon', true)->count();

        $categories = [
            'all' => ['label' => 'All Products', 'count' => DigitalProduct::where('is_active', true)->count()],
            'financial' => ['label' => 'Financial Services', 'count' => DigitalProduct::where('category', 'financial')->where('is_active', true)->count()],
            'digital' => ['label' => 'Digital Services', 'count' => DigitalProduct::where('category', 'digital')->where('is_active', true)->count()],
            'lifestyle' => ['label' => 'Lifestyle & Travel', 'count' => DigitalProduct::where('category', 'lifestyle')->where('is_active', true)->count()],
        ];

        return view('webapp.products.explore', [
            'user' => $user,
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $request->category ?? 'all',
            'comingSoonCount' => $comingSoonCount,
        ]);
    }

    /**
     * Page 80: Product Categories
     * Group products by financial services, digital services and lifestyle.
     */
    public function categories($category = 'all')
    {
        $user = Auth::user();

        $categoriesData = [
            'financial' => [
                'title' => 'Financial Services & Cards',
                'description' => 'Global USD virtual vouchers, prepaid funding tokens, and cross-border settlement instruments.',
                'icon' => 'credit-card',
                'products' => DigitalProduct::where('category', 'financial')->where('is_active', true)->get(),
            ],
            'digital' => [
                'title' => 'Digital Services & Education',
                'description' => 'Official Exam PINs (WAEC, JAMB, NECO), global streaming subscriptions, App Store cards, and gaming vouchers.',
                'icon' => 'monitor',
                'products' => DigitalProduct::where('category', 'digital')->where('is_active', true)->get(),
            ],
            'lifestyle' => [
                'title' => 'Lifestyle, Shopping & Travel',
                'description' => 'Amazon shopping cards, Uber ride passes, global holiday stays, and daily essentials.',
                'icon' => 'compass',
                'products' => DigitalProduct::where('category', 'lifestyle')->where('is_active', true)->get(),
            ],
        ];

        return view('webapp.products.categories', [
            'user' => $user,
            'selectedCategory' => $category,
            'categoriesData' => $categoriesData,
        ]);
    }

    /**
     * Page 81: Product Details
     * Reusable details page for individual products.
     */
    public function details($slug)
    {
        $user = Auth::user();
        $product = DigitalProduct::where('slug', $slug)->firstOrFail();

        $relatedProducts = DigitalProduct::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('webapp.products.details', [
            'user' => $user,
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * Page 82: Coming Soon
     * Upcoming LedgerPay services and availability notifications.
     */
    public function comingSoon()
    {
        $user = Auth::user();
        $upcomingProducts = DigitalProduct::where('is_coming_soon', true)->get();

        $userWaitlists = ProductWaitlist::where('user_id', $user->id)->pluck('product_slug')->toArray();

        return view('webapp.products.coming-soon', [
            'user' => $user,
            'products' => $upcomingProducts,
            'userWaitlists' => $userWaitlists,
        ]);
    }

    /**
     * Join Product Waitlist
     */
    public function joinWaitlist(Request $request, $slug)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = Auth::user();
        $product = DigitalProduct::where('slug', $slug)->firstOrFail();

        ProductWaitlist::firstOrCreate([
            'product_slug' => $product->slug,
            'email' => $request->email,
        ], [
            'user_id' => $user->id,
        ]);

        return back()->with('success', "You're on the waitlist! We will notify {$request->email} as soon as {$product->title} launches.");
    }

    /**
     * Page 83: Product Purchase Confirmation & Processing
     * Standardized checkout, wallet deduction, and code generation.
     */
    public function confirmPurchase(Request $request, $slug)
    {
        $user = Auth::user();
        $product = DigitalProduct::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $denomination = (float)$request->query('denomination', $product->denominations[0]['value'] ?? $product->min_price);
        $quantity = max(1, (int)$request->query('quantity', 1));
        $recipientEmail = $request->query('recipient_email', $user->email);

        $totalAmount = $denomination * $quantity;

        return view('webapp.products.confirm', [
            'user' => $user,
            'product' => $product,
            'denomination' => $denomination,
            'quantity' => $quantity,
            'recipientEmail' => $recipientEmail,
            'totalAmount' => $totalAmount,
        ]);
    }

    public function processPurchase(Request $request, $slug)
    {
        $request->validate([
            'denomination' => 'required|numeric|min:1',
            'quantity' => 'required|integer|min:1|max:20',
            'recipient_email' => 'required|email',
            'transaction_pin' => 'required|digits:4',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $product = DigitalProduct::where('slug', $slug)->where('is_active', true)->firstOrFail();

        if ($user->transaction_pin && !Hash::check($request->transaction_pin, $user->transaction_pin)) {
            return back()->withInput()->withErrors(['transaction_pin' => 'Incorrect transaction PIN entered.']);
        }

        $denomination = (float)$request->denomination;
        $quantity = (int)$request->quantity;
        $totalAmount = $denomination * $quantity;

        if ($user->wallet_balance < $totalAmount) {
            return back()->withInput()->withErrors(['wallet' => "Insufficient wallet balance (₦" . number_format($totalAmount, 2) . " required)."]);
        }

        // Deduct wallet balance
        $user->wallet_balance -= $totalAmount;
        $user->save();

        $orderRef = 'ORD-' . strtoupper(Str::random(10));

        // Generate synthetic voucher / PIN codes
        if ($product->delivery_type === 'instant_pin') {
            $pinCode = rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999);
            $serialNumber = strtoupper(substr($product->slug, 0, 4)) . '-' . rand(1000000, 9999999);
            $voucherCode = null;
        } else {
            $voucherCode = strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4));
            $pinCode = null;
            $serialNumber = null;
        }

        // Record main wallet transaction
        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'TX-PROD-' . strtoupper(Str::random(10)),
            'title' => "Digital Product: {$product->title}",
            'type' => 'debit',
            'category' => 'digital_product',
            'amount' => $totalAmount,
            'fee' => 0.00,
            'status' => 'successful',
            'narration' => "Purchased {$quantity}x {$product->title} (Ref: {$orderRef})",
        ]);

        $order = ProductOrder::create([
            'user_id' => $user->id,
            'digital_product_id' => $product->id,
            'order_ref' => $orderRef,
            'product_title' => $product->title,
            'category' => $product->category,
            'denomination' => $denomination,
            'quantity' => $quantity,
            'total_amount' => $totalAmount,
            'fee' => 0.00,
            'recipient_email' => $request->recipient_email,
            'status' => 'completed',
            'voucher_code' => $voucherCode,
            'pin_code' => $pinCode,
            'serial_number' => $serialNumber,
            'meta_json' => [
                'provider' => $product->provider,
                'delivery_type' => $product->delivery_type,
                'instructions' => $product->instructions,
            ],
        ]);

        UserNotification::create([
            'user_id' => $user->id,
            'title' => 'Digital Product Delivered',
            'message' => "Your order for {$product->title} ({$orderRef}) is complete. Access your PIN/code in order history.",
            'type' => 'order',
        ]);

        return redirect()->route('app.products.receipt', $order->order_ref)->with('success', "Order completed successfully! Your digital code/e-PIN has been generated below.");
    }

    /**
     * Page 84: Product Order History & Receipt
     * Unified non-wallet product purchases with code/pin reveal.
     */
    public function history()
    {
        $user = Auth::user();
        $orders = ProductOrder::where('user_id', $user->id)
            ->latest()
            ->paginate(15);

        return view('webapp.products.history', [
            'user' => $user,
            'orders' => $orders,
        ]);
    }

    public function orderReceipt($orderRef)
    {
        $user = Auth::user();
        $order = ProductOrder::where('user_id', $user->id)
            ->where('order_ref', $orderRef)
            ->firstOrFail();

        return view('webapp.products.receipt', [
            'user' => $user,
            'order' => $order,
        ]);
    }
}
