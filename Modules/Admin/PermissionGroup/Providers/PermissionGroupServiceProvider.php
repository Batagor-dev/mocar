<?php

namespace Admin\PermissionGroup\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Admin\PermissionGroup\Interfaces\PermissionGroupServiceInterface;
use Admin\PermissionGroup\Services\PermissionGroupService;
use Admin\PermissionGroup\Interfaces\PermissionGroupRepositoryInterface;
use Admin\PermissionGroup\Repositories\PermissionGroupRepository;
use Admin\PermissionGroup\Policies\PermissionGroupPolicy;

class PermissionGroupServiceProvider extends ServiceProvider
{
    /**
     * Nama modul
     */
    protected string $moduleName = 'PermissionGroup';

    /**
     * Nama modul lower case
     */
    protected string $moduleNameLower = 'permissiongroup';

    /**
     * Register services
     */
    public function register(): void
    {
        // Register RouteServiceProvider
        $this->app->register(RouteServiceProvider::class);

        // Bind Interface -> Implementation
        $this->app->bind(PermissionGroupRepositoryInterface::class, PermissionGroupRepository::class);
        $this->app->bind(PermissionGroupServiceInterface::class, PermissionGroupService::class);
    }

    /**
     * Boot services
     */
    public function boot(): void
    {
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(base_path("Modules/Admin/PermissionGroup/Database/Migrations"));

        Gate::define('permission-group.view'    , [PermissionGroupPolicy::class, 'view']);
        Gate::define('permission-group.create'  , [PermissionGroupPolicy::class, 'create']);
        Gate::define('permission-group.update'  , [PermissionGroupPolicy::class, 'update']);
        Gate::define('permission-group.delete'  , [PermissionGroupPolicy::class, 'delete']);
    }

    /**
     * Register config
     */
    protected function registerConfig(): void
    {
        $configPath = base_path("Modules/Admin/PermissionGroup/Config/config.php");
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
        $sourcePath = base_path("Modules/Admin/PermissionGroup/Resources/views");

        $this->loadViewsFrom(array_merge([$viewPath], [$sourcePath]), $this->moduleNameLower);

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['views', "{$this->moduleNameLower}-module-views"]);
    }
}
