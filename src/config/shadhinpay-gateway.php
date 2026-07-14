<?php

return [

    /*
    |--------------------------------------------------------------------------
    | ShadhinpayGateway API Credentials
    |--------------------------------------------------------------------------
    */
    'client_id'      => env('SHADHINPAY_GATEWAY_CLIENT_ID', ''),
    'business_id'    => env('SHADHINPAY_GATEWAY_BUSINESS_ID', ''),
    'api_key'        => env('SHADHINPAY_GATEWAY_API_KEY', ''),
    'webhook_secret' => env('SHADHINPAY_GATEWAY_WEBHOOK_SECRET', ''),

    /*
    |--------------------------------------------------------------------------
    | ShadhinpayGateway API Base URL
    |--------------------------------------------------------------------------
    */
    'base_url' => env('SHADHINPAY_GATEWAY_BASE_URL', 'https://request.shadhinpay.com'),

];
