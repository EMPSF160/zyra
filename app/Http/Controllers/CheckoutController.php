<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Country;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\StorefrontService;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $items = StorefrontService::getCartItems();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is currently empty.');
        }

        $subtotal = $items->sum(fn ($item) => ($item->product?->price ?? 0) * $item->quantity);
        $shipping = $subtotal >= 250 ? 0 : 25;
        $total = $subtotal + $shipping;
        $user = Auth::user();
        $countries = Country::where('is_active', true)->orderBy('sort_order')->get();

        return view('checkout.index', compact('items', 'subtotal', 'shipping', 'total', 'user', 'countries'));
    }

    public function applyCoupon(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('code')));
        $items = StorefrontService::getCartItems();
        $subtotal = (float) $items->sum(fn ($item) => ($item->product?->price ?? 0) * $item->quantity);

        $coupon = Coupon::where('code', $code)->first();
        if (!$coupon || !$coupon->isValidForSubtotal($subtotal)) {
            return response()->json([
                'valid' => false,
                'message' => 'Coupon is invalid, expired, or does not meet the minimum order amount.',
            ], 422);
        }

        $discount = $coupon->calculateDiscount($subtotal);
        $shipping = $subtotal >= 250 ? 0 : 25;

        return response()->json([
            'valid' => true,
            'code' => $coupon->code,
            'discount' => $discount,
            'total' => max(0, $subtotal - $discount + $shipping),
            'message' => "Coupon {$coupon->code} applied (-$" . number_format($discount, 2) . ").",
        ]);
    }

    public function placeOrder(Request $request)
    {
        $items = StorefrontService::getCartItems();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is currently empty.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'country' => ['required', 'string', 'max:120'],
            'phone_country_code' => ['required', 'string', 'max:10'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', 'in:card,apple_pay,cod'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Validate phone digits against selected country rules
        $countryRecord = Country::where('name', $validated['country'])->first();
        $digitsOnly = preg_replace('/\D/', '', $validated['customer_phone']);
        if ($countryRecord) {
            $len = strlen($digitsOnly);
            if ($len < $countryRecord->phone_min_length || $len > $countryRecord->phone_max_length) {
                return back()->withErrors([
                    'customer_phone' => "Phone number for {$countryRecord->name} must be {$countryRecord->phone_min_length}–{$countryRecord->phone_max_length} digits.",
                ])->withInput();
            }
        }

        $subtotal = (float) $items->sum(fn ($item) => ($item->product?->price ?? 0) * $item->quantity);
        $discount = 0.0;
        $appliedCoupon = null;

        if (!empty($validated['coupon_code'])) {
            $coupon = Coupon::where('code', strtoupper(trim($validated['coupon_code'])))->first();
            if ($coupon && $coupon->isValidForSubtotal($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
                $appliedCoupon = $coupon->code;
                $coupon->increment('used_count');
            }
        }

        $shipping = $subtotal >= 250 ? 0 : 25;
        $total = max(0, $subtotal - $discount + $shipping);

        $orderNumber = 'ZYRA-' . date('Y') . '-' . strtoupper(Str::random(5));
        $trackingNumber = 'ZY-TRK-' . random_int(1000000, 9999999);
        $isCod = $validated['payment_method'] === 'cod';

        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => $orderNumber,
            'tracking_number' => $trackingNumber,
            'courier_company' => 'DHL Express',
            'tracking_url' => route('orders.track', ['order_number' => $orderNumber]),
            'status' => 'Order Confirmed',
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'phone_country_code' => $validated['phone_country_code'],
            'customer_phone' => $digitsOnly,
            'shipping_address' => $validated['shipping_address'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'],
            'country' => $validated['country'],
            'payment_method' => $validated['payment_method'],
            'payment_status' => $isCod ? 'pending' : 'paid',
            'payment_transaction_id' => $isCod ? null : 'TXN-' . strtoupper(Str::random(10)),
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'coupon_code' => $appliedCoupon,
            'shipping_amount' => $shipping,
            'total_amount' => $total,
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($items as $item) {
            if (!$item->product) {
                continue;
            }

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product->id,
                'product_name' => $item->product->name,
                'product_image' => $item->product->image,
                'color' => $item->color,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
                'total' => $item->product->price * $item->quantity,
                'status' => 'active',
            ]);
        }

        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->delete();
        } else {
            CartItem::where('session_id', session()->getId())->delete();
        }

        WhatsappService::sendOrderConfirmation($order);

        return redirect()->route('checkout.confirmation', $order->order_number);
    }

    public function confirmation(string $orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('checkout.confirmation', compact('order'));
    }

    public function track(Request $request)
    {
        $order = null;
        $query = trim((string) $request->get('order_number', ''));

        if ($query !== '') {
            $order = Order::with('items')
                ->where('order_number', $query)
                ->orWhere('tracking_number', $query)
                ->first();

            if ($order) {
                WhatsappService::sendTrackingLookupNotification($order);
            }
        }

        return view('checkout.track', compact('order', 'query'));
    }
}
