<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'payment_id' => (string) Str::uuid(),
            'order_id' => Order::factory()->confirmed(),
            'status' => PaymentStatus::Successful,
            'method' => 'credit_card',
            'amount' => 100,
            'gateway_response' => ['transaction_reference' => 'test-reference'],
        ];
    }
}
