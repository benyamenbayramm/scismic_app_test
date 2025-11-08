<?php

namespace App\Providers;

use App\Http\Repositories\Contracts\PostingRepositoryInterface;
use App\Http\Repositories\PostingRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PostingRepositoryInterface::class, PostingRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
