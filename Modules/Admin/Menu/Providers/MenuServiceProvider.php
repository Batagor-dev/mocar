<?php

namespace Admin\Menu\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Admin\Menu\Interfaces\MenuServiceInterface;
use Admin\Menu\Services\MenuService;
use Admin\Menu\Interfaces\MenuRepositoryInterface;
use Admin\Menu\Repositories\MenuRepository;
use Admin\Menu\Policies\MenuPolicy;

class MenuServiceProvider extends ServiceProvider
{
    /**
     * Nama modul
     */
    protected string $moduleName = 'Menu';

    /**
     * Nama modul lower case
     */
    protected string $moduleNameLower = 'menu';

    /**
     * Register services
     */
    public function register(): void
    {
        // Register RouteServiceProvider
        $this->app->register(RouteServiceProvider::class);

        // Bind Interface -> Implementation
        $this->app->bind(MenuRepositoryInterface::class, MenuRepository::class);
        $this->app->bind(MenuServiceInterface::class, MenuService::class);
    }

    /**
     * Boot services
     */
    public function boot(): void
    {
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(base_path("Modules/Admin/Menu/Database/Migrations"));

        Gate::define('menu.view'    , [MenuPolicy::class, 'view']);
        Gate::define('menu.create'  , [MenuPolicy::class, 'create']);
        Gate::define('menu.update'  , [MenuPolicy::class, 'update']);
        Gate::define('menu.delete'  , [MenuPolicy::class, 'delete']);
    }

    /**
     * Register config
     */
    protected function registerConfig(): void
    {
        $configPath = base_path("Modules/Admin/Menu/Config/config.php");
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
        $sourcePath = base_path("Modules/Admin/Menu/Resources/views");

        $this->loadViewsFrom(array_merge([$viewPath], [$sourcePath]), $this->moduleNameLower);

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['views', "{$this->moduleNameLower}-module-views"]);
    }
}
