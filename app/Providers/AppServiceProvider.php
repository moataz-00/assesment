<?php

namespace App\Providers;

use App\Services\Payments\GatewayManager;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(GatewayManager::class, function (): GatewayManager {
            return new GatewayManager(config('payment_gateways.gateways', []));
        });
    }
}
