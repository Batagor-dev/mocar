<?php

namespace App\Helpers;

use SEOMeta;
use OpenGraph;
use Twitter;
use JsonLd;
use JsonLdMulti;
use SEO;

class SeoHelper
{
    /**
     * Set SEO meta, OpenGraph, Twitter, JSON-LD dari settings
     *
     * @param string $settingsKey misal 'general', 'seo', 'social'
     */
    public static function setFromSettings(string $settingsKey = 'general'): void
    {
        if (!function_exists('setting')) {
            return;
        }

        $s = setting(); // ambil semua settings

        $data = $s->$settingsKey ?? new \stdClass();

        $title       = $data->seo_title ?? config('app.name');
        $description = $data->seo_description ?? '';
        $keywords    = isset($data->seo_keywords) ? explode(',', $data->seo_keywords) : [];
        $ogType      = $data->og_type ?? 'website';
        $ogSiteName  = $data->og_site_name ?? $title;
        $ogImage     = assetx('storage',$data->og_image) ?? null;
        $twitterCard = $data->twitter_card ?? 'summary_large_image';
        $twitterSite = $data->twitter_site ?? null;
        $jsonLdType  = $data->jsonld_type ?? 'Organization';
        $jsonLdLogo  = assetx('storage',$data->jsonld_logo) ?? null;

        // ===== SEOMeta =====
        SEOMeta::setTitle($title)
               ->setDescription($description)
               ->addKeyword($keywords);

        // ===== OpenGraph =====
        OpenGraph::setTitle($title)
                 ->setDescription($description)
                 ->setType($ogType)
                 ->setSiteName($ogSiteName)
                 ->setUrl(request()->fullUrl());

        if ($ogImage) {
            OpenGraph::addImage(asset('storage/' . $ogImage));
        }

        // ===== Twitter =====
        SEO::twitter()->setType($twitterCard)
               ->setTitle($title)
               ->setDescription($description);

        if ($twitterSite) {
            SEO::twitter()->setSite($twitterSite);
        }

        if ($ogImage) {
            SEO::twitter()->addImage(asset('storage/' . $ogImage));
        }

        // ===== JSON-LD =====
        SEO::jsonLd()->setType($jsonLdType)
               ->setTitle($title)
               ->setDescription($description);

        if ($jsonLdLogo) {
            SEO::jsonLd()->addImage(asset('storage/' . $jsonLdLogo));
        }
    }
}
