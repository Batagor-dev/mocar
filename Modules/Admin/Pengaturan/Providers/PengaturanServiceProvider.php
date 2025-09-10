<?php

namespace Admin\Pengaturan\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Admin\Pengaturan\Interfaces\PengaturanServiceInterface;
use Admin\Pengaturan\Services\PengaturanService;
use Admin\Pengaturan\Interfaces\PengaturanRepositoryInterface;
use Admin\Pengaturan\Repositories\PengaturanRepository;
use Admin\Pengaturan\Policies\PengaturanPolicy;

class PengaturanServiceProvider extends ServiceProvider
{
    /**
     * Nama modul
     */
    protected string $moduleName = 'Pengaturan';

    /**
     * Nama modul lower case
     */
    protected string $moduleNameLower = 'pengaturan';

    /**
     * Register services
     */
    public function register(): void
    {
        // Register RouteServiceProvider
        $this->app->register(RouteServiceProvider::class);

        // Bind Interface -> Implementation
        $this->app->bind(PengaturanServiceInterface::class, PengaturanService::class);
    }

    /**
     * Boot services
     */
    public function boot(): void
    {
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(base_path("Modules/Admin/Pengaturan/Database/Migrations"));

        Gate::define('seo.view'    , [PengaturanPolicy::class, 'seo_view']);
        Gate::define('seo.create'    , [PengaturanPolicy::class, 'seo_create']);
        Gate::define('umum.view'    , [PengaturanPolicy::class, 'umum_view']);
        Gate::define('umum.create'    , [PengaturanPolicy::class, 'umum_create']);
    }

    /**
     * Register config
     */
    protected function registerConfig(): void
    {
        $configPath = base_path("Modules/Admin/Pengaturan/Config/config.php");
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
        $sourcePath = base_path("Modules/Admin/Pengaturan/Resources/views");

        $this->loadViewsFrom(array_merge([$viewPath], [$sourcePath]), $this->moduleNameLower);

        $this->publishes([
            $sourcePath => $viewPath,
        ], ['views', "{$this->moduleNameLower}-module-views"]);
    }
}
