<?php

namespace Xeronce\ShadhinpayGateway;

use Illuminate\Support\ServiceProvider;

class ShadhinpayGatewayServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Load routes
        $this->loadRoutesFrom(__DIR__.'/Http/routes/web.php');

        // Load views
        $this->loadViewsFrom(__DIR__.'/resources/views', 'shadhinpay-gateway');

        // Publish config
        $this->publishes([
            __DIR__.'/config/shadhinpay-gateway.php' => config_path('shadhinpay-gateway.php'),
        ], 'shadhinpay-gateway-config');
    }

    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/config/shadhinpay-gateway.php',
            'shadhinpay-gateway'
        );

        // Bind the service class
        $this->app->singleton('shadhinpay-gateway', function () {
            return new ShadhinpayGateway();
        });
    }
}
