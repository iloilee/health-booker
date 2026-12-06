<?php

namespace App\Providers;

use App\Mail\AnubisMailHubTransport;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        TrustProxies::at(['127.0.0.1', '172.16.0.0/12']);

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Mail::extend('anubis_mail_hub', function (array $config) {
            return new AnubisMailHubTransport(
                (string) ($config['endpoint'] ?? 'https://mail-api.anubis.id.vn'),
                (string) ($config['api_key'] ?? ''),
                (string) ($config['app'] ?? 'healthbooker')
            );
        });
    }
}
