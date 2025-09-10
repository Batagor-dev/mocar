<?php

namespace Admin\Role\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Admin\Role\Interfaces\RoleServiceInterface;
use Admin\Role\Services\RoleService;
use Admin\Role\Interfaces\RoleRepositoryInterface;
use Admin\Role\Repositories\RoleRepository;
use Admin\Role\Policies\RolePolicy;

class RoleServiceProvider extends ServiceProvider
{
    /**
     * Nama modul
     */
    protected string $moduleName = 'Role';

    /**
     * Nama modul lower case
     */
    protected string $moduleNameLower = 'role';

    /**
     * Register services
     */
    public function register(): void
    {
        // Register RouteServiceProvider
        $this->app->register(RouteServiceProvider::class);

        // Bind Interface -> Implementation
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(RoleServiceInterface::class, RoleService::class);
    }

    /**
     * Boot services
     */
    public function boot(): void
    {
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(base_path("Modules/Admin/Role/Database/Migrations"));

        Gate::define('role.view'    , [RolePolicy::class, 'view']);
        Gate::define('role.create'  , [RolePolicy::class, 'create']);
        Gate::define('role.update'  , [RolePolicy::class, 'update']);
        Gate::define('role.delete'  , [RolePolicy::class, 'delete']);
        Gate::define('role.permission'  , [RolePolicy::class, 'permission']);
    }

    /**
     * Register config
     */
    protected function registerConfig(): void
    {
        $configPath = base_path("Modules/Admin/Role/Config/config.php");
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
        $sourcePath = base_path("Modules/Admin/Role/Resources/views");

        $this->loadViewsFrom(array_merge([$viewPath], [$sourcePath]), $this->moduleNameLower);

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['views', "{$this->moduleNameLower}-module-views"]);
    }
}
