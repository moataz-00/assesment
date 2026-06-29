<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name'     => 'Demo User',
            'email'    => 'demo@example.com',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name'     => 'Admin Tester',
            'email'    => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $products = [
            ['name' => 'Mechanical Keyboard',     'price' => 120.00],
            ['name' => 'Wireless Mouse',           'price' => 45.99],
            ['name' => '4K Monitor',               'price' => 399.00],
            ['name' => 'USB-C Hub',                'price' => 59.99],
            ['name' => 'Laptop Stand',             'price' => 35.00],
            ['name' => 'Webcam HD',                'price' => 89.00],
            ['name' => 'Noise-Cancelling Headset', 'price' => 175.00],
            ['name' => 'External SSD 1TB',         'price' => 110.00],
            ['name' => 'HDMI Cable 2m',            'price' => 12.50],
            ['name' => 'Desk Lamp LED',            'price' => 29.99],
        ];

        $methods = ['credit_card', 'paypal', 'bank_transfer'];

        for ($i = 0; $i < 5; $i++) {
            $this->makeOrder($products, OrderStatus::Pending);
        }

        for ($i = 0; $i < 8; $i++) {
            $method = $methods[$i % 3];
            $order  = $this->makeOrder($products, OrderStatus::Confirmed);

            Payment::create([
                'payment_id'       => (string) Str::uuid(),
                'order_id'         => $order->id,
                'status'           => $method === 'bank_transfer' ? PaymentStatus::Pending : PaymentStatus::Successful,
                'method'           => $method,
                'amount'           => $order->total,
                'gateway_response' => [
                    'transaction_reference' => strtoupper($method[0]).'_'.$order->id.'_'.Str::random(8),
                    'provider'              => $method,
                ],
            ]);
        }

        for ($i = 0; $i < 3; $i++) {
            $this->makeOrder($products, OrderStatus::Confirmed);
        }

        for ($i = 0; $i < 3; $i++) {
            $this->makeOrder($products, OrderStatus::Cancelled);
        }
    }

    private function makeOrder(array $products, OrderStatus $status): Order
    {
        $items = $this->randomItems($products);
        $total = collect($items)->sum(fn ($r) => $r['price'] * $r['quantity']);

        $order = Order::create([
            'customer_name'  => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => fake()->numerify('+201#########'),
            'status'         => $status,
            'total'          => $total,
        ]);

        foreach ($items as $item) {
            OrderItem::create(['order_id' => $order->id] + $item);
        }

        return $order;
    }

    private function randomItems(array $products): array
    {
        $count  = rand(1, 4);
        $offset = rand(0, count($products) - $count);
        $picked = array_slice($products, $offset, $count);

        return array_map(function ($p) {
            $qty = rand(1, 3);
            return [
                'product_name' => $p['name'],
                'quantity'     => $qty,
                'price'        => $p['price'],
                'line_total'   => $p['price'] * $qty,
            ];
        }, $picked);
    }
}
