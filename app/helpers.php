<?php

use App\Support\Seo\Seo;
use App\Support\Url;

if (! function_exists('seo')) {
    function seo(): Seo
    {
        return app(Seo::class);
    }
}

if (! function_exists('csp_nonce')) {
    /** Nonce for the few inline <script>/<style> tags; same value for the whole request. */
    function csp_nonce(): string
    {
        return app('csp.nonce');
    }
}

if (! function_exists('site_url')) {
    /** Public URL with trailing slash in the given (or current) language. */
    function site_url(string $path = '', ?string $locale = null): string
    {
        return Url::to($path, $locale);
    }
}

if (! function_exists('fa_digits')) {
    function fa_digits(string|int $value): string
    {
        return strtr((string) $value, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);
    }
}

if (! function_exists('locale_dir')) {
    function locale_dir(?string $locale = null): string
    {
        return config('site.locales.'.($locale ?? app()->getLocale()).'.dir', 'rtl');
    }
}
