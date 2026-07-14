<?php

namespace Xeronce\ShadhinpayGateway\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array pay(array $params)
 * @method static array verify(string $paymentId)
 * @method static array refund(string $paymentId, array $params)
 * @method static bool verifyWebhookSignature(string $body, ?string $header, string $secret, int $tolerance = 300)
 */
class ShadhinpayGateway extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'shadhinpay-gateway';
    }
}
