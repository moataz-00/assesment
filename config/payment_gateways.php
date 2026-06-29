<?php

use App\Services\Payments\Gateways\BankTransferGateway;
use App\Services\Payments\Gateways\CreditCardGateway;
use App\Services\Payments\Gateways\PaypalGateway;

return [
    'default' => 'credit_card',
    'gateways' => [
        'credit_card' => [
            'driver' => CreditCardGateway::class,
            'api_key' => env('PAYMENT_CREDIT_CARD_API_KEY'),
            'secret' => env('PAYMENT_CREDIT_CARD_SECRET'),
        ],
        'paypal' => [
            'driver' => PaypalGateway::class,
            'client_id' => env('PAYMENT_PAYPAL_CLIENT_ID'),
            'secret' => env('PAYMENT_PAYPAL_SECRET'),
        ],
        'bank_transfer' => [
            'driver' => BankTransferGateway::class,
            'reference_prefix' => env('PAYMENT_BANK_TRANSFER_REFERENCE_PREFIX', 'BT'),
        ],
    ],
];
