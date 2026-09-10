<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use RuntimeException;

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
        if (app()->isProduction()) {
        throw new RuntimeException(
            'Destructive database operations are disabled in production.'
        );
}
      \Illuminate\Pagination\Paginator::useBootstrap();
    }
}
