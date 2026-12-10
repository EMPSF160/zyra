<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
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
