<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Order;
use App\Models\OrderCancellation;
use App\Models\OrderItem;
use App\Models\Refund;
use App\Models\WhatsappSetting;
use App\Models\Wishlist;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $orders = Order::with(['items', 'refunds'])->where('user_id', $user->id)->latest()->get();
        $wishlistItems = Wishlist::with('product.category')->where('user_id', $user->id)->get();

        return view('account.dashboard', compact('user', 'orders', 'wishlistItems'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone_country_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:120'],
        ]);

        $validated['whatsapp_consent'] = $request->boolean('whatsapp_consent');

        if (empty($validated['phone_country_code']) && !empty($validated['country'])) {
            $matchedCountry = Country::whereRaw('LOWER(name) = ?', [strtolower(trim($validated['country']))])->first();
            if ($matchedCountry) {
                $validated['phone_country_code'] = $matchedCountry->dial_code;
            }
        }

        Auth::user()->update($validated);

        return back()->with('success', 'Your profile & WhatsApp preferences have been updated.');
    }

    public function showOrder(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);
        $order->load(['items', 'cancellations', 'refunds']);
        $settings = WhatsappSetting::current();
        $cancellableStatuses = $settings->cancellable_statuses ?: ['Order Confirmed', 'Order Packed'];
        $canCancel = in_array($order->status, $cancellableStatuses, true);

        return view('account.order-show', compact('order', 'canCancel'));
    }

    public function cancelOrder(Request $request, Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        $settings = WhatsappSetting::current();
        $cancellableStatuses = $settings->cancellable_statuses ?: ['Order Confirmed', 'Order Packed'];
        if (!in_array($order->status, $cancellableStatuses, true)) {
            return back()->with('error', "Orders in '{$order->status}' status are no longer eligible for cancellation.");
        }

        $validated = $request->validate([
            'scope' => ['required', 'in:item,order'],
            'order_item_id' => ['nullable', 'exists:order_items,id'],
            'reason' => ['required', 'string', 'max:255'],
            'comments' => ['nullable', 'string', 'max:500'],
            'payout_details' => ['nullable', 'string', 'max:500'],
        ]);

        $refundAmount = 0.0;
        $scopeLabel = 'Entire Order';

        if ($validated['scope'] === 'item') {
            $item = OrderItem::where('order_id', $order->id)
                ->where('id', $validated['order_item_id'])
                ->where('status', 'active')
                ->firstOrFail();

            $item->update(['status' => 'cancelled', 'cancelled_at' => now()]);
            $refundAmount = (float) $item->total;
            $scopeLabel = $item->product_name;

            $remainingActive = $order->items()->where('status', 'active')->count();
            if ($remainingActive === 0) {
                $order->update(['status' => 'Cancelled']);
            }
        } else {
            $activeItems = $order->items()->where('status', 'active')->get();
            $refundAmount = (float) $activeItems->sum('total');
            $order->items()->where('status', 'active')->update(['status' => 'cancelled', 'cancelled_at' => now()]);
            $order->update(['status' => 'Cancelled']);
        }

        $cancellation = OrderCancellation::create([
            'order_id' => $order->id,
            'order_item_id' => $validated['scope'] === 'item' ? $validated['order_item_id'] : null,
            'user_id' => Auth::id(),
            'scope' => $validated['scope'],
            'reason' => $validated['reason'],
            'comments' => $validated['comments'] ?? null,
            'status' => 'submitted',
            'refund_amount' => $refundAmount,
        ]);

        $isPrepaid = $order->payment_method !== 'cod' && $order->payment_status === 'paid';
        Refund::create([
            'order_id' => $order->id,
            'order_cancellation_id' => $cancellation->id,
            'user_id' => Auth::id(),
            'payment_method' => $order->payment_method,
            'refund_amount' => $refundAmount,
            'status' => $isPrepaid ? 'Processing' : 'Requested',
            'transaction_id' => $isPrepaid ? 'RFND-' . strtoupper(Str::random(10)) : null,
            'payout_details' => $validated['payout_details'] ?? ($isPrepaid ? 'Original payment gateway (' . strtoupper($order->payment_method) . ')' : null),
        ]);

        $customerPhone = ($order->phone_country_code ?? '+1') . $order->customer_phone;
        WhatsappService::queueMessage(
            phone: $customerPhone,
            eventType: 'cancellation',
            variables: [
                'order_number' => $order->order_number,
                'scope' => $scopeLabel,
                'reason' => $validated['reason'],
            ],
            userId: Auth::id(),
            orderId: $order->id
        );

        WhatsappService::sendAdminAlert(
            subject: "ZYRA Order Cancellation — #{$order->order_number}",
            title: "Cancellation Submitted (#{$order->order_number})",
            eventType: 'cancellation_admin_alert',
            body: "Order: #{$order->order_number}\nCustomer: {$order->customer_name} ({$order->customer_email})\nScope: {$scopeLabel}\nReason: {$validated['reason']}\nComments: " . ($validated['comments'] ?: 'None'),
            dedupKey: "cancel_admin_{$order->id}_" . time()
        );

        return back()->with('success', 'Cancellation submitted and refund request initiated.');
    }
}
