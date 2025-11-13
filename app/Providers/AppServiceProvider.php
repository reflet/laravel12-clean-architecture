<?php

namespace App\Providers;

use App\Application\Services\UserApplicationService;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Infrastructure\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind repository interface to implementation
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        // Bind application service
        $this->app->singleton(
            UserApplicationService::class,
            function ($app) {
                return new UserApplicationService(
                    $app->make(UserRepositoryInterface::class)
                );
            }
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
