<?php

namespace Admin\Providers;

use Illuminate\Support\ServiceProvider;

class AdminServiceProvider extends ServiceProvider
{
    /**
     * Register all submodule providers
     */
    public function register(): void
    {
        $this->app->register(\Admin\Menu\Providers\MenuServiceProvider::class);
        $this->app->register(\Admin\PermissionGroup\Providers\PermissionGroupServiceProvider::class);
        $this->app->register(\Admin\MenuGroup\Providers\MenuGroupServiceProvider::class);
        $this->app->register(\Admin\Permission\Providers\PermissionServiceProvider::class);
        $this->app->register(\Admin\Role\Providers\RoleServiceProvider::class);
        $this->app->register(\Admin\AccessControl\Providers\AccessControlServiceProvider::class);
        $this->app->register(\Admin\User\Providers\UserServiceProvider::class);
        $this->app->register(\Admin\Pengaturan\Providers\PengaturanServiceProvider::class);
        $this->app->register(\Admin\Profile\Providers\ProfileServiceProvider::class);
    }

    public function boot(): void
    {
        // biasanya tidak perlu tambahan
        // SidebarComposer akan otomatis resolve dependency karena submodule sudah di-register
        \Illuminate\Support\Facades\View::composer(
            'layouts.admin.main',
            \App\View\Composers\SidebarComposer::class
        );
    }
}
