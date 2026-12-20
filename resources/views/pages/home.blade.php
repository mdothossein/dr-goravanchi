@php
    use App\Support\Procedures;

    $locale = app()->getLocale();
    $en = $locale === 'en';
    $c = config('clinic');
    $t = $c['i18n'][$locale];
    $categories = Procedures::categories();
    $heroImg = Procedures::media('2026/08/0dd041e7-c444-4d72-a591-f6a125295769.jpg');
    $aboutUrl = site_url($en ? 'about-us' : 'درباره-دکتر-فرهود-گوراوانچی');
    // pyramid of interlocking diamonds: 3, 2, 1
    $rows = [array_slice($categories, 0, 3), array_slice($categories, 3, 2), array_slice($categories, 5, 1)];
@endphp
@extends('layouts.site')

@section('body_class', 'has-hero page-home')

@push('preload')
<link rel="preload" as="image" href="{{ $heroImg }}" fetchpriority="high">
<link rel="preload" href="{{ asset('fonts/allura-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
@endpush

@section('content')

{{-- 1. Hero --}}
<section class="hero">
    <img class="hero__img" src="{{ $heroImg }}" alt="" width="1024" height="559" fetchpriority="high" decoding="async">
    <div class="hero__shade"></div>
    <div class="hero__content">
        {{-- same H1 text as the WordPress home; the big wordmark below is decoration --}}
        <h1 class="hero__eyebrow">{{ $t['doctor_name'] }} · {{ __('home.eyebrow') }}</h1>
        <p class="hero__title" aria-hidden="true">
            <span class="hero__name">{{ __('home.hero_name') }}</span>
            <span class="hero__script">{{ __('home.hero_script') }}</span>
        </p>
        <div class="hero__actions">
            <a class="btn btn--light" href="#book">{{ __('home.hero_cta') }}</a>
            <a class="btn btn--ghost" href="{{ $c['whatsapp'] }}" rel="noopener">{{ __('home.hero_whatsapp') }}</a>
        </div>
    </div>
    <a class="hero__scroll" href="#doctor" aria-label="{{ $en ? 'Scroll down' : 'پایین' }}"></a>
</section>

{{-- 2. Doctor --}}
<section class="doctor" id="doctor">
    <div class="wrap doctor__grid">
        <div class="doctor__text">
            <h2 class="display">
                <span>{{ __('home.doctor_title_1') }}</span>
                <span>{{ __('home.doctor_title_2') }}</span>
            </h2>
            <p class="script">{{ __('home.doctor_script') }}</p>
            <p>{{ __('home.doctor_text') }}</p>
            <p>{{ __('home.doctor_text_2') }}</p>
            <a class="link-arrow" href="{{ $aboutUrl }}">{{ __('home.doctor_cta') }}</a>
        </div>
        <figure class="arch">
            <img src="{{ $c['image'] }}" alt="{{ $t['doctor_name'] }}" width="1280" height="1210" loading="lazy" decoding="async">
        </figure>
    </div>
</section>

{{-- 3. Procedures --}}
<section class="procedures" id="procedures">
    <header class="section-head">
        <h2 class="display display--center">{{ __('home.procedures_title') }}</h2>
        <p class="section-head__sub">— {{ __('home.procedures_sub') }} —</p>
    </header>

    <div class="diamonds">
        @foreach ($rows as $row)
            <div class="diamonds__row">
                @foreach ($row as $cat)
                    <a class="diamond" href="{{ $cat['url'] }}">
                        <img src="{{ $cat['image'] }}" alt="" width="1024" height="559" loading="lazy" decoding="async">
                        <span class="diamond__label">{{ $cat['label'] }} <span class="diamond__arrow" aria-hidden="true">{{ $en ? '→' : '←' }}</span></span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>

    <div class="wrap catalogue">
        <h3 class="catalogue__title">{{ __('home.procedures_all') }}</h3>
        <div class="catalogue__grid">
            @foreach ($categories as $cat)
                <div>
                    <p class="catalogue__head">{{ $cat['label'] }}</p>
                    <ul>
                        @foreach ($cat['items'] as $item)
                            <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. International / remote consultation --}}
