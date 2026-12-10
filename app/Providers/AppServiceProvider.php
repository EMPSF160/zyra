<?php

namespace App\Providers;

use App\Models\Country;
use App\Models\PromotionalPopup;
use App\Services\StorefrontService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                $now = now();
                $isExistingCustomer = Auth::check() && Auth::user()->orders()->exists();
                $audiences = $isExistingCustomer ? ['all', 'existing'] : ['all', 'new'];

                $activePopup = PromotionalPopup::where('is_active', true)
                    ->whereIn('target_audience', $audiences)
                    ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
                    ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now))
                    ->latest()
                    ->first();

                $popupCountries = Country::where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get();

                $view->with([
                    'cartCount' => StorefrontService::getCartCount(),
                    'wishlistIds' => StorefrontService::getWishlistProductIds(),
                    'megaMenu' => StorefrontService::getMegaMenuCategories(),
                    'activePopup' => $activePopup,
                    'popupCountries' => $popupCountries,
                ]);
            } catch (\Throwable) {
                $view->with([
                    'cartCount' => 0,
                    'wishlistIds' => [],
                    'megaMenu' => ['men' => collect(), 'women' => collect(), 'unisex' => collect(), 'all' => collect()],
                    'activePopup' => null,
                    'popupCountries' => collect(),
                ]);
            }
        });
    }
}
