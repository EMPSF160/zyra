<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PromoLeadController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/newsletter', [HomeController::class, 'subscribe'])->name('newsletter.subscribe');
Route::post('/promo-lead', [PromoLeadController::class, 'store'])->name('promo.lead.store');

// Shop & Collections
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/collections/{gender}', [ShopController::class, 'collection'])->name('collections.show');
Route::get('/category/{slug}', [ShopController::class, 'category'])->name('category.show');
Route::get('/search', [ShopController::class, 'search'])->name('shop.search');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('product.show');

// Interactive Storefront APIs
Route::get('/api/products/{product}', [ShopController::class, 'quickView'])->name('api.product.quickview');
Route::get('/api/delivery-check', [ShopController::class, 'checkDelivery'])->name('api.delivery.check');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

// Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

// Checkout & Order Tracking
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.coupon');
Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.place');
Route::get('/order-confirmation/{orderNumber}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');
Route::get('/track-order', [CheckoutController::class, 'track'])->name('orders.track');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Customer Dashboard & Order Details / Cancellations / Refunds
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::post('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::get('/orders/{order}', [AccountController::class, 'showOrder'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [AccountController::class, 'cancelOrder'])->name('orders.cancel');
});

// Admin Dashboard & Advanced Modules
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::patch('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::patch('/customers/{user}/consent', [AdminController::class, 'toggleCustomerConsent'])->name('customers.consent');

    // WhatsApp API, Templates & Logs
    Route::get('/whatsapp/settings', [AdminController::class, 'whatsappSettings'])->name('whatsapp.settings');
    Route::post('/whatsapp/settings', [AdminController::class, 'saveWhatsappSettings'])->name('whatsapp.settings.save');
    Route::get('/whatsapp/templates', [AdminController::class, 'whatsappTemplates'])->name('whatsapp.templates');
    Route::patch('/whatsapp/templates/{template}', [AdminController::class, 'updateWhatsappTemplate'])->name('whatsapp.templates.update');
    Route::get('/whatsapp/logs', [AdminController::class, 'whatsappLogs'])->name('whatsapp.logs');

    // Promotional Pop-ups, Leads & Coupons
    Route::get('/popups', [AdminController::class, 'popups'])->name('popups');
    Route::post('/popups', [AdminController::class, 'storePopup'])->name('popups.store');
    Route::patch('/popups/{popup}', [AdminController::class, 'updatePopup'])->name('popups.update');
    Route::patch('/popups/{popup}/toggle', [AdminController::class, 'togglePopup'])->name('popups.toggle');
    Route::delete('/popups/{popup}', [AdminController::class, 'deletePopup'])->name('popups.delete');

    Route::get('/promo-leads', [AdminController::class, 'promoLeads'])->name('promo.leads');
    Route::post('/promo-leads/settings', [AdminController::class, 'saveLeadNotificationSettings'])->name('promo.leads.settings');
    Route::get('/promo-leads/export', [AdminController::class, 'exportPromoLeads'])->name('promo.leads.export');

    Route::get('/coupons', [AdminController::class, 'coupons'])->name('coupons');
    Route::post('/coupons', [AdminController::class, 'storeCoupon'])->name('coupons.store');
    Route::patch('/coupons/{coupon}/toggle', [AdminController::class, 'toggleCoupon'])->name('coupons.toggle');
    Route::delete('/coupons/{coupon}', [AdminController::class, 'deleteCoupon'])->name('coupons.delete');

    // Abandoned Carts & Countries
    Route::get('/abandoned-carts', [AdminController::class, 'abandonedCarts'])->name('abandoned.carts');
    Route::post('/abandoned-carts/run', [AdminController::class, 'runAbandonedReminders'])->name('abandoned.run');

    Route::get('/countries', [AdminController::class, 'countries'])->name('countries');
    Route::post('/countries', [AdminController::class, 'storeCountry'])->name('countries.store');
    Route::patch('/countries/{country}/toggle', [AdminController::class, 'toggleCountry'])->name('countries.toggle');

    // Cancellations & Refunds
    Route::get('/cancellations', [AdminController::class, 'cancellations'])->name('cancellations');
    Route::patch('/cancellations/{cancellation}', [AdminController::class, 'updateCancellation'])->name('cancellations.update');
    Route::get('/refunds', [AdminController::class, 'refunds'])->name('refunds');
    Route::patch('/refunds/{refund}', [AdminController::class, 'updateRefund'])->name('refunds.update');

    Route::get('/email-preview', [AdminController::class, 'emailPreview'])->name('email.preview');
});
