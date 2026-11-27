<?php

return [
    App\Providers\AppServiceProvider::class,
    Modules\CustomerModule\Providers\CustomerModuleServiceProvider::class,
    Modules\CatalogModule\Providers\CatalogModuleServiceProvider::class,
    Modules\OrderModule\Providers\OrderModuleServiceProvider::class,
];
