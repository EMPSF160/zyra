<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        $pageTitle = 'All Collections';
        $pageSubtitle = 'Curated everyday luxury crafted from Italian leather, brushed steel, and mulberry silk.';

        if ($request->filled('gender') && in_array($request->gender, ['men', 'women', 'unisex'], true)) {
            $query->where('gender', $request->gender);
            $pageTitle = ucfirst($request->gender) . "'s Collection";
        }

        if ($request->filled('category')) {
            $cat = Category::where('slug', $request->category)->first();
            if ($cat) {
                $query->where('category_id', $cat->id);
                $pageTitle = $cat->name;
                $pageSubtitle = $cat->description;
            }
        }

        if ($request->filled('filter') && $request->filter === 'new') {
            $query->where('is_new_arrival', true);
            $pageTitle = 'New Arrivals';
            $pageSubtitle = 'The latest sculptural silhouettes and seasonal editions from the ZYRA Atelier.';
        }

        if ($request->filled('filter') && $request->filter === 'bestsellers') {
            $query->where('is_best_seller', true);
            $pageTitle = 'Best Sellers';
            $pageSubtitle = 'Most-coveted pieces defining modern everyday luxury.';
        }

        $defaultSort = $request->filter === 'new' ? 'newest' : 'featured';
        $this->applySorting($query, $request->get('sort', $defaultSort));

        $products = $query->paginate(16)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('shop.index', compact('products', 'categories', 'pageTitle', 'pageSubtitle'));
    }

    public function collection(Request $request, string $gender)
    {
        if (!in_array($gender, ['men', 'women', 'unisex'], true)) {
            abort(404);
        }

        $query = Product::with('category')->where('gender', $gender);
        $defaultSort = $request->filter === 'new' ? 'newest' : 'featured';
        $this->applySorting($query, $request->get('sort', $defaultSort));

        $products = $query->paginate(16)->withQueryString();
        $categories = Category::where('gender', $gender)->orderBy('sort_order')->get();
        $pageTitle = ucfirst($gender) . ' Collection';
        $pageSubtitle = match ($gender) {
            'men' => 'Architectural timepieces, full-grain leather carryalls, and refined everyday essentials.',
            'women' => 'Sculptural handbags, silk twill scarves, and champagne-gold accents.',
            default => 'Genderless eyewear, minimalist tech cases, and modern objects of permanence.',
        };

        return view('shop.index', compact('products', 'categories', 'pageTitle', 'pageSubtitle', 'gender'));
    }

    public function category(Request $request, string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $query = Product::with('category')->where('category_id', $category->id);
        $defaultSort = $request->filter === 'new' ? 'newest' : 'featured';
        $this->applySorting($query, $request->get('sort', $defaultSort));

        $products = $query->paginate(16)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();
        $pageTitle = $category->name;
        $pageSubtitle = $category->description;

        return view('shop.index', compact('products', 'categories', 'pageTitle', 'pageSubtitle', 'category'));
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->get('q', ''));
        $query = Product::with('category');

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%")
                  ->orWhere('material', 'like', "%{$term}%")
                  ->orWhere('sku', 'like', "%{$term}%")
                  ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$term}%"));
            });
        }

        $defaultSort = $request->filter === 'new' ? 'newest' : 'featured';
        $this->applySorting($query, $request->get('sort', $defaultSort));
        $products = $query->paginate(16)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();
        $pageTitle = $term !== '' ? "Search: \"{$term}\"" : 'Search Atelier';
        $pageSubtitle = $products->total() . ' ' . ($products->total() === 1 ? 'piece' : 'pieces') . ' found.';

        return view('shop.index', compact('products', 'categories', 'pageTitle', 'pageSubtitle', 'term'));
    }

    public function show(string $slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }

    public function quickView(Product $product)
    {
        $product->load('category');

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'category' => $product->category?->name ?? 'Accessories',
            'price' => (float) $product->price,
            'compare_at_price' => $product->compare_at_price ? (float) $product->compare_at_price : null,
            'discount' => $product->discount_percentage,
            'description' => $product->description,
            'material' => $product->material,
            'dimensions' => $product->dimensions,
            'colors' => $product->colors ?? [],
            'image' => $product->image,
            'gallery' => $product->gallery ?? [$product->image],
            'stock' => $product->stock,
            'url' => route('product.show', $product->slug),
        ]);
    }

    public function checkDelivery(Request $request)
    {
        $postal = preg_replace('/[^A-Za-z0-9\- ]/', '', (string) $request->get('postal_code', ''));
        if (strlen($postal) < 3) {
            return response()->json([
                'available' => false,
                'message' => 'Please enter a valid postal or ZIP code.',
            ], 422);
        }

        $expressDate = now()->addDays(2)->format('D, M j');
        $standardDate = now()->addDays(4)->format('D, M j');

        return response()->json([
            'available' => true,
            'message' => "Complimentary Express Courier to {$postal} by {$expressDate} · Standard by {$standardDate}.",
        ]);
    }

    private function applySorting($query, string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest' => $query->orderByDesc('is_new_arrival')->orderByDesc('id'),
            default => $query->orderByDesc('is_featured')->orderByDesc('is_best_seller')->orderBy('id'),
        };
    }
}
