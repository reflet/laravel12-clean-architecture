<?php

namespace App\Providers;

use App\Application\User\Services\UserApplicationService;
use App\Domain\User\Repositories\IUserRepository;
use App\Infrastructure\User\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class UserApplicationServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind repository interface to implementation
        $this->app->bind(
            IUserRepository::class,
            UserRepository::class
        );

        // Bind application service
        $this->app->singleton(
            UserApplicationService::class,
            function ($app) {
                return new UserApplicationService(
                    $app->make(IUserRepository::class)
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
