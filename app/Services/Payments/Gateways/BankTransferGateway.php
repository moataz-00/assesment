<?php

namespace App\Services\Payments\Gateways;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\Payments\GatewayResult;
use App\Services\Payments\PaymentGateway;

class BankTransferGateway implements PaymentGateway
{
    public function process(Order $order, array $config = []): GatewayResult
    {
        $prefix = $config['reference_prefix'] ?? 'BT';

        return new GatewayResult(
            status: PaymentStatus::Pending,
            transactionReference: $prefix.'-'.$order->id.'-'.now()->timestamp,
            payload: [
                'provider' => 'bank_transfer',
                'instructions' => 'Awaiting bank settlement.',
            ],
        );
    }
}
