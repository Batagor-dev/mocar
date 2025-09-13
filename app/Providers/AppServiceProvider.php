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

use App\View\Composers\SidebarComposer;

use Diglactic\Breadcrumbs\Breadcrumbs;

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

        // untuk semua layout yang pakai <title>
        View::composer('*', function ($view) {
            $title = 'Home';   // default

            if (Breadcrumbs::exists()) {
                $breadcrumb = Breadcrumbs::current();
                $title      = $breadcrumb->title ?? $title;
            }

            $view->with('title', $title);
        });

        if (Schema::hasTable('settings')) {
            if (function_exists('setting')) {
                // Ambil timezone & locale
                $tz = setting('general.app_timezone');
                $locale = setting('general.app_locale');

                // Set ke PHP & Laravel
                \Carbon\Carbon::setLocale($locale);
                date_default_timezone_set($tz);       // PHP level
                \Config::set('app.timezone', $tz);    // Laravel config
            }

            View::composer('layouts.admin.main', function ($view) {
                \App\Helpers\SeoHelper::setFromSettings('general');
            });

            View::composer('layouts.users.main', function ($view) {
                \App\Helpers\SeoHelper::setFromSettings('general');
            });


        }
    }
}
