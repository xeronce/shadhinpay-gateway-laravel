<?php

namespace Xeronce\ShadhinpayGateway\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Xeronce\ShadhinpayGateway\Facades\ShadhinpayGateway;

class ShadhinpayGatewayController extends Controller
{
    public function connectionStatus()
    {
        return view('shadhinpay-gateway::connection');
    }
}
