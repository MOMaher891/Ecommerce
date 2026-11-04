<?php

namespace Tests\Feature;

use App\Filament\Resources\OrderResource\Pages\EditOrder;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_switch_route_updates_session(): void
    {
        $response = $this->get(route('language.switch', 'en'));

        $response->assertSessionHas('locale', 'en');

        $responseAr = $this->get(route('language.switch', 'ar'));

        $responseAr->assertSessionHas('locale', 'ar');
    }

    public function test_admin_defaults_to_arabic_with_cairo_font(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin_test@gmail.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('كتالوج المتجر');
        $response->assertSee('المنتجات');
        $response->assertSee('Cairo');
    }

    public function test_admin_switches_to_english_cleanly(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin_test2@gmail.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Shop Catalog');
        $response->assertSee('Products');
    }

    public function test_product_create_page_renders_with_file_upload_in_arabic(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin_test3@gmail.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get('/admin/products/create');

        $response->assertStatus(200);
        $response->assertSee('معرض صور المنتج');
        $response->assertSee('إضافة منتج');
    }

    public function test_admin_dashboard_renders_live_ecommerce_widgets_without_dummy_docs(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin_dash@gmail.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('حركة المبيعات والإيرادات اليومية');
        $response->assertSee('توزيع حالات الطلبات');
        $response->assertSee('أحدث طلبات المتجر');
        $response->assertDontSee('Filament v3');
        $response->assertDontSee('User Documentation');
    }

    public function test_order_edit_page_populates_customer_and_address_snapshot(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin_orders@gmail.com',
            'role' => 'admin',
        ]);

        $customer = User::factory()->create([
            'name' => 'Kareem Tarek',
            'email' => 'kareem@gmail.com',
            'phone' => '01011112222',
        ]);

        $order = Order::create([
            'order_number' => '#ORD-2026-K9999',
            'user_id' => $customer->id,
            'status' => Order::STATUS_CONFIRMED,
            'subtotal' => 450.00,
            'discount_amount' => 0.00,
            'shipping_fee' => 0.00,
            'total' => 450.00,
            'payment_method' => 'Cash on Delivery',
            'payment_status' => 'Pending',
        ]);

        OrderAddress::create([
            'order_id' => $order->id,
            'recipient_name' => 'Kareem Tarek',
            'phone_number' => '01011112222',
            'governorate' => 'الإسكندرية',
            'city' => 'سموحة',
            'street_address' => 'شارع فوزي معاذ',
            'building_number' => '10',
            'floor_apartment' => '5',
            'notes' => 'يرجى الاتصال قبل الوصول',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get("/admin/orders/{$order->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('Kareem Tarek');
        $response->assertSee('kareem@gmail.com');
        $response->assertSee('01011112222');

        Livewire::actingAs($admin)
            ->test(EditOrder::class, [
                'record' => $order->id,
            ])
            ->assertFormSet([
                'user_name' => 'Kareem Tarek',
                'user_email' => 'kareem@gmail.com',
                'user_phone' => '01011112222',
                'recipient_name' => 'Kareem Tarek',
                'delivery_phone' => '01011112222',
                'governorate' => 'الإسكندرية',
                'city' => 'سموحة',
            ]);
    }
}
