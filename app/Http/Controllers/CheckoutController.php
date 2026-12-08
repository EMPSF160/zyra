<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\StorefrontService;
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

        return view('checkout.index', compact('items', 'subtotal', 'shipping', 'total', 'user'));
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
            'customer_phone' => ['required', 'string', 'max:50'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:120'],
            'payment_method' => ['required', 'in:card,apple_pay,cod'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $subtotal = $items->sum(fn ($item) => ($item->product?->price ?? 0) * $item->quantity);
        $shipping = $subtotal >= 250 ? 0 : 25;
        $total = $subtotal + $shipping;

        $orderNumber = 'ZYRA-' . date('Y') . '-' . strtoupper(Str::random(5));
        $trackingNumber = 'ZY-TRK-' . random_int(1000000, 9999999);

        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => $orderNumber,
            'tracking_number' => $trackingNumber,
            'status' => 'processing',
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'],
            'country' => $validated['country'],
            'payment_method' => $validated['payment_method'],
            'payment_status' => $validated['payment_method'] === 'cod' ? 'pending' : 'paid',
            'subtotal' => $subtotal,
            'discount_amount' => 0,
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
            ]);
        }

        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->delete();
        } else {
            CartItem::where('session_id', session()->getId())->delete();
        }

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
        }

        return view('checkout.track', compact('order', 'query'));
    }
}
