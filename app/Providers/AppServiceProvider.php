<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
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
        $this->app->booted(function () {
            // Ensure our custom Filament logo view overrides the package's (run after Filament registers)
            View::prependNamespace('filament-panels', resource_path('views/vendor/filament-panels'));
        });
    }
}
