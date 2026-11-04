<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Discount;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Notifications\OrderConfirmationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CheckoutApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_customer_cannot_checkout(): void
    {
        $unverifiedUser = User::create([
            'name' => 'Unverified Customer',
            'email' => 'unverified@gmail.com',
            'password' => bcrypt('SecurePass123!'),
            'role' => 'customer',
            'email_verified_at' => null,
        ]);

        $response = $this->actingAs($unverifiedUser, 'sanctum')->postJson('/api/v1/orders/checkout', [
            'payment_method' => 'Cash on Delivery',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('status', false)
            ->assertJsonPath('errors.requires_verification', true);
    }

    public function test_verified_customer_checkout_flow_with_coupon_and_stock_deduction(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Verified Customer',
            'email' => 'client@gmail.com',
            'password' => bcrypt('SecurePass123!'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $category = Category::create(['name' => 'Suits', 'slug' => 'suits']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Cashmere Blazer',
            'slug' => 'cashmere-blazer',
            'sku' => 'CB-999',
            'price' => 300.00,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color_name' => 'Charcoal',
            'sku' => 'CB-999-M-CHA',
            'stock_quantity' => 5,
            'additional_price' => 0.00,
        ]);

        // Add to cart
        $cartItem = CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        // Create coupon
        Discount::create([
            'code' => 'VIBE20',
            'type' => 'percentage',
            'value' => 20.00,
            'min_cart_value' => 100.00,
            'is_active' => true,
        ]);

        // Preview Checkout
        $preview = $this->actingAs($user, 'sanctum')->postJson('/api/v1/checkout/preview', [
            'coupon_code' => 'VIBE20',
        ]);

        $preview->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.subtotal', 600)
            ->assertJsonPath('data.discount_amount', 120);

        // Process Checkout
        $checkout = $this->actingAs($user, 'sanctum')->postJson('/api/v1/orders/checkout', [
            'new_address' => [
                'recipient_name' => 'Verified Customer',
                'phone_number' => '01012345678',
                'governorate' => 'Cairo',
                'city' => 'Zamalek',
                'street_address' => '10 Nile Corniche',
                'building_number' => '5',
                'floor_apartment' => 'Fl 2',
            ],
            'coupon_code' => 'VIBE20',
            'payment_method' => 'Cash on Delivery',
        ]);

        $checkout->assertStatus(201)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.discount_amount', 120)
            ->assertJsonPath('data.total', 480);

        $orderNumber = $checkout->json('data.order_number');
        $this->assertStringStartsWith('#ORD-', $orderNumber);

        // Stock deduction check
        $this->assertEquals(8, $product->fresh()->stock_quantity);
        $this->assertEquals(3, $variant->fresh()->stock_quantity);

        // Cart emptied
        $this->assertEquals(0, CartItem::where('user_id', $user->id)->count());

        // Order & Address created
        $order = Order::where('order_number', $orderNumber)->first();
        $this->assertNotNull($order);
        $this->assertEquals(1, $order->items()->count());
        $this->assertEquals('Zamalek', $order->address?->city);

        Notification::assertSentTo($user, OrderConfirmationNotification::class);
    }
}
