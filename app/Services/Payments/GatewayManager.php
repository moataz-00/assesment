<?php

namespace App\Services\Payments;

use InvalidArgumentException;

class GatewayManager
{
    public function __construct(private readonly array $gateways)
    {
    }

    public function driver(string $method): PaymentGateway
    {
        $gateway = $this->gateways[$method] ?? null;

        if (! $gateway || ! isset($gateway['driver'])) {
            throw new InvalidArgumentException("Payment gateway [{$method}] is not configured.");
        }

        $driver = app($gateway['driver']);

        if (! $driver instanceof PaymentGateway) {
            throw new InvalidArgumentException("Payment gateway [{$method}] must implement PaymentGateway.");
        }

        return $driver;
    }

    public function config(string $method): array
    {
        $gateway = $this->gateways[$method] ?? [];
        unset($gateway['driver']);

        return $gateway;
    }
}
