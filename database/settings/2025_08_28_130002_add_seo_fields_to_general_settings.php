<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.seo_title', "LAB KERKOM IT - CMS Modern untuk Tim IT");
        $this->migrator->add('general.seo_description', "LAB KERKOM IT adalah CMS modern untuk manajemen konten dan workflow internal. Aman, cepat, dan mudah digunakan untuk tim IT dan perusahaan.");
        $this->migrator->add('general.seo_keywords', "LAB KERKOM IT, CMS, Content Management System, IT, Workflow, Manajemen Konten, Dashboard");

        $this->migrator->add('general.og_site_name', "LAB KERKOM IT - CMS Modern untuk Tim IT");
        $this->migrator->add('general.og_type', 'website');
        $this->migrator->add('general.og_image', null);

        $this->migrator->add('general.twitter_card', 'summary_large_image');
        $this->migrator->add('general.twitter_site', null);

        $this->migrator->add('general.jsonld_type', 'Organization');
        $this->migrator->add('general.jsonld_logo', null);
    }
};
