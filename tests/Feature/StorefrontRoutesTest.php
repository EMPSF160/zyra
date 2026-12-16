<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_storefront_routes_return_ok(): void
    {
        $product = Product::firstOrFail();

        $routes = [
            '/',
            '/shop',
            '/collections/men',
            '/collections/women',
            '/collections/unisex',
            '/category/watches',
            '/search?q=watch',
            '/product/' . $product->slug,
            '/cart',
            '/wishlist',
            '/track-order',
            '/track-order?order_number=ZYRA-2027-1001',
            '/login',
            '/register',
            '/api/products/' . $product->id,
            '/api/delivery-check?postal_code=10022',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    public function test_customer_and_admin_dashboards_render_for_authorized_users(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $this->actingAs($customer)->get('/account')->assertStatus(200);
        $this->actingAs($customer)->get('/admin')->assertRedirect('/login');

        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/products')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/orders')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/customers')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/email-preview')->assertStatus(200);
    }

    public function test_cart_wishlist_and_checkout_flow(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $product = Product::firstOrFail();

        $this->actingAs($customer)->postJson('/wishlist/toggle', ['product_id' => $product->id])
            ->assertStatus(200)
            ->assertJson(['added' => true]);

        $this->actingAs($customer)->postJson('/cart/add', ['product_id' => $product->id, 'quantity' => 1])
            ->assertStatus(200)
            ->assertJson(['cart_count' => 1]);

        $this->actingAs($customer)->get('/checkout')->assertStatus(200);

        $response = $this->actingAs($customer)->post('/checkout', [
            'customer_name' => 'Test Client',
            'customer_email' => 'client@zyra-luxury.com',
            'customer_phone' => '+1 212 555 0199',
            'shipping_address' => '100 Madison Ave',
            'city' => 'New York',
            'postal_code' => '10016',
            'country' => 'United States',
            'payment_method' => 'card',
        ]);

        $response->assertRedirect();
    }
}
