<?php

/*
 * Site-wide settings: languages, SEO switches, page cache, staging lock.
 * Clinic facts used in schema and the footer live in config/clinic.php.
 */

return [

    /*
     * Languages. "fa" is the default and has no URL prefix (/rhinoplasty/);
     * "en" lives under /en/ (/en/rhinoplasty/). These match the WordPress
     * site exactly and must not change, or every indexed URL changes.
     */
    'default_locale' => 'fa',

    'locales' => [
        'fa' => [
            'prefix' => '',
            'dir' => 'rtl',
            'og_locale' => 'fa_IR',
            'label' => 'فارسی',
            'site_name' => 'دکتر فرهود گوراوانچی',
            'home_title' => 'دکتر فرهود گوراوانچی – فوق تخصص جراحی پلاستیک، زیبایی و ترمیمی',
            'default_description' => 'دکتر فرهود گوراوانچی، فوق تخصص جراحی پلاستیک، زیبایی و ترمیمی در الهیه تهران؛ جراحی بینی، سینه، صورت، بدن و درمان‌های پوست. نوبت مشاوره: ۰۲۱-۲۶۲۹۳۹۰۰',
        ],
        'en' => [
            'prefix' => 'en',
            'dir' => 'ltr',
            'og_locale' => 'en_US',
            'label' => 'English',
            'site_name' => 'Dr. Farhood Goravanchi',
            'home_title' => 'Dr. Farhood Goravanchi – Plastic, Reconstructive & Aesthetic Surgeon in Tehran',
            'default_description' => 'Dr. Farhood Goravanchi, plastic, aesthetic and reconstructive surgeon in Elahieh, Tehran. Rhinoplasty, breast, face and body surgery for local and international patients.',
        ],
    ],

    /* Same separator as the WordPress titles: "رینوپلاستی – دکتر فرهود گوراوانچی" */
    'title_separator' => ' – ',

    /*
     * Must stay false on new.dr-goravanchi.com. When false, every response
     * carries X-Robots-Tag: noindex and robots.txt disallows everything.
     * Turn on only on the main domain on migration day.
     */
    'indexable' => (bool) env('SEO_INDEXABLE', false),

    'default_image' => 'images/og-default.jpg',

    /*
     * Where /wp-content/uploads/ lives. Photos stay at their WordPress
     * addresses (they are indexed in Google Images); on staging they are
     * read from the live site.
     */
    'media_base' => env('MEDIA_BASE', 'https://dr-goravanchi.com'),

    /*
     * Temporary sample videos for the design mock-up shown to the doctor.
     * Set only in the staging .env, never in the repository; empty = the
     * sections fall back to the clinic's own photos.
     */
    'mockup' => [
        'hero_video' => env('MOCKUP_HERO_VIDEO'),
        'hero_poster' => env('MOCKUP_HERO_POSTER'),
        'aesthetic_video' => env('MOCKUP_AESTHETIC_VIDEO'),
        'aesthetic_poster' => env('MOCKUP_AESTHETIC_POSTER'),
    ],

    /* Full-page cache (idea from Medalik). On shared hosting the store is "file". */
    'page_cache' => [
        'enabled' => (bool) env('PAGE_CACHE', true),
        'store' => env('PAGE_CACHE_STORE', 'file'),
        'ttl' => (int) env('PAGE_CACHE_TTL', 86400),
    ],

    /*
     * App-level password for the staging subdomain, in addition to cPanel
     * "Directory Privacy". Leave empty on production.
     */
    'staging_auth' => [
        'user' => env('STAGING_USER'),
        'password' => env('STAGING_PASSWORD'),
    ],

];
