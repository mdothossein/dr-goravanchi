@php
    $locale = app()->getLocale();
    $alternates = seo()->getAlternates();
    $other = collect(array_keys(config('site.locales')))->first(fn ($l) => $l !== $locale);
    $switchUrl = $alternates[$other] ?? site_url('', $other);
    $css = 'css/app.css?v='.(@filemtime(public_path('css/app.css')) ?: 1);
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ locale_dir() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<x-seo.head />
<link rel="stylesheet" href="{{ asset($css) }}">
<link rel="icon" href="{{ asset('favicon.ico') }}">
</head>
<body class="lang-{{ $locale }} @yield('body_class')">
<a class="skip" href="#main">{{ $locale === 'fa' ? 'رفتن به محتوا' : 'Skip to content' }}</a>

<header class="site-header">
    <div class="wrap site-header__inner">
        <a class="brand" href="{{ site_url() }}">{{ config('site.locales.'.$locale.'.site_name') }}</a>
        <nav class="site-nav" aria-label="{{ __('site.menu') }}">
            <a href="{{ site_url('blog') }}">{{ __('site.blog') }}</a>
            <a href="{{ $switchUrl }}" hreflang="{{ $other }}" lang="{{ $other }}">{{ __('site.switch_language') }}</a>
            <a class="btn btn--small" href="tel:{{ config('clinic.telephone') }}">{{ __('site.book_consultation') }}</a>
        </nav>
    </div>
</header>

@include('partials.breadcrumbs')

<main id="main">
@yield('content')
</main>

<footer class="site-footer">
    <div class="wrap site-footer__grid">
        <div>
            <p class="site-footer__name">{{ config('clinic.i18n.'.$locale.'.clinic_name') }}</p>
            <p>{{ config('clinic.i18n.'.$locale.'.street') }}{{ $locale === 'fa' ? '، ' : ', ' }}{{ config('clinic.i18n.'.$locale.'.city') }}</p>
        </div>
        <div>
            <p><strong>{{ __('site.hours') }}:</strong> {{ __('site.hours_value') }}</p>
            <p>
                <a href="tel:{{ config('clinic.telephone') }}" dir="ltr">{{ config('clinic.telephone') }}</a>
                · <a href="{{ config('clinic.whatsapp') }}" rel="noopener">{{ __('site.whatsapp') }}</a>
            </p>
        </div>
    </div>
</footer>
</body>
</html>
