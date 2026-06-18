<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (class_exists(\HasinHayder\Tyro\Providers\TyroServiceProvider::class)) {
            app()->register(\HasinHayder\Tyro\Providers\TyroServiceProvider::class);
            app()->register(\HasinHayder\TyroLogin\Providers\TyroLoginServiceProvider::class);
            app()->register(\HasinHayder\TyroDashboard\Providers\TyroDashboardServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
