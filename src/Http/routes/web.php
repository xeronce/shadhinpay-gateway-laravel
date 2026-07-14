<?php

use Illuminate\Support\Facades\Route;
use Xeronce\ShadhinpayGateway\Http\Controllers\PaymentController;
use Xeronce\ShadhinpayGateway\Http\Controllers\ShadhinpayGatewayController;
use Xeronce\ShadhinpayGateway\Http\Controllers\WebhookController;

Route::prefix('shadhinpay-gateway')->group(function () {

    Route::get('/', [ShadhinpayGatewayController::class, 'connectionStatus']);
    Route::post('/pay', [PaymentController::class, 'create']);
    Route::get('/verify/{trxId}', [PaymentController::class, 'verify']);

    // Webhook endpoint
    Route::post('/webhook', [WebhookController::class, 'handle']);

});
