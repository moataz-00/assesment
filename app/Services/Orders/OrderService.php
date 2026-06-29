<?php

namespace App\Services\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function create(array $data): Order
    {
        return DB::transaction(function () use ($data): Order {
            $order = Order::query()->create([
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'] ?? null,
                'status' => $data['status'] ?? OrderStatus::Pending->value,
                'total' => $this->calculateTotal($data['items']),
            ]);

            $this->replaceItems($order, $data['items']);

            return $order->load('items');
        });
    }

    public function update(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data): Order {
            $order->fill(Arr::only($data, [
                'customer_name',
                'customer_email',
                'customer_phone',
                'status',
            ]));

            if (array_key_exists('items', $data)) {
                $order->total = $this->calculateTotal($data['items']);
            }

            $order->save();

            if (array_key_exists('items', $data)) {
                $this->replaceItems($order, $data['items']);
            }

            return $order->load('items', 'payments');
        });
    }

    private function replaceItems(Order $order, array $items): void
    {
        $order->items()->delete();

        foreach ($items as $item) {
            $order->items()->create([
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'line_total' => $item['quantity'] * $item['price'],
            ]);
        }
    }

    private function calculateTotal(array $items): float
    {
        return array_reduce(
            $items,
            fn (float $total, array $item): float => $total + ($item['quantity'] * $item['price']),
            0.0
        );
    }
}
