<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // dari env default
        $this->migrator->add('general.app_name', config('app.name', 'My Website'));
        $this->migrator->add('general.app_url', config('app.url', 'http://localhost'));
        $this->migrator->add('general.app_locale', config('app.locale', 'en'));
        $this->migrator->add('general.app_timezone', config('app.timezone', 'UTC'));
        $this->migrator->add('general.mail_from_address', config('mail.from.address', 'admin@example.com'));

        // tambahan custom
        $this->migrator->add('general.site_logo', null);
        $this->migrator->add('general.site_favicon', null);
        $this->migrator->add('general.site_description', null);
        $this->migrator->add('general.site_address', null);
        $this->migrator->add('general.site_phone', null);
        $this->migrator->add('general.site_email', null);
        $this->migrator->add('general.facebook_url', null);
        $this->migrator->add('general.twitter_url', null);
        $this->migrator->add('general.instagram_url', null);
    }
};
