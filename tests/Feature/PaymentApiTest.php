<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_can_only_be_processed_for_confirmed_order(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Pending]);

        $response = $this->actingAs(User::factory()->create(), 'api')
            ->postJson('/api/payments', [
                'order_id' => $order->id,
                'method' => 'credit_card',
            ]);

        $response->assertStatus(422);
    }

    public function test_payment_processing_uses_configured_gateway(): void
    {
        $order = Order::factory()->confirmed()->create(['total' => 150]);

        $response = $this->actingAs(User::factory()->create(), 'api')
            ->postJson('/api/payments', [
                'order_id' => $order->id,
                'method' => 'paypal',
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.status', 'successful')
            ->assertJsonPath('data.method', 'paypal')
            ->assertJsonPath('data.amount', 150);
    }
}
