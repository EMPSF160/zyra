<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class StorefrontService
{
    public static function getCartItems()
    {
        $query = CartItem::with('product.category');
        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', session()->getId());
        }

        return $query->get();
    }

    public static function getCartCount(): int
    {
        $query = CartItem::query();
        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', session()->getId());
        }

        return (int) $query->sum('quantity');
    }

    public static function getWishlistProductIds(): array
    {
        $query = Wishlist::query();
        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', session()->getId());
        }

        return $query->pluck('product_id')->all();
    }

    public static function getMegaMenuCategories(): array
    {
        $categories = Category::orderBy('sort_order')->get();

        return [
            'men' => $categories->whereIn('gender', ['men', 'unisex'])->take(4)->values(),
            'women' => $categories->whereIn('gender', ['women', 'unisex'])->take(4)->values(),
            'unisex' => $categories->where('gender', 'unisex')->take(4)->values(),
            'all' => $categories,
        ];
    }

    public static function mergeGuestDataToUser(int $userId, string $oldSessionId): void
    {
        CartItem::where('session_id', $oldSessionId)->update([
            'user_id' => $userId,
            'session_id' => null,
        ]);

        $existingWishlist = Wishlist::where('user_id', $userId)->pluck('product_id')->all();
        $guestWishlist = Wishlist::where('session_id', $oldSessionId)->get();

        foreach ($guestWishlist as $item) {
            if (!in_array($item->product_id, $existingWishlist, true)) {
                $item->update(['user_id' => $userId, 'session_id' => null]);
            } else {
                $item->delete();
            }
        }
    }
}
