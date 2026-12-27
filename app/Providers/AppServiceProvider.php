<?php

namespace App\Providers;

use App\Repositories\Contracts\ApplicationRepositoryInterface;
use App\Repositories\Contracts\CompanyRepositoryInterface;
use App\Repositories\Eloquent\EloquentApplicationRepository;
use App\Repositories\Eloquent\EloquentCompanyRepository;
use App\Services\ApplicationStatusService;
use App\Services\Contracts\ApplicationStatusServiceInterface;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            applicationRepositoryInterface::class,
            EloquentApplicationRepository::class,
        );

        $this->app->bind(
            CompanyRepositoryInterface::class,
            EloquentCompanyRepository::class,
        );
        $this->app->bind(
            ApplicationStatusServiceInterface::class,
            ApplicationStatusService::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
