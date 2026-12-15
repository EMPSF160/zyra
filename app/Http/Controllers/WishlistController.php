<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $query = Wishlist::with('product.category');
        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', session()->getId());
        }

        $items = $query->get();
        $recommended = $items->isEmpty()
            ? Product::with('category')->where('is_best_seller', true)->take(4)->get()
            : collect();

        return view('wishlist.index', compact('items', 'recommended'));
    }

    public function toggle(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($validated['product_id']);

        $query = Wishlist::where('product_id', $product->id);
        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', session()->getId());
        }

        $existing = $query->first();
        if ($existing) {
            $existing->delete();
            $added = false;
            $message = "{$product->name} removed from wishlist.";
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'session_id' => Auth::check() ? null : session()->getId(),
                'product_id' => $product->id,
            ]);
            $added = true;
            $message = "{$product->name} saved to wishlist.";

            if (Auth::check()) {
                $user = Auth::user();
                WhatsappService::notifyUser(
                    user: $user,
                    subject: "ZYRA Favorites — {$product->name}",
                    title: "Saved to Your ZYRA Wishlist",
                    eventType: 'wishlist_customer',
                    body: "Hello {$user->name},\n\n{$product->name} ($" . number_format((float) $product->price, 2) . ") has been saved to your ZYRA Favorites.\nView Wishlist: " . route('wishlist.index')
                );
            }

            $actor = Auth::check()
                ? Auth::user()->name . ' (' . Auth::user()->email . ')'
                : 'Guest Visitor (Session ' . substr(session()->getId(), 0, 8) . ')';

            WhatsappService::sendAdminAlert(
                subject: "ZYRA Wishlist Alert — {$product->name}",
                title: "Product Added to Favorites",
                eventType: 'wishlist_admin_alert',
                body: "Customer: {$actor}\nProduct: {$product->name}\nPrice: $" . number_format((float) $product->price, 2) . "\nLink: " . route('product.show', $product->slug),
            );
        }

        if ($request->expectsJson()) {
            return response()->json([
                'added' => $added,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