<section class="band">
    <div class="band__media">
        <img src="{{ Procedures::media('2026/08/2a02d7ae-c21e-46c3-8919-99df6d037a76.jpg') }}" alt="" width="1024" height="540" loading="lazy" decoding="async">
    </div>
    <div class="band__text">
        <h2 class="display display--light">
            <span>{{ __('home.intl_title_1') }}</span>
            <span>{{ __('home.intl_title_2') }}</span>
        </h2>
        <p class="script">{{ __('home.intl_script') }}</p>
        <p>{{ __('home.intl_text') }}</p>
        <a class="btn btn--light" href="{{ $c['whatsapp'] }}" rel="noopener">{{ __('home.intl_cta') }}</a>
    </div>
</section>

{{-- 5. Credentials (real board certifications and memberships only) --}}
<section class="credentials">
    <div class="wrap">
        <header class="section-head">
            <h2 class="display display--center">{{ __('home.cred_title') }}</h2>
            <p class="script script--center">{{ __('home.cred_script') }}</p>
        </header>
        <ul class="credentials__list">
            @foreach ($t['credentials'] as [$category, $name])
                <li><span class="credentials__kicker">{{ $category }}</span>{{ $name }}</li>
            @endforeach
            <li><span class="credentials__kicker">{{ $en ? 'Education' : 'تحصیلات' }}</span>{{ $t['alumni_of'] }}</li>
            @foreach ($t['member_of'] as $org)
                <li><span class="credentials__kicker">{{ $en ? 'Member' : 'عضویت' }}</span>{{ $org }}</li>
            @endforeach
            <li><span class="credentials__kicker">{{ $en ? 'License' : 'پروانه' }}</span>{{ __('home.cred_council', ['no' => $en ? $c['medical_council_no'] : fa_digits($c['medical_council_no'])]) }}</li>
        </ul>
    </div>
</section>

{{-- 6. Book a consultation --}}
<section class="book" id="book">
    <div class="wrap book__grid">
        <div class="book__text">
            <h2 class="display">
                <span>{{ __('home.book_title_1') }}</span>
                <span>{{ __('home.book_title_2') }}</span>
            </h2>
            <p class="script">{{ __('home.book_script') }}</p>
            <p>{{ __('home.book_text') }}</p>

            <div class="book__actions">
                <a class="btn" href="{{ $c['whatsapp'] }}" rel="noopener">{{ __('site.whatsapp') }}</a>
                <a class="btn btn--outline" href="tel:{{ $c['telephone'] }}">{{ __('home.book_call') }}</a>
            </div>

            <dl class="book__info">
                <div>
                    <dt>{{ __('site.call') }}</dt>
                    <dd dir="ltr">
                        @foreach (array_slice($c['telephones'], 0, 2) as $tel)
                            <a href="tel:{{ $tel }}">{{ $tel }}</a>
                        @endforeach
                    </dd>
                </div>
                <div>
                    <dt>{{ __('site.hours') }}</dt>
                    <dd>{{ __('site.hours_value') }}</dd>
                </div>
                <div>
                    <dt>{{ __('site.address') }}</dt>
                    <dd>{{ $t['street'] }}{{ $en ? ', ' : '، ' }}{{ $t['city'] }} · <a href="{{ $c['map'] }}" rel="noopener">{{ __('home.book_map') }}</a></dd>
                </div>
                <div>
                    <dt>{{ __('home.book_email') }}</dt>
                    <dd><a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></dd>
                </div>
            </dl>
        </div>
        <figure class="arch arch--book">
            <img src="{{ Procedures::media('2026/08/e819bd76-b353-4be7-acd5-6007aabec2ff.jpg') }}" alt="" width="1024" height="559" loading="lazy" decoding="async">
        </figure>
    </div>
</section>

@if ($page?->body)
<section class="wrap prose home-body">
    {!! $page->body !!}
</section>
@endif
@endsection
