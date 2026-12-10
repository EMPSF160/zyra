<?php

namespace App\Console\Commands;

use App\Models\AbandonedCartReminder;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\User;
use App\Models\WhatsappSetting;
use App\Services\WhatsappService;
use Illuminate\Console\Command;

class SendAbandonedCartReminders extends Command
{
    protected $signature = 'zyra:abandoned-cart-reminders';
    protected $description = 'Send scheduled WhatsApp reminders for abandoned shopping carts';

    public function handle(): int
    {
        $settings = WhatsappSetting::current();
        $intervals = $settings->abandoned_cart_intervals ?: [30, 120, 1440];
        sort($intervals);

        $userCarts = CartItem::with('product')
            ->whereNotNull('user_id')
            ->get()
            ->groupBy('user_id');

        $sentCount = 0;

        foreach ($userCarts as $userId => $items) {
            $user = User::find($userId);
            if (!$user || !$user->whatsapp_consent || !$user->phone) {
                continue;
            }

            $latestCartTime = $items->max('updated_at');
            if (!$latestCartTime) {
                continue;
            }

            // Skip if user already placed an order after their latest cart update
            $hasRecentOrder = Order::where('user_id', $userId)
                ->where('created_at', '>=', $latestCartTime)
                ->exists();
            if ($hasRecentOrder) {
                continue;
            }

            $minutesSinceUpdate = (int) $latestCartTime->diffInMinutes(now());
            $itemsSummary = $items->map(fn ($i) => ($i->product?->name ?? 'Piece') . " x{$i->quantity}")->implode(', ');
            $phone = ($user->phone_country_code ?? '+1') . $user->phone;

            foreach ($intervals as $interval) {
                if ($minutesSinceUpdate < (int) $interval) {
                    continue;
                }

                $alreadySent = AbandonedCartReminder::where('user_id', $userId)
                    ->where('interval_minutes', (int) $interval)
                    ->where('sent_at', '>=', $latestCartTime)
                    ->exists();

                if ($alreadySent) {
                    continue;
                }

                WhatsappService::queueMessage(
                    phone: $phone,
                    eventType: 'abandoned_cart',
                    variables: [
                        'name' => $user->name,
                        'items' => $itemsSummary,
                        'checkout_url' => route('checkout.index'),
                    ],
                    userId: $user->id,
                    dedupKey: "abandoned_{$user->id}_{$interval}_" . $latestCartTime->timestamp
                );

                AbandonedCartReminder::create([
                    'user_id' => $user->id,
                    'phone' => $phone,
                    'interval_minutes' => (int) $interval,
                    'sent_at' => now(),
                ]);

                $sentCount++;
            }
        }

        $this->info("Dispatched {$sentCount} abandoned cart reminder(s).");

        return self::SUCCESS;
    }
}
