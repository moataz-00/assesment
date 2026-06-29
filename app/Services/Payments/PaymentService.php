<?php

namespace App\Services\Payments;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(private readonly GatewayManager $gateways)
    {
    }

    public function process(Order $order, string $method): Payment
    {
        if ($order->status !== OrderStatus::Confirmed) {
            throw new HttpResponseException(response()->json([
                'message' => 'Payments can only be processed for confirmed orders.',
            ], 422));
        }

        return DB::transaction(function () use ($order, $method): Payment {
            $result = $this->gateways->driver($method)->process(
                $order,
                $this->gateways->config($method)
            );

            return Payment::query()->create([
                'payment_id' => (string) Str::uuid(),
                'order_id' => $order->id,
                'status' => $result->status,
                'method' => $method,
                'amount' => $order->total,
                'gateway_response' => [
                    'transaction_reference' => $result->transactionReference,
                    ...$result->payload,
                ],
            ]);
        });
    }
}
