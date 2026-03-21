<?php

namespace App\Providers;

use App\Models\Request;
use App\Repositories\ApplicationRepositoryInterface;

use App\Repositories\ApplicationRepository;
use App\Repositories\Contract\ApplicationRepositoryContract;
use App\Repositories\Contract\RequestRepositoryContract;
use App\Repositories\Contract\UserRepositoryContract;
use Illuminate\Support\ServiceProvider;


use App\Repositories\UserRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ApplicationRepositoryContract::class,
            ApplicationRepository::class
        );
        // $this->app->bind(
        //     RequestRepositoryContract::class:
        //     RequestRepository::class
        // );

        $this->app->bind(
        UserRepositoryContract::class,
        UserRepository::class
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
