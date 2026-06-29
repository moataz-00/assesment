<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_order_with_calculated_total(): void
    {
        $response = $this->actingAs(User::factory()->create(), 'api')
            ->postJson('/api/orders', [
                'customer_name' => 'John Buyer',
                'customer_email' => 'john@example.com',
                'status' => OrderStatus::Confirmed->value,
                'items' => [
                    ['product_name' => 'Keyboard', 'quantity' => 2, 'price' => 50],
                    ['product_name' => 'Mouse', 'quantity' => 1, 'price' => 25.5],
                ],
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.total', 125.5)
            ->assertJsonCount(2, 'data.items');
    }

    public function test_orders_can_be_filtered_by_status(): void
    {
        Order::factory()->create(['status' => OrderStatus::Pending]);
        Order::factory()->confirmed()->create();

        $response = $this->actingAs(User::factory()->create(), 'api')
            ->getJson('/api/orders?status=confirmed');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'confirmed');
    }

    public function test_order_with_payment_cannot_be_deleted(): void
    {
        $order = Order::factory()->confirmed()->create();
        Payment::factory()->create(['order_id' => $order->id]);

        $response = $this->actingAs(User::factory()->create(), 'api')
            ->deleteJson("/api/orders/{$order->id}");

        $response->assertStatus(409);
        $this->assertDatabaseHas('orders', ['id' => $order->id]);
    }
}
