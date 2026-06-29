<?php

namespace App\Services\Payments\Gateways;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\Payments\GatewayResult;
use App\Services\Payments\PaymentGateway;

class PaypalGateway implements PaymentGateway
{
    public function process(Order $order, array $config = []): GatewayResult
    {
        return new GatewayResult(
            status: PaymentStatus::Successful,
            transactionReference: 'pp_'.$order->id.'_'.now()->timestamp,
            payload: [
                'provider' => 'paypal',
                'mode' => 'simulated',
                'client_id_present' => filled($config['client_id'] ?? null),
            ],
        );
    }
}
