<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('sort_order')->get();
        $newArrivals = Product::with('category')
            ->where('is_new_arrival', true)
            ->take(8)
            ->get();

        $bestSellers = Product::with('category')
            ->where('is_best_seller', true)
            ->take(10)
            ->get();

        $heroProduct = Product::with('category')
            ->where('is_featured', true)
            ->first() ?? Product::first();

        $menHighlight = Category::where('gender', 'men')->orderBy('sort_order')->take(2)->get();
        $womenHighlight = Category::where('gender', 'women')->orderBy('sort_order')->take(2)->get();
        $unisexHighlight = Category::where('gender', 'unisex')->orderBy('sort_order')->take(2)->get();

        return view('home', compact(
            'categories',
            'newArrivals',
            'bestSellers',
            'heroProduct',
            'menHighlight',
            'womenHighlight',
            'unisexHighlight'
        ));
    }

    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        NewsletterSubscriber::firstOrCreate(['email' => strtolower($validated['email'])]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Welcome to the ZYRA Atelier. Your invitation is confirmed.']);
        }

        return back()->with('success', 'Welcome to the ZYRA Atelier. Your invitation is confirmed.');
    }
}
