<?php

namespace Xeronce\ShadhinpayGateway\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Xeronce\ShadhinpayGateway\Facades\ShadhinpayGateway;

class PaymentController extends Controller
{
    public function create(Request $request): array
    {
        return ShadhinpayGateway::pay($request->all());
    }

    public function verify($trxId): array
    {
        return ShadhinpayGateway::verify($trxId);
    }
}
