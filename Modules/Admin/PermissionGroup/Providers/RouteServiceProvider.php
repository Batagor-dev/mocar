<?php

namespace Admin\PermissionGroup\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Namespace untuk controller modul
     */
    protected $moduleNamespace = 'Admin\PermissionGroup\Http\Controllers';

    /**
     * Boot the route service provider.
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Map all routes for the module.
     */
    public function map(): void
    {
        $this->mapApiRoutes();
        $this->mapWebRoutes();
    }

    /**
     * Map API routes.
     */
    protected function mapApiRoutes(): void
    {
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->moduleNamespace)
            ->group(base_path('Modules/Admin/PermissionGroup/Routes/api.php'));
    }

    /**
     * Map Web routes.
     */
    protected function mapWebRoutes(): void
    {
        Route::middleware('web')
            ->namespace($this->moduleNamespace)
            ->group(base_path('Modules/Admin/PermissionGroup/Routes/web.php'));
    }
}
