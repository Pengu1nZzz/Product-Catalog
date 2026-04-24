<?php

namespace App\Providers;

use App\Models\Category\Contracts\ICategoryDatabaseRepository;
use App\Models\Category\Repositories\CategoryDatabaseDatabaseRepository;
use App\Models\Product\Contracts\IProductDatabaseRepository;
use App\Models\Product\Repositories\ProductDatabaseDatabaseRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ICategoryDatabaseRepository::class, CategoryDatabaseDatabaseRepository::class);
        $this->app->bind(IProductDatabaseRepository::class, ProductDatabaseDatabaseRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
