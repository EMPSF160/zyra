<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Coupon;
use App\Models\PromotionalLead;
use App\Models\PromotionalPopup;
use App\Services\WhatsappService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromoLeadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'promotional_popup_id' => ['required', 'integer', 'exists:promotional_popups,id'],
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['nullable', 'email', 'max:180', 'required_without:mobile_number'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'mobile_number' => ['nullable', 'string', 'max:30', 'required_without:email'],
            'consent_given' => ['accepted'],
        ], [
            'full_name.required' => 'Please enter your full name.',
            'email.required_without' => 'Please provide either an email address or a mobile number.',
            'mobile_number.required_without' => 'Please provide either a mobile number or an email address.',
            'consent_given.accepted' => 'Please agree to receive your promotional offer and privacy terms.',
        ]);

        $popup = PromotionalPopup::findOrFail($validated['promotional_popup_id']);
        $country = !empty($validated['country_id'])
            ? Country::find($validated['country_id'])
            : Country::where('is_active', true)->orderBy('sort_order')->first();

        $rawMobile = trim((string) ($validated['mobile_number'] ?? ''));
        $digitsOnly = preg_replace('/\D+/', '', $rawMobile);
        $dialCode = $country ? $country->dial_code : '+1';
        $fullPhone = null;

        if ($rawMobile !== '') {
            $minLen = $country ? (int) $country->phone_min_length : 7;
            $maxLen = $country ? (int) $country->phone_max_length : 15;
            if (strlen($digitsOnly) < $minLen || strlen($digitsOnly) > $maxLen) {
                return response()->json([
                    'message' => "Please enter a valid mobile number ({$minLen}–{$maxLen} digits for " . ($country?->name ?? 'selected country') . ').',
                    'errors' => [
                        'mobile_number' => ["Mobile number must be {$minLen}–{$maxLen} digits."],
                    ],
                ], 422);
            }
            $fullPhone = $dialCode . $digitsOnly;
        }

        $email = !empty($validated['email']) ? strtolower(trim($validated['email'])) : null;
        $couponCode = strtoupper(trim($popup->coupon_code));

        // Ensure the promotional coupon exists and is usable at checkout
        Coupon::firstOrCreate(
            ['code' => $couponCode],
            [
                'discount_type' => 'percentage',
                'discount_value' => $popup->discount_percentage,
                'min_order_amount' => 0,
                'starts_at' => $popup->starts_at,
                'expires_at' => $popup->expires_at,
                'is_active' => true,
            ]
        );

        $dedupKey = 'popup_' . $popup->id . '_' . sha1(($email ?? '') . '|' . ($fullPhone ?? ''));
        $existing = PromotionalLead::where('dedup_key', $dedupKey)->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'already_submitted' => true,
                'message' => 'Congratulations! Your exclusive offer is ready.',
                'coupon_code' => $existing->coupon_code,
                'discount_percentage' => $existing->discount_percentage,
                'cta_url' => $popup->cta_url ?: '/shop',
            ]);
        }

        $lead = PromotionalLead::create([
            'promotional_popup_id' => $popup->id,
            'campaign_name' => $popup->title,
            'full_name' => trim($validated['full_name']),
            'email' => $email,
            'country_id' => $country?->id,
            'country_name' => $country?->name,
            'country_iso' => $country?->iso_code,
            'phone_country_code' => $fullPhone ? $dialCode : null,
            'mobile_number' => $digitsOnly !== '' ? $digitsOnly : null,
            'full_phone' => $fullPhone,
            'coupon_code' => $couponCode,
            'discount_percentage' => $popup->discount_percentage,
            'consent_given' => true,
            'dedup_key' => $dedupKey,
            'submitted_at' => now(),
        ]);

        WhatsappService::sendPromotionalLeadNotifications($lead);

        return response()->json([
            'success' => true,
            'already_submitted' => false,
            'message' => 'Congratulations! Your exclusive offer is ready.',
            'coupon_code' => $lead->coupon_code,
            'discount_percentage' => $lead->discount_percentage,
            'cta_url' => $popup->cta_url ?: '/shop',
        ]);
    }
}
