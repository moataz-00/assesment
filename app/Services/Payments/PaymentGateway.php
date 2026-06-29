<?php

namespace App\Services\Payments;

use App\Models\Order;

interface PaymentGateway
{
    public function process(Order $order, array $config = []): GatewayResult;
}
