<?php

namespace Reusable\PhoneChecker;

use Illuminate\Support\ServiceProvider;

class PhoneCheckerServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/phone-checker.php' => config_path('phone-checker.php'),
            ], 'phone-checker-config');
        }
    }

    /**
     * Register the application services.
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/phone-checker.php', 'phone-checker'
        );

        $this->app->singleton('phone-checker', function () {
            return new PhoneChecker();
        });
    }
}
