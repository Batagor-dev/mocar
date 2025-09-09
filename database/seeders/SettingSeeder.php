<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['group' => 'general', 'name' => 'app_name',          'payload' => json_encode(config('app.name', 'My Website'))],
            ['group' => 'general', 'name' => 'app_url',           'payload' => json_encode(config('app.url', 'http://localhost:8000'))],
            ['group' => 'general', 'name' => 'app_locale',        'payload' => json_encode(config('app.locale', 'id'))],
            ['group' => 'general', 'name' => 'app_timezone',      'payload' => json_encode(config('app.timezone', 'Asia/Jakarta'))],
            ['group' => 'general', 'name' => 'app_logo',          'payload' => json_encode('')],
            ['group' => 'general', 'name' => 'mail_from_address', 'payload' => json_encode(config('mail.from.address', 'admin@example.com'))],

            ['group' => 'general', 'name' => 'seo_title',       'payload' => json_encode("LAB KERKOM IT - CMS Modern untuk Tim IT")],
            ['group' => 'general', 'name' => 'seo_description', 'payload' => json_encode("LAB KERKOM IT adalah CMS modern untuk manajemen konten dan workflow internal. Aman, cepat, dan mudah digunakan untuk tim IT dan perusahaan.")],
            ['group' => 'general', 'name' => 'seo_keywords',    'payload' => json_encode("LAB KERKOM IT, CMS, Content Management System, IT, Workflow, Manajemen Konten, Dashboard")],

            ['group' => 'general', 'name' => 'og_site_name', 'payload' => json_encode("LAB KERKOM IT - CMS Modern untuk Tim IT")],
            ['group' => 'general', 'name' => 'og_type',      'payload' => json_encode('website')],
            ['group' => 'general', 'name' => 'og_image',     'payload' => json_encode(null)],

            ['group' => 'general', 'name' => 'twitter_card', 'payload' => json_encode('summary_large_image')],
            ['group' => 'general', 'name' => 'twitter_site', 'payload' => json_encode(null)],

            ['group' => 'general', 'name' => 'jsonld_type', 'payload' => json_encode('Organization')],
            ['group' => 'general', 'name' => 'jsonld_logo', 'payload' => json_encode(null)],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['group' => $setting['group'], 'name' => $setting['name']],
                ['payload' => $setting['payload']]
            );
        }

    }
}
