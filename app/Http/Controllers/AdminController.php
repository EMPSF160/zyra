<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'revenue' => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
            'orders_count' => Order::count(),
            'products_count' => Product::count(),
            'customers_count' => User::where('role', 'customer')->count(),
        ];

        $recentOrders = Order::with('items')->latest()->take(8)->get();
        $lowStockProducts = Product::with('category')->where('stock', '<=', 15)->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }

    public function products(Request $request)
    {
        $query = Product::with('category');
        if ($request->filled('q')) {
            $term = $request->q;
            $query->where('name', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%");
        }

        $products = $query->latest()->paginate(20)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products', compact('products', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'price' => ['required', 'numeric', 'min:1'],
            'compare_at_price' => ['nullable', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product->update($validated);

        return back()->with('success', "{$product->name} updated.");
    }

    public function orders()
    {
        $orders = Order::with('items')->latest()->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', "Order {$order->order_number} marked as {$validated['status']}.");
    }

    public function customers()
    {
        $customers = User::where('role', 'customer')->withCount('orders')->latest()->paginate(20);

        return view('admin.customers', compact('customers'));
    }

    public function emailPreview()
    {
        $order = Order::with('items')->latest()->first();

        return view('emails.order-confirmation', compact('order'));
    }
}
