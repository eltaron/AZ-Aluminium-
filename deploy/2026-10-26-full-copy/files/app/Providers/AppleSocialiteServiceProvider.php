<?php

namespace App\Providers;

use App\Support\Socialite\AppleProvider;
use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Facades\Socialite;

class AppleSocialiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Socialite::extend('apple', function () {
            $config = config('services.apple');

            $provider = new AppleProvider(
                app('request'),
                $config['client_id'] ?? null,
                $config['client_secret'] ?? null,
                $config['redirect'] ?? null,
                $config['guzzle'] ?? []
            );

            return $provider->setConfig($config);
        });
    }
}
