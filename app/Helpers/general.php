<?php

use App\Settings\GeneralSettings;

if (! function_exists('settings')) {
    function settings(?string $key = null, mixed $default = null): mixed
    {
        /** @var GeneralSettings $settings */
        $settings = app(GeneralSettings::class);

        if ($key === null) {
            return $settings;
        }

        return $settings->$key ?? $default;
    }
}
