<?php
namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    // mirror dari env
    public string $app_name;
    public string $app_url;
    public string $app_locale;
    public string $app_timezone;
    public string $mail_from_address;

    // tambahan custom
    public ?string $site_logo;
    public ?string $site_favicon;
    public ?string $site_description;
    public ?string $site_address;
    public ?string $site_phone;
    public ?string $site_email;
    public ?string $facebook_url;
    public ?string $twitter_url;
    public ?string $instagram_url;

    // SEO tools
    public ?string $seo_title;
    public ?string $seo_description;
    public ?string $seo_keywords;

    // Open Graph
    public ?string $og_site_name;
    public ?string $og_type;
    public ?string $og_image;

    // Twitter
    public ?string $twitter_card;
    public ?string $twitter_site;

    // JSON-LD
    public ?string $jsonld_type;
    public ?string $jsonld_logo;

    public static function group(): string
    {
        return 'general';
    }
}
