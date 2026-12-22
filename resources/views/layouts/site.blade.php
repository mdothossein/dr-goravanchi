@php
    $locale = app()->getLocale();
    $en = $locale === 'en';
    $alternates = seo()->getAlternates();
    $other = collect(array_keys(config('site.locales')))->first(fn ($l) => $l !== $locale);
    $switchUrl = $alternates[$other] ?? site_url('', $other);
    $v = fn (string $file) => asset($file).'?v='.(@filemtime(public_path($file)) ?: 1);
    $aboutUrl = site_url($en ? 'about-us' : 'درباره-دکتر-فرهود-گوراوانچی');
    $phone = config('clinic.telephone');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ locale_dir() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<x-seo.head />
<link rel="preload" href="{{ asset('fonts/poiret-one-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/montserrat-latin-var.woff2') }}" as="font" type="font/woff2" crossorigin>
@stack('preload')
<link rel="stylesheet" href="{{ $v('css/app.css') }}">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<script src="{{ $v('js/app.js') }}" defer></script>
</head>
<body class="lang-{{ $locale }} @yield('body_class')">
<a class="skip" href="#main">{{ $en ? 'Skip to content' : 'رفتن به محتوا' }}</a>

<header class="site-header" data-header>
    <div class="site-header__inner">
        <a class="brand" href="{{ site_url() }}" aria-label="{{ config('site.locales.'.$locale.'.site_name') }}">
            <img class="brand__emblem" src="/brand/gol-abbasi.webp" alt="" width="314" height="320" decoding="async">
            <span class="brand__name">{{ $en ? 'Goravanchi' : 'گوراوانچی' }}</span>
            <span class="brand__sub">{{ $en ? 'Plastic Surgery' : 'جراحی پلاستیک' }}</span>
        </a>

        <button class="menu-toggle" type="button" aria-controls="site-nav" aria-expanded="false" data-menu-toggle>
            <span class="menu-toggle__bar"></span><span class="menu-toggle__bar"></span>
            <span class="sr-only">{{ __('site.menu') }}</span>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="{{ __('site.menu') }}" data-menu>
            <ul class="site-nav__group site-nav__group--start">
                <li><a class="site-nav__caret" href="{{ site_url() }}#procedures">{{ $en ? 'Procedures' : 'خدمات' }}</a></li>
                <li><a class="site-nav__caret" href="{{ $aboutUrl }}">{{ $en ? 'About' : 'دربارهٔ دکتر' }}</a></li>
                <li><a href="{{ site_url('blog') }}">{{ __('site.blog') }}</a></li>
            </ul>
            <ul class="site-nav__group site-nav__group--end">
                <li><a href="{{ site_url('faq') }}">{{ $en ? 'FAQ' : 'سؤالات متداول' }}</a></li>
                <li><a href="{{ site_url() }}#book">{{ $en ? 'Contact' : 'تماس' }}</a></li>
                <li><a href="{{ $switchUrl }}" hreflang="{{ $other }}" lang="{{ $other }}">{{ __('site.switch_language') }}</a></li>
                <li><a class="site-nav__phone" href="tel:{{ $phone }}" dir="ltr">{{ $en ? '+98 21 2629 3900' : '۰۲۱-۲۶۲۹۳۹۰۰' }}</a></li>
            </ul>
        </nav>
    </div>
</header>

@unless (View::hasSection('no_breadcrumbs'))
@include('partials.breadcrumbs')
@endunless

<main id="main">
@yield('content')
</main>

<footer class="site-footer">
    <div class="wrap">
        <a class="brand brand--footer" href="{{ site_url() }}">
            <img class="brand__emblem" src="/brand/gol-abbasi.webp" alt="" width="314" height="320" decoding="async">
            <span class="brand__name">{{ $en ? 'Goravanchi' : 'گوراوانچی' }}</span>
            <span class="brand__sub">{{ $en ? 'Plastic Surgery' : 'جراحی پلاستیک' }}</span>
        </a>

        <div class="site-footer__logos">
            @include('partials.sections', ['area' => 'footer'])
        </div>

        <div class="site-footer__grid">
            <div>
                <p class="site-footer__heading">{{ $en ? 'Procedures' : 'خدمات' }}</p>
                <ul class="site-footer__links">
                    @foreach (\App\Support\Procedures::categories() as $cat)
                        <li><a href="{{ $cat['url'] }}">{{ $cat['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="site-footer__heading">{{ __('site.address') }}</p>
                <address>
                    {{ config('clinic.i18n.'.$locale.'.clinic_name') }}<br>
                    {{ config('clinic.i18n.'.$locale.'.street') }}{{ $en ? ', ' : '، ' }}{{ config('clinic.i18n.'.$locale.'.city') }}
                </address>
                <p><a href="{{ config('clinic.map') }}" rel="noopener">{{ __('home.book_map') }}</a></p>
            </div>
            <div>
                <p class="site-footer__heading">{{ __('site.hours') }}</p>
                <p>{{ __('site.hours_value') }}</p>
                <p class="site-footer__heading">{{ __('site.call') }}</p>
                <p dir="ltr" class="site-footer__phones">
                    @foreach (config('clinic.telephones') as $tel)
                        <a href="tel:{{ $tel }}">{{ $tel }}</a>
                    @endforeach
                </p>
            </div>
            <div>
                <p class="site-footer__heading">{{ $en ? 'Connect' : 'شبکه‌های اجتماعی' }}</p>
                <ul class="site-footer__links">
                    <li><a href="{{ config('clinic.whatsapp') }}" rel="noopener">WhatsApp</a></li>
                    <li><a href="https://www.instagram.com/dr.goravanchi/" rel="noopener">Instagram</a></li>
                    <li><a href="https://t.me/drgoravanchi" rel="noopener">Telegram</a></li>
                    <li><a href="mailto:{{ config('clinic.email') }}">{{ config('clinic.email') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="site-footer__bottom">
            <span>© {{ $en ? now()->year : fa_digits(now()->year) }} {{ config('site.locales.'.$locale.'.site_name') }}</span>
            <a href="{{ $switchUrl }}" hreflang="{{ $other }}" lang="{{ $other }}">{{ __('site.switch_language') }}</a>
        </div>
    </div>
</footer>
</body>
</html>
