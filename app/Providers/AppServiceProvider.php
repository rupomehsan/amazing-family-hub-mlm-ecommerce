<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        // Force HTTPS only in production environment and when explicitly enabled
        if (app()->environment('production') && env('FORCE_HTTPS', true)) {
            URL::forceScheme('https');
        }
        
        // Ensure HTTP is used in local development
        if (app()->environment('local')) {
            URL::forceScheme('http');
        }

        Paginator::useBootstrap();
        
    }
}
