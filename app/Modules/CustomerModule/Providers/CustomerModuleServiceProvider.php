<?php
 
namespace Modules\CustomerModule\Providers;
 
use Illuminate\Support\ServiceProvider;
 
class CustomerModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Migrations');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }
}
 
