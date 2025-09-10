<?php

namespace Admin\MenuGroup\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Admin\MenuGroup\Interfaces\MenuGroupServiceInterface;
use Admin\MenuGroup\Services\MenuGroupService;
use Admin\MenuGroup\Interfaces\MenuGroupRepositoryInterface;
use Admin\MenuGroup\Repositories\MenuGroupRepository;
use Admin\MenuGroup\Policies\MenuGroupPolicy;

class MenuGroupServiceProvider extends ServiceProvider
{
    /**
     * Nama modul
     */
    protected string $moduleName = 'MenuGroup';

    /**
     * Nama modul lower case
     */
    protected string $moduleNameLower = 'menugroup';

    /**
     * Register services
     */
    public function register(): void
    {
        // Register RouteServiceProvider
        $this->app->register(RouteServiceProvider::class);

        // Bind Interface -> Implementation
        $this->app->bind(MenuGroupRepositoryInterface::class, MenuGroupRepository::class);
        $this->app->bind(MenuGroupServiceInterface::class, MenuGroupService::class);
    }

    /**
     * Boot services
     */
    public function boot(): void
    {
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(base_path("Modules/Admin/MenuGroup/Database/Migrations"));

        Gate::define('menu-group.view'    , [MenuGroupPolicy::class, 'view']);
        Gate::define('menu-group.create'  , [MenuGroupPolicy::class, 'create']);
        Gate::define('menu-group.update'  , [MenuGroupPolicy::class, 'update']);
        Gate::define('menu-group.delete'  , [MenuGroupPolicy::class, 'delete']);
    }

    /**
     * Register config
     */
    protected function registerConfig(): void
    {
        $configPath = base_path("Modules/Admin/MenuGroup/Config/config.php");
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
        $sourcePath = base_path("Modules/Admin/MenuGroup/Resources/views");

        $this->loadViewsFrom(array_merge([$viewPath], [$sourcePath]), $this->moduleNameLower);

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['views', "{$this->moduleNameLower}-module-views"]);
    }
}
