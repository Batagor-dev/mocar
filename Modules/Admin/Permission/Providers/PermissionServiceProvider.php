<?php

namespace Admin\Permission\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Admin\Permission\Interfaces\PermissionServiceInterface;
use Admin\Permission\Services\PermissionService;
use Admin\Permission\Interfaces\PermissionRepositoryInterface;
use Admin\Permission\Repositories\PermissionRepository;
use Admin\Permission\Policies\PermissionPolicy;

class PermissionServiceProvider extends ServiceProvider
{
    /**
     * Nama modul
     */
    protected string $moduleName = 'Permission';

    /**
     * Nama modul lower case
     */
    protected string $moduleNameLower = 'permission';

    /**
     * Register services
     */
    public function register(): void
    {
        // Register RouteServiceProvider
        $this->app->register(RouteServiceProvider::class);

        // Bind Interface -> Implementation
        $this->app->bind(PermissionRepositoryInterface::class, PermissionRepository::class);
        $this->app->bind(PermissionServiceInterface::class, PermissionService::class);
    }

    /**
     * Boot services
     */
    public function boot(): void
    {
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(base_path("Modules/Admin/Permission/Database/Migrations"));

        Gate::define('permission.view'    , [PermissionPolicy::class, 'view']);
        Gate::define('permission.create'  , [PermissionPolicy::class, 'create']);
        Gate::define('permission.update'  , [PermissionPolicy::class, 'update']);
        Gate::define('permission.delete'  , [PermissionPolicy::class, 'delete']);
    }

    /**
     * Register config
     */
    protected function registerConfig(): void
    {
        $configPath = base_path("Modules/Admin/Permission/Config/config.php");
        $this->mergeConfigFrom($configPath, $this->moduleNameLower);

        $this->publishes([
            $configPath => config_path("{$this->moduleNameLower}.php"),
        ], 'config');
    }

    /**
     * Register views
     */
    protected function registerViews(): void
    {
        $viewPath = resource_path("views/modules/{$this->moduleNameLower}");
        $sourcePath = base_path("Modules/Admin/Permission/Resources/views");

        $this->loadViewsFrom(array_merge([$viewPath], [$sourcePath]), $this->moduleNameLower);

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['views', "{$this->moduleNameLower}-module-views"]);
    }
}
