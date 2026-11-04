<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_checkout_prefills_name_and_saves_address_for_next_order(): void
    {
        $user = User::factory()->create([
            'name' => 'Mohamed Maher',
            'email' => 'momaher@gmail.com',
            'phone' => '01113050566',
            'email_verified_at' => now(),
        ]);

        $category = Category::create(['name' => 'Suits', 'slug' => 'suits']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Wool Blazer',
            'slug' => 'wool-blazer',
            'sku' => 'WB-101',
            'price' => 500.00,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        // 1. First checkout visit: fields pre-filled with user account name and phone
        $response = $this->actingAs($user)->get(route('checkout.index'));
        $response->assertStatus(200);
        $response->assertSee('Mohamed Maher');
        $response->assertSee('01113050566');

        // 2. Submit order with address details
        $orderData = [
            'recipient_name' => 'Mohamed Maher',
            'phone_number' => '01113050566',
            'governorate' => 'القاهرة',
            'city' => 'شبرا',
            'street_address' => 'شارع شبرا الرئيسي',
            'building_number' => '12',
            'floor_apartment' => '4',
            'delivery_notes' => 'الاتصال قبل التوصيل',
            'save_address' => '1',
            'payment_method' => 'Cash on Delivery',
        ];

        $postResponse = $this->actingAs($user)->post(route('checkout.process'), $orderData);
        $postResponse->assertRedirect();

        // 3. Address saved in database for future orders
        $this->assertDatabaseHas('addresses', [
            'user_id' => $user->id,
            'recipient_name' => 'Mohamed Maher',
            'phone_number' => '01113050566',
            'governorate' => 'القاهرة',
            'city' => 'شبرا',
            'building_number' => '12',
            'floor_apartment' => '4',
            'is_default' => 1,
        ]);

        $savedAddress = Address::where('user_id', $user->id)->first();
        $this->assertNotNull($savedAddress);

        // 4. Second checkout visit: the saved address data is pre-filled automatically
        CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $secondVisit = $this->actingAs($user)->get(route('checkout.index'));
        $secondVisit->assertStatus(200);
        $secondVisit->assertSee('شارع شبرا الرئيسي');
        $secondVisit->assertSee('عناوين الشحن المحفوظة بحسابك');

        // 5. Customer can freely edit their address during the second checkout
        $editOrderData = [
            'address_id' => (string) $savedAddress->id,
            'recipient_name' => 'Mohamed Maher Updated',
            'phone_number' => '01113050566',
            'governorate' => 'القاهرة',
            'city' => 'شبرا',
            'street_address' => 'شارع شبرا - بجوار محطة المترو',
            'building_number' => '14',
            'floor_apartment' => '6',
            'delivery_notes' => 'ملاحظات معدلة',
            'save_address' => '1',
            'payment_method' => 'Cash on Delivery',
        ];

        $secondPostResponse = $this->actingAs($user)->post(route('checkout.process'), $editOrderData);
        $secondPostResponse->assertRedirect();

        // 6. The address was updated in the user's saved addresses
        $this->assertDatabaseHas('addresses', [
            'id' => $savedAddress->id,
            'recipient_name' => 'Mohamed Maher Updated',
            'building_number' => '14',
            'floor_apartment' => '6',
            'street_address' => 'شارع شبرا - بجوار محطة المترو',
        ]);
    }
}
