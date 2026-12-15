<?php

namespace App\Http\Controllers;

use App\Models\AbandonedCartReminder;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Country;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderCancellation;
use App\Models\Product;
use App\Models\PromotionalLead;
use App\Models\PromotionalPopup;
use App\Models\Refund;
use App\Models\User;
use App\Models\WhatsappLog;
use App\Models\WhatsappSetting;
use App\Models\WhatsappTemplate;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'revenue' => Order::where('status', '!=', 'Cancelled')->sum('total_amount'),
            'orders_count' => Order::count(),
            'products_count' => Product::count(),
            'customers_count' => User::where('role', 'customer')->count(),
            'whatsapp_sent' => WhatsappLog::count(),
            'pending_refunds' => Refund::whereIn('status', ['Requested', 'Approved', 'Processing'])->count(),
        ];

        $recentOrders = Order::with('items')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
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

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'gender' => ['required', 'in:men,women,unisex'],
            'price' => ['required', 'numeric', 'min:1'],
            'compare_at_price' => ['nullable', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'sku' => ['nullable', 'string', 'max:80', 'unique:products,sku'],
            'material' => ['nullable', 'string', 'max:255'],
            'dimensions' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'image_url' => ['nullable', 'string', 'max:500'],
        ]);

        $imagePath = trim((string) ($validated['image_url'] ?? ''));
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = Str::slug($validated['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $filename);
            $imagePath = '/images/products/' . $filename;
        }
        if ($imagePath === '') {
            $imagePath = '/images/products/watch-chronos.png';
        }

        $baseSlug = Str::slug($validated['name']) ?: 'zyra-piece';
        $slug = $baseSlug;
        $suffix = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        $sku = !empty($validated['sku'])
            ? strtoupper($validated['sku'])
            : 'ZY-' . strtoupper(Str::random(6));

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'sku' => $sku,
            'gender' => $validated['gender'],
            'price' => $validated['price'],
            'compare_at_price' => $validated['compare_at_price'] ?? null,
            'description' => !empty($validated['description']) ? $validated['description'] : 'Crafted in the ZYRA Atelier with signature architectural precision.',
            'material' => !empty($validated['material']) ? $validated['material'] : 'Full-grain Italian leather & brushed steel',
            'dimensions' => !empty($validated['dimensions']) ? $validated['dimensions'] : 'Atelier Standard',
            'colors' => [['name' => 'Signature', 'hex' => '#171717']],
            'image' => $imagePath,
            'gallery' => [$imagePath],
            'stock' => $validated['stock'],
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'is_best_seller' => $request->boolean('is_best_seller'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('success', "New piece '{$product->name}' added" . ($product->is_new_arrival ? ' to New Arrivals.' : ' to catalog.'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'price' => ['required', 'numeric', 'min:1'],
            'compare_at_price' => ['nullable', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $product->update($validated);

        return back()->with('success', "{$product->name} updated.");
    }

    public function deleteProduct(Product $product)
    {
        $name = $product->name;
        $product->delete();

        return back()->with('success', "'{$name}' removed from catalog.");
    }

    public function orders()
    {
        $orders = Order::with('items')->latest()->paginate(20);
        $statuses = Order::STATUSES;

        return view('admin.orders', compact('orders', 'statuses'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', Order::STATUSES)],
            'payment_status' => ['nullable', 'in:pending,paid,failed,refunded'],
            'courier_company' => ['nullable', 'string', 'max:120'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
            'tracking_url' => ['nullable', 'string', 'max:255'],
        ]);

        $oldStatus = $order->status;
        $order->update($validated);

        if ($oldStatus !== $order->status) {
            WhatsappService::sendOrderStatusUpdate($order);
        }

        return back()->with('success', "Order {$order->order_number} updated & WhatsApp notification dispatched.");
    }

    public function customers()
    {
        $customers = User::where('role', 'customer')->withCount('orders')->latest()->paginate(20);

        return view('admin.customers', compact('customers'));
    }

    public function toggleCustomerConsent(User $user)
    {
        $user->update(['whatsapp_consent' => !$user->whatsapp_consent]);

        return back()->with('success', "WhatsApp subscription updated for {$user->name}.");
    }

    // WhatsApp Settings & Templates & Logs
    public function whatsappSettings()
    {
        $settings = WhatsappSetting::current();

        return view('admin.whatsapp-settings', compact('settings'));
    }

    public function saveWhatsappSettings(Request $request)
    {
        $validated = $request->validate([
            'api_url' => ['required', 'url', 'max:255'],
            'phone_number_id' => ['nullable', 'string', 'max:120'],
            'business_account_id' => ['nullable', 'string', 'max:120'],
            'access_token' => ['nullable', 'string', 'max:1000'],
            'admin_notification_phone' => ['nullable', 'string', 'max:30'],
            'admin_notification_email' => ['nullable', 'email', 'max:180'],
            'abandoned_cart_intervals' => ['nullable', 'string', 'max:120'],
            'cancellable_statuses' => ['nullable', 'array'],
        ]);

        $intervals = collect(explode(',', (string) ($validated['abandoned_cart_intervals'] ?? '30,120,1440')))
            ->map(fn ($v) => (int) trim($v))
            ->filter(fn ($v) => $v > 0)
            ->values()
            ->all();

        $settings = WhatsappSetting::current();
        $settings->update([
            'api_url' => $validated['api_url'],
            'phone_number_id' => $validated['phone_number_id'],
            'business_account_id' => $validated['business_account_id'],
            'access_token' => $validated['access_token'] ?: $settings->access_token,
            'admin_notification_phone' => $validated['admin_notification_phone'],
            'admin_notification_email' => $validated['admin_notification_email'] ?? $settings->admin_notification_email,
            'is_enabled' => $request->boolean('is_enabled'),
            'abandoned_cart_intervals' => $intervals ?: [30, 120, 1440],
            'cancellable_statuses' => $validated['cancellable_statuses'] ?? ['Order Confirmed', 'Order Packed'],
        ]);

        return back()->with('success', 'WhatsApp API & automation settings saved.');
    }

    public function whatsappTemplates()
    {
        $templates = WhatsappTemplate::orderBy('id')->get();

        return view('admin.whatsapp-templates', compact('templates'));
    }

    public function updateWhatsappTemplate(Request $request, WhatsappTemplate $template)
    {
        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $template->update([
            'body' => $validated['body'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Template '{$template->name}' updated.");
    }

    public function whatsappLogs()
    {
        $logs = WhatsappLog::with(['user', 'order'])->latest()->paginate(25);

        return view('admin.whatsapp-logs', compact('logs'));
    }

    // Promotional Pop-ups
    public function popups()
    {
        $popups = PromotionalPopup::withCount('leads')->latest()->get();

        return view('admin.popups', compact('popups'));
    }

    public function storePopup(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'discount_percentage' => ['required', 'integer', 'min:1', 'max:95'],
            'coupon_code' => ['required', 'string', 'max:50'],
            'cta_text' => ['required', 'string', 'max:60'],
            'cta_url' => ['required', 'string', 'max:255'],
            'target_audience' => ['required', 'in:all,new,existing'],
            'frequency' => ['required', 'in:once_session,once_day,always'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $validated['coupon_code'] = strtoupper($validated['coupon_code']);
        $validated['is_active'] = $request->boolean('is_active', true);

        PromotionalPopup::create($validated);

        return back()->with('success', 'Promotional pop-up created.');
    }

    public function updatePopup(Request $request, PromotionalPopup $popup)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'discount_percentage' => ['required', 'integer', 'min:1', 'max:95'],
            'coupon_code' => ['required', 'string', 'max:50'],
            'cta_text' => ['required', 'string', 'max:60'],
            'cta_url' => ['required', 'string', 'max:255'],
            'target_audience' => ['required', 'in:all,new,existing'],
            'frequency' => ['required', 'in:once_session,once_day,always'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $validated['coupon_code'] = strtoupper($validated['coupon_code']);
        $popup->update($validated);

        return back()->with('success', "Pop-up '{$popup->title}' updated.");
    }

    public function togglePopup(PromotionalPopup $popup)
    {
        $popup->update(['is_active' => !$popup->is_active]);

        return back()->with('success', "Pop-up '{$popup->title}' status updated.");
    }

    public function deletePopup(PromotionalPopup $popup)
    {
        $popup->delete();

        return back()->with('success', 'Promotional pop-up deleted.');
    }

    // Promotional Leads
    public function promoLeads(Request $request)
    {
        $query = PromotionalLead::with(['popup', 'country'])->latest('submitted_at');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('full_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('full_phone', 'like', "%{$q}%")
                    ->orWhere('coupon_code', 'like', "%{$q}%");
            });
        }

        if ($request->filled('campaign_id')) {
            $query->where('promotional_popup_id', $request->campaign_id);
        }

        $leads = $query->paginate(25)->withQueryString();
        $campaigns = PromotionalPopup::withCount('leads')->orderBy('title')->get();
        $settings = WhatsappSetting::current();

        return view('admin.promo-leads', compact('leads', 'campaigns', 'settings'));
    }

    public function saveLeadNotificationSettings(Request $request)
    {
        $validated = $request->validate([
            'admin_notification_phone' => ['nullable', 'string', 'max:30'],
            'admin_notification_email' => ['nullable', 'email', 'max:180'],
        ]);

        $settings = WhatsappSetting::current();
        $settings->update([
            'admin_notification_phone' => $validated['admin_notification_phone'],
            'admin_notification_email' => $validated['admin_notification_email'],
        ]);

        return back()->with('success', 'Admin lead alert WhatsApp & email updated.');
    }

    public function exportPromoLeads(Request $request)
    {
        $query = PromotionalLead::latest('submitted_at');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('full_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('full_phone', 'like', "%{$q}%")
                    ->orWhere('coupon_code', 'like', "%{$q}%");
            });
        }

        if ($request->filled('campaign_id')) {
            $query->where('promotional_popup_id', $request->campaign_id);
        }

        $leads = $query->get();

        return response()->streamDownload(function () use ($leads) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'ID',
                'Full Name',
                'Email',
                'Country',
                'Mobile Number',
                'Campaign',
                'Coupon Code',
                'Discount %',
                'Admin WA Status',
                'Admin Email Status',
                'Customer WA Status',
                'Customer Email Status',
                'Submitted At',
            ]);
            foreach ($leads as $lead) {
                fputcsv($out, [
                    $lead->id,
                    $lead->full_name,
                    $lead->email ?: '',
                    $lead->country_name ?: '',
                    $lead->full_phone ?: '',
                    $lead->campaign_name,
                    $lead->coupon_code,
                    $lead->discount_percentage,
                    $lead->admin_whatsapp_status,
                    $lead->admin_email_status,
                    $lead->customer_whatsapp_status,
                    $lead->customer_email_status,
                    optional($lead->submitted_at ?? $lead->created_at)->toDateTimeString(),
                ]);
            }
            fclose($out);
        }, 'zyra-promo-leads-' . now()->format('Ymd-His') . '.csv');
    }

    // Coupons
    public function coupons()
    {
        $coupons = Coupon::latest()->get();

        return view('admin.coupons', compact('coupons'));
    }

    public function storeCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'discount_type' => ['required', 'in:percentage,fixed'],
            'discount_value' => ['required', 'numeric', 'min:1'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['min_order_amount'] = $validated['min_order_amount'] ?? 0;
        $validated['is_active'] = true;

        Coupon::create($validated);

        return back()->with('success', "Coupon {$validated['code']} created.");
    }

    public function toggleCoupon(Coupon $coupon)
    {
        $coupon->update(['is_active' => !$coupon->is_active]);

        return back()->with('success', "Coupon {$coupon->code} updated.");
    }

    public function deleteCoupon(Coupon $coupon)
    {
        $coupon->delete();

        return back()->with('success', 'Coupon deleted.');
    }

    // Abandoned Carts
    public function abandonedCarts()
    {
        $carts = CartItem::with(['product', 'user'])
            ->whereNotNull('user_id')
            ->get()
            ->groupBy('user_id');

        $reminders = AbandonedCartReminder::latest()->take(20)->get();
        $settings = WhatsappSetting::current();

        return view('admin.abandoned-carts', compact('carts', 'reminders', 'settings'));
    }

    public function runAbandonedReminders()
    {
        Artisan::call('zyra:abandoned-cart-reminders');

        return back()->with('success', trim(Artisan::output()) ?: 'Abandoned cart reminder job executed.');
    }

    // Countries & Phone Codes
    public function countries()
    {
        $countries = Country::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.countries', compact('countries'));
    }

    public function storeCountry(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'iso_code' => ['required', 'string', 'max:5', 'unique:countries,iso_code'],
            'flag' => ['required', 'string', 'max:16'],
            'dial_code' => ['required', 'string', 'max:10'],
            'phone_min_length' => ['required', 'integer', 'min:4', 'max:15'],
            'phone_max_length' => ['required', 'integer', 'min:4', 'max:18'],
        ]);

        $validated['iso_code'] = strtoupper($validated['iso_code']);
        $validated['is_active'] = true;
        $validated['sort_order'] = Country::count() + 1;

        Country::create($validated);

        return back()->with('success', "Country {$validated['name']} added.");
    }

    public function toggleCountry(Country $country)
    {
        $country->update(['is_active' => !$country->is_active]);

        return back()->with('success', "{$country->name} status updated.");
    }

    // Cancellations & Refunds
    public function cancellations()
    {
        $cancellations = OrderCancellation::with(['order', 'item', 'user'])->latest()->paginate(20);

        return view('admin.cancellations', compact('cancellations'));
    }

    public function updateCancellation(Request $request, OrderCancellation $cancellation)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:submitted,approved,rejected'],
        ]);

        $cancellation->update(['status' => $validated['status']]);

        return back()->with('success', 'Cancellation request updated.');
    }

    public function refunds()
    {
        $refunds = Refund::with(['order', 'user'])->latest()->paginate(20);
        $statuses = Refund::STATUSES;

        return view('admin.refunds', compact('refunds', 'statuses'));
    }

    public function updateRefund(Request $request, Refund $refund)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', Refund::STATUSES)],
            'transaction_id' => ['nullable', 'string', 'max:120'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['status'] === 'Completed' && empty($validated['transaction_id']) && !$refund->transaction_id) {
            $validated['transaction_id'] = 'RFND-' . strtoupper(Str::random(10));
        }
        if ($validated['status'] === 'Completed') {
            $validated['processed_at'] = now();
            $refund->order?->update(['status' => 'Refund Processed', 'payment_status' => 'refunded']);
        }

        $refund->update($validated);

        if (in_array($refund->status, ['Approved', 'Completed'], true) && $refund->order) {
            $phone = ($refund->order->phone_country_code ?? '+1') . $refund->order->customer_phone;
            WhatsappService::queueMessage(
                phone: $phone,
                eventType: 'refund_update',
                variables: [
                    'order_number' => $refund->order->order_number,
                    'refund_status' => $refund->status,
                    'refund_amount' => '$' . number_format((float) $refund->refund_amount, 2),
                    'transaction_id' => $refund->transaction_id ?? 'Pending',
                ],
                userId: $refund->user_id,
                orderId: $refund->order_id
            );
        }

        return back()->with('success', "Refund #{$refund->id} updated to {$refund->status}.");
    }

    public function emailPreview()
    {
        $order = Order::with('items')->latest()->first();

        return view('emails.order-confirmation', compact('order'));
    }
}
