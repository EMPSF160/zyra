<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\StorefrontService;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $items = StorefrontService::getCartItems();
        $subtotal = $items->sum(fn ($item) => ($item->product?->price ?? 0) * $item->quantity);
        $shipping = $subtotal >= 250 || $subtotal == 0 ? 0 : 25;
        $total = $subtotal + $shipping;

        return view('cart.index', compact('items', 'subtotal', 'shipping', 'total'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'color' => ['nullable', 'string', 'max:100'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantity = $validated['quantity'] ?? 1;
        $color = $validated['color'] ?? ($product->colors[0]['name'] ?? 'Signature');

        $query = CartItem::where('product_id', $product->id)->where('color', $color);
        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', session()->getId());
        }

        $existing = $query->first();
        if ($existing) {
            $existing->increment('quantity', $quantity);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'session_id' => Auth::check() ? null : session()->getId(),
                'product_id' => $product->id,
                'color' => $color,
                'quantity' => $quantity,
            ]);
        }

        $cartCount = StorefrontService::getCartCount();

        if (Auth::check()) {
            $user = Auth::user();
            if ($user->whatsapp_consent && $user->phone) {
                WhatsappService::queueMessage(
                    phone: WhatsappService::combinePhone($user->phone_country_code, $user->phone),
                    eventType: 'add_to_cart',
                    variables: [
                        'product_name' => $product->name,
                        'price' => '$' . number_format((float) $product->price, 2),
                        'cart_url' => route('cart.index'),
                    ],
                    userId: $user->id,
                    imageUrl: url($product->image)
                );
            }
            if ($user->email) {
                try {
                    \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\AdminAlertMail(
                        "ZYRA Shopping Bag — {$product->name}",
                        "Added to Your ZYRA Bag",
                        "Hello {$user->name},\n\n{$product->name} ({$color}) — $" . number_format((float) $product->price, 2) . " has been added to your shopping bag.\nView Bag: " . route('cart.index')
                    ));
                } catch (\Throwable) {
                }
            }
        }

        $actor = Auth::check()
            ? Auth::user()->name . ' (' . Auth::user()->email . ')'
            : 'Guest Visitor (Session ' . substr(session()->getId(), 0, 8) . ')';

        WhatsappService::sendAdminAlert(
            subject: "ZYRA Add-to-Bag Alert — {$product->name}",
            title: "Product Added to Shopping Bag",
            eventType: 'cart_admin_alert',
            body: "Customer: {$actor}\nProduct: {$product->name}\nFinish: {$color}\nQty: {$quantity}\nPrice: $" . number_format((float) $product->price, 2) . "\nLink: " . route('product.show', $product->slug),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$product->name} added to your bag.",
                'cart_count' => $cartCount,
            ]);
        }

        return back()->with('success', "{$product->name} added to your bag.");
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $cartItem->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Shopping bag updated.');
    }

    public function remove(CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);
        $cartItem->delete();

        return back()->with('success', 'Item removed from your bag.');
    }

    private function authorizeCartItem(CartItem $cartItem): void
    {
        if (Auth::check()) {
            abort_if($cartItem->user_id !== Auth::id(), 403);
        } else {
            abort_if($cartItem->session_id !== session()->getId(), 403);
        }
    }
}
