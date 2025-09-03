<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

use Laravel\Fortify\Contracts\LogoutResponse;
use Laravel\Fortify\Contracts\RegisterResponse;
use App\Http\Responses\LogoutResponse as CustomLogoutResponse;
use App\Http\Responses\RegisterResponse as CustomRegisterResponse;

use App\Repositories\Contracts\MenuGroupRepositoryInterface;
use App\Repositories\Contracts\MenuRepositoryInterface;
use App\Repositories\Contracts\PermissionGroupRepositoryInterface;
use App\Repositories\Contracts\PermissionRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\RoleRepositoryInterface;
use App\Repositories\MenuGroupRepository;
use App\Repositories\MenuRepository;
use App\Repositories\PermissionGroupRepository;
use App\Repositories\PermissionRepository;
use App\Repositories\UserRepository;
use App\Repositories\RoleRepository;

use App\Services\Contracts\MenuGroupServiceInterface;
use App\Services\Contracts\MenuServiceInterface;
use App\Services\Contracts\PermissionGroupServiceInterface;
use App\Services\Contracts\PermissionServiceInterface;
use App\Services\Contracts\UserServiceInterface;
use App\Services\Contracts\RoleServiceInterface;
use App\Services\Contracts\GeneralSettingServicesInterface;
use App\Services\MenuGroupService;
use App\Services\MenuService;
use App\Services\PermissionGroupService;
use App\Services\PermissionService;
use App\Services\UserService;
use App\Services\RoleService;
use App\Services\GeneralSettingServices;

use App\View\Composers\SidebarComposer;

use Diglactic\Breadcrumbs\Breadcrumbs;

use SEOMeta;
use OpenGraph;
use Twitter;
use JsonLd;
use JsonLdMulti;
use SEO;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LogoutResponse::class, CustomLogoutResponse::class);
        $this->app->singleton(RegisterResponse::class, CustomRegisterResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        Blueprint::macro('micro', function ($withSlug = true, $withBlameable = true) {
            /** @var \Illuminate\Database\Schema\Blueprint $this */

            // UUID
            $this->uuid('uuid')->unique();

            // Slug (opsional)
            if ($withSlug) {
                $this->string('slug')->unique();
            }

            $this->boolean('is_active')->default(true);

            // Blameable (created_by & updated_by) opsional
            if ($withBlameable) {
                $this->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $this->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            }

            // Soft deletes
            $this->softDeletes();

            // Timestamps
            $this->timestamps();
        });

        // View::composer('layouts.admin.main', SidebarComposer::class);

        // untuk semua layout yang pakai <title>
        View::composer('*', function ($view) {
            $title = 'Home';   // default

            if (Breadcrumbs::exists()) {
                $breadcrumb = Breadcrumbs::current();
                $title      = $breadcrumb->title ?? $title;
            }

            $view->with('title', $title);
        });

        if(function_exists('settings')){
            $tz = settings('app_timezone', config('app.timezone'));

            \Carbon\Carbon::setLocale(settings('app_locale','en'));
            date_default_timezone_set($tz);       // PHP level
            \Config::set('app.timezone', $tz);     // Laravel config
        }

        if (function_exists('settings')) {
            $s = settings();

            // Meta
            SEOMeta::setTitle($s->seo_title);
            SEOMeta::setDescription($s->seo_description);
            SEOMeta::addKeyword(explode(',', $s->seo_keywords));

            // OpenGraph
            OpenGraph::setTitle($s->seo_title)
                ->setDescription($s->seo_description)
                ->setType($s->og_type ?? 'website')
                ->setSiteName($s->og_site_name ?? $s->seo_title);

            if ($s->og_image) {
                OpenGraph::addImage(asset('storage/'.$s->og_image));
            }

            // Twitter (pakai SEO::twitter())
            SEO::twitter()
                ->setType($s->twitter_card ?? 'summary_large_image')
                ->setTitle($s->seo_title)
                ->setDescription($s->seo_description);

            if ($s->twitter_site) {
                SEO::twitter()->setSite($s->twitter_site);
            }

            if ($s->og_image) {
                SEO::twitter()->addImage(asset('storage/'.$s->og_image));
            }

            // JsonLd
            JsonLd::setType($s->jsonld_type ?? 'WebSite')
                ->setTitle($s->seo_title)
                ->setDescription($s->seo_description);

            if ($s->jsonld_logo) {
                JsonLd::addImage(asset('storage/'.$s->jsonld_logo));
            }
        }
    }
}
