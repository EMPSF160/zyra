<?php

namespace App\Providers;

use App\Services\StorefrontService;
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
                $view->with([
                    'cartCount' => StorefrontService::getCartCount(),
                    'wishlistIds' => StorefrontService::getWishlistProductIds(),
                    'megaMenu' => StorefrontService::getMegaMenuCategories(),
                ]);
            } catch (\Throwable) {
                $view->with([
                    'cartCount' => 0,
                    'wishlistIds' => [],
                    'megaMenu' => ['men' => collect(), 'women' => collect(), 'unisex' => collect(), 'all' => collect()],
                ]);
            }
        });
    }
}
