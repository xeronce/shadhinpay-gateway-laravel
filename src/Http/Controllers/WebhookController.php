<?php

namespace Xeronce\ShadhinpayGateway\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Xeronce\ShadhinpayGateway\Facades\ShadhinpayGateway;
use Xeronce\ShadhinpayGateway\Events\WebhookReceived;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        $signature = $request->header('X-ShadhinPay-Signature');
        $secret = config('shadhinpay-gateway.webhook_secret');

        // Only verify signature if secret is configured
        if (!empty($secret)) {
            $isValid = ShadhinpayGateway::verifyWebhookSignature(
                $request->getContent(),
                $signature,
                $secret
            );

            if (!$isValid) {
                return response()->json(['error' => 'Invalid signature'], 400);
            }
        }

        $payload = $request->all();
        event(new WebhookReceived($payload));

        return response()->json(['received' => true]);
    }
}
