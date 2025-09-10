<?php

namespace Admin\User\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Admin\User\Interfaces\UserServiceInterface;
use Admin\User\Services\UserService;
use Admin\User\Interfaces\UserRepositoryInterface;
use Admin\User\Repositories\UserRepository;
use Admin\User\Policies\UserPolicy;

class UserServiceProvider extends ServiceProvider
{
    /**
     * Nama modul
     */
    protected string $moduleName = 'User';

    /**
     * Nama modul lower case
     */
    protected string $moduleNameLower = 'user';

    /**
     * Register services
     */
    public function register(): void
    {
        // Register RouteServiceProvider
        $this->app->register(RouteServiceProvider::class);

        // Bind Interface -> Implementation
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
    }

    /**
     * Boot services
     */
    public function boot(): void
    {
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(base_path("Modules/Admin/User/Database/Migrations"));

        Gate::define('user.view'    , [UserPolicy::class, 'view']);
        Gate::define('user.create'  , [UserPolicy::class, 'create']);
        Gate::define('user.update'  , [UserPolicy::class, 'update']);
        Gate::define('user.delete'  , [UserPolicy::class, 'delete']);
        Gate::define('user.status'  , [UserPolicy::class, 'status']);
        Gate::define('user.role'    , [UserPolicy::class, 'role']);
    }

    /**
     * Register config
     */
    protected function registerConfig(): void
    {
        $configPath = base_path("Modules/Admin/User/Config/config.php");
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
        $sourcePath = base_path("Modules/Admin/User/Resources/views");

        $this->loadViewsFrom(array_merge([$viewPath], [$sourcePath]), $this->moduleNameLower);

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['views', "{$this->moduleNameLower}-module-views"]);
    }
}
