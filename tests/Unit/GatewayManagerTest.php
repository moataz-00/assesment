<?php

namespace Tests\Unit;

use App\Services\Payments\GatewayManager;
use App\Services\Payments\Gateways\CreditCardGateway;
use InvalidArgumentException;
use Tests\TestCase;

class GatewayManagerTest extends TestCase
{
    public function test_resolves_configured_gateway(): void
    {
        $manager = new GatewayManager([
            'credit_card' => ['driver' => CreditCardGateway::class],
        ]);

        $this->assertInstanceOf(CreditCardGateway::class, $manager->driver('credit_card'));
    }

    public function test_unknown_gateway_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new GatewayManager([]))->driver('missing');
    }
}
