<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Contracts\WorkshopServiceInterface::class,
            \App\Services\WorkshopService::class
        );

        $this->app->bind(
            \App\Contracts\EnrollmentServiceInterface::class,
            \App\Services\EnrollmentService::class
        );

        $this->app->bind(
            \App\Contracts\StatsServiceInterface::class,
            \App\Services\StatsService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
