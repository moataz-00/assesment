<?php

namespace App\Services\Payments\Gateways;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\Payments\GatewayResult;
use App\Services\Payments\PaymentGateway;

class CreditCardGateway implements PaymentGateway
{
    public function process(Order $order, array $config = []): GatewayResult
    {
        return new GatewayResult(
            status: PaymentStatus::Successful,
            transactionReference: 'cc_'.$order->id.'_'.now()->timestamp,
            payload: [
                'provider' => 'credit_card',
                'mode' => 'simulated',
                'api_key_present' => filled($config['api_key'] ?? null),
            ],
        );
    }
}
