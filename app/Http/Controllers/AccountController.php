<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $orders = Order::with('items')->where('user_id', $user->id)->latest()->get();
        $wishlistItems = Wishlist::with('product.category')->where('user_id', $user->id)->get();

        return view('account.dashboard', compact('user', 'orders', 'wishlistItems'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:120'],
        ]);

        Auth::user()->update($validated);

        return back()->with('success', 'Your profile details have been updated.');
    }
}
