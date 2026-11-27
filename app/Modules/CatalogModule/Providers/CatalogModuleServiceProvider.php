<?php

namespace Modules\CatalogModule\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\CatalogModule\Services\ProductService;
use Modules\Shared\Contracts\ProductServiceInterface;

class CatalogModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProductServiceInterface::class, ProductService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Migrations');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }
}
