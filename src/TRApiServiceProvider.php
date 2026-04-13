<?php

declare(strict_types=1);

namespace TRApi;

use Illuminate\Support\ServiceProvider;

class TRApiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/trapi.php', 'trapi');

        $this->app->singleton(TRApiClient::class, function ($app) {
            $cfg = $app['config']['trapi'];

            return new TRApiClient(
                rapidApiKey: $cfg['rapid_api_key'] ?? null,
                rapidApiHost: $cfg['rapid_api_host'] ?? null,
                proxySecret: $cfg['proxy_secret'] ?? null,
                baseUrl: $cfg['base_url'] ?? null,
                timeout: (float) ($cfg['timeout'] ?? 30),
            );
        });

        $this->app->alias(TRApiClient::class, 'trapi');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/trapi.php' => config_path('trapi.php'),
            ], 'trapi-config');
        }
    }
}
