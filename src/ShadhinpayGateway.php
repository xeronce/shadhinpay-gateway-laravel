<?php

namespace Xeronce\ShadhinpayGateway;

use Illuminate\Support\Facades\Http;
use Xeronce\ShadhinpayGateway\Exceptions\ShadhinpayGatewayException;

class ShadhinpayGateway
{
    /**
     * @var string
     */
    protected $baseUrl;

    /**
     * @var string
     */
    protected $clientId;

    /**
     * @var string
     */
    protected $businessId;

    /**
     * @var string
     */
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl    = rtrim(config('shadhinpay-gateway.base_url', 'https://request.shadhinpay.com'), '/');
        $this->clientId   = (string) config('shadhinpay-gateway.client_id', '');
        $this->businessId = (string) config('shadhinpay-gateway.business_id', '');
        $this->apiKey     = (string) config('shadhinpay-gateway.api_key', '');
    }

    /**
     * Helper to prepare HTTP client with authentication headers
     *
     * @return \Illuminate\Http\Client\PendingRequest
     */
    protected function client(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::timeout(30)->withHeaders([
            'Client-Id'   => $this->clientId,
            'Business-Id' => $this->businessId,
            'X-Api-Key'   => $this->apiKey,
            'Accept'      => 'application/json',
        ]);
    }

    /**
     * Handle HTTP response and throw exception on error
     *
     * @param \Illuminate\Http\Client\Response $response
     * @return array
     * @throws ShadhinpayGatewayException
     */
    protected function handleResponse(\Illuminate\Http\Client\Response $response): array
    {
        if ($response->failed()) {
            throw new ShadhinpayGatewayException(
                'ShadhinpayGateway API Error: ' . $response->body(),
                $response->status()
            );
        }

        return $response->json();
    }

    /**
     * Create a payment
     *
     * @param array $params
     * @return array
     */
    public function pay(array $params, ?string $idempotencyKey = null): array
    {
        $idempotencyKey = $idempotencyKey 
            ?? $params['idempotency_key'] 
            ?? $params['X-Idempotency-Key'] 
            ?? (string) \Illuminate\Support\Str::uuid();

        unset($params['idempotency_key'], $params['X-Idempotency-Key']);

        $response = $this->client()
            ->withHeaders(['X-Idempotency-Key' => $idempotencyKey])
            ->post($this->baseUrl . '/api/v1/payment/create', $params);

        return $this->handleResponse($response);
    }

    /**
     * Verify payment status
     *
     * @param string $paymentId
     * @return array
     */
    public function verify(string $paymentId): array
    {
        $response = $this->client()->get($this->baseUrl . "/api/v1/payment/{$paymentId}");

        return $this->handleResponse($response);
    }

    /**
     * Request a refund for a payment
     *
     * @param string $paymentId
     * @param array $params
     * @return array
     */
    public function refund(string $paymentId, array $params, ?string $idempotencyKey = null): array
    {
        $idempotencyKey = $idempotencyKey 
            ?? $params['idempotency_key'] 
            ?? $params['X-Idempotency-Key'] 
            ?? (string) \Illuminate\Support\Str::uuid();

        unset($params['idempotency_key'], $params['X-Idempotency-Key']);

        $response = $this->client()
            ->withHeaders(['X-Idempotency-Key' => $idempotencyKey])
            ->post($this->baseUrl . "/api/v1/payment/{$paymentId}/refund/create", $params);

        return $this->handleResponse($response);
    }

    /**
     * Verify webhook signature (HMAC-SHA256)
     *
     * @param string $body Raw HTTP request body content
     * @param string $header The X-ShadhinPay-Signature header value
     * @param string $secret Webhook signing secret
     * @param int $tolerance Timestamp tolerance in seconds (default 300)
     * @return bool
     */
    public function verifyWebhookSignature(?string $body, ?string $header, ?string $secret, int $tolerance = 300): bool
    {
        if (empty($header) || empty($secret)) {
            return false;
        }

        $parts = explode(',', $header);
        $timestamp = null;
        $signatures = [];

        foreach ($parts as $part) {
            $kv = explode('=', $part, 2);
            if (count($kv) !== 2) {
                continue;
            }

            $key = trim($kv[0]);
            $val = trim($kv[1]);

            if ($key === 't') {
                $timestamp = (int) $val;
            } elseif ($key === 'v1') {
                $signatures[] = $val;
            }
        }

        if (null === $timestamp || empty($signatures)) {
            return false;
        }

        // Replay protection
        if (abs(time() - $timestamp) > $tolerance) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp . '.' . $body, $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }
}
