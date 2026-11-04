<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderProgressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_confirmation_page_reflects_actual_delivered_status(): void
    {
        $user = User::factory()->create(['email' => 'client@gmail.com']);
        $address = Address::create([
            'user_id' => $user->id,
            'recipient_name' => 'Mohamed Maher',
            'phone_number' => '01012345678',
            'governorate' => 'Cairo',
            'city' => 'Shubra',
            'street_address' => 'Abdella Way',
        ]);

        $order = Order::create([
            'order_number' => '#ORD-2026-TEST1',
            'user_id' => $user->id,
            'status' => Order::STATUS_DELIVERED,
            'subtotal' => 240.00,
            'discount_amount' => 0.00,
            'shipping_fee' => 0.00,
            'total' => 240.00,
            'payment_method' => 'Cash on Delivery',
            'payment_status' => 'Paid',
        ]);

        $response = $this->actingAs($user)->get(route('checkout.confirmation', $order->order_number));

        $response->assertStatus(200);
        $response->assertSee(__('Doorstep Delivery'));
        $response->assertSee('bg-emerald-600');
    }

    public function test_order_confirmation_page_reflects_confirmed_status(): void
    {
        $user = User::factory()->create(['email' => 'client2@gmail.com']);
        $order = Order::create([
            'order_number' => '#ORD-2026-TEST2',
            'user_id' => $user->id,
            'status' => Order::STATUS_CONFIRMED,
            'subtotal' => 500.00,
            'discount_amount' => 0.00,
            'shipping_fee' => 0.00,
            'total' => 500.00,
            'payment_method' => 'Cash on Delivery',
            'payment_status' => 'Pending',
        ]);

        $response = $this->actingAs($user)->get(route('checkout.confirmation', $order->order_number));

        $response->assertStatus(200);
        $response->assertSee(__('Confirmed'));
        $response->assertDontSee('bg-emerald-600');
    }
}
