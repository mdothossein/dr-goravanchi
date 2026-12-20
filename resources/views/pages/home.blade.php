@php
    use App\Support\Procedures;

    $locale = app()->getLocale();
    $en = $locale === 'en';
    $c = config('clinic');
    $t = $c['i18n'][$locale];
    $mock = config('site.mockup');
    $categories = Procedures::categories();
    $img = fn (string $file) => Procedures::media('2026/08/'.$file);
    $heroImg = $img('0dd041e7-c444-4d72-a591-f6a125295769.jpg');
    $aboutUrl = site_url($en ? 'about-us' : 'درباره-دکتر-فرهود-گوراوانچی');
    $skinUrl = site_url('skin-care');
    $arrow = $en ? '→' : '←';
    $council = $en ? $c['medical_council_no'] : fa_digits($c['medical_council_no']);
    // pyramid of interlocking diamonds: 3, 2, 1
    $rows = [array_slice($categories, 0, 3), array_slice($categories, 3, 2), array_slice($categories, 5, 1)];
@endphp
@extends('layouts.site')

@section('body_class', 'has-hero page-home')

@push('preload')
@unless ($mock['hero_video'])
<link rel="preload" as="image" href="{{ $heroImg }}" fetchpriority="high">
@endunless
<link rel="preload" href="{{ asset('fonts/mrs-saint-delafield-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
@endpush

@section('content')

{{-- 1. Hero --}}
<section class="hero">
    @if ($mock['hero_video'])
        <video class="hero__media" autoplay muted loop playsinline preload="auto" @if ($mock['hero_poster']) poster="{{ $mock['hero_poster'] }}" @endif>
            <source src="{{ $mock['hero_video'] }}" type="video/mp4">
        </video>
    @else
        <img class="hero__media hero__media--bw" src="{{ $heroImg }}" alt="" width="1024" height="559" fetchpriority="high" decoding="async">
    @endif
    <div class="hero__shade"></div>
    <div class="hero__content">
        {{-- same H1 text as the WordPress home; the big wordmark below is decoration --}}
        <h1 class="hero__eyebrow">{{ $t['doctor_name'] }} · {{ __('home.eyebrow') }}</h1>
        <p class="hero__title" aria-hidden="true">
            <span class="hero__name">{{ __('home.hero_name') }}</span>
            <span class="hero__script">{{ __('home.hero_script') }}</span>
        </p>
    </div>
</section>

{{-- 2. Doctor --}}
<section class="doctor" id="doctor">
    <div class="doctor__grid">
        <div class="doctor__text">
            <h2 class="display">
                <span>{{ __('home.doctor_title_1') }}</span>
                <span>{{ __('home.doctor_title_2') }}</span>
            </h2>
            <p class="script">{{ __('home.doctor_script') }}</p>
            <p class="doctor__bio">{{ __('home.doctor_text') }}</p>

            <ul class="badges">
                <li class="badges__logo"><img src="{{ $img('11111111.jpg') }}" alt="{{ $t['member_of'][0] }}" width="1000" height="400" loading="lazy"></li>
                <li><strong>{{ __('home.badge_board') }}</strong>{{ __('home.badge_board_sub') }}</li>
                <li><strong>{{ __('home.badge_uni') }}</strong>{{ __('home.badge_uni_sub') }}</li>
                <li><strong>{{ __('home.badge_council') }}</strong>{{ __('home.badge_council_sub', ['no' => $council]) }}</li>
            </ul>

            <a class="btn-black" href="{{ $aboutUrl }}">{{ __('home.doctor_cta') }} <span class="sr-only">{{ __('home.doctor_cta_sr') }}</span><span class="btn-black__arrow" aria-hidden="true">{{ $arrow }}</span></a>
        </div>

        <div class="doctor__visual">
            @include('partials.tehran-sketch', ['class' => 'tehran--doctor'])
            <figure class="arch arch--doctor">
                <img src="{{ $c['image'] }}" alt="{{ $t['doctor_name'] }}" width="1280" height="1210" loading="lazy" decoding="async">
            </figure>
        </div>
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
                        <span class="diamond__label">{{ $cat['label'] }} <span class="diamond__arrow" aria-hidden="true">{{ $arrow }}</span></span>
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

{{-- 4. Non-surgical (same layout as the reference, video in a torn-paper frame) --}}
<section class="aesthetic">
    <div class="wrap aesthetic__grid">
        <div class="aesthetic__media">
            @if ($mock['aesthetic_video'])
                <video autoplay muted loop playsinline preload="metadata" @if ($mock['aesthetic_poster']) poster="{{ $mock['aesthetic_poster'] }}" @endif>
                    <source src="{{ $mock['aesthetic_video'] }}" type="video/mp4">
                </video>
            @else
                <img src="{{ $img('3cd4f4de-1db5-4ab7-864d-a5fa98462932.jpg') }}" alt="" width="1024" height="559" loading="lazy" decoding="async">
            @endif
        </div>
        <div class="aesthetic__text">
            <p class="aesthetic__kicker">{{ __('home.aesthetic_kicker') }}</p>
            <h2 class="display">{{ __('home.aesthetic_title') }}</h2>
            <p>{{ __('home.aesthetic_text') }}</p>
            <a class="btn-black" href="{{ $skinUrl }}">{{ __('home.doctor_cta') }} <span class="sr-only">{{ __('home.aesthetic_cta_sr') }}</span><span class="btn-black__arrow" aria-hidden="true">{{ $arrow }}</span></a>
        </div>
    </div>
</section>

{{-- 5. Testimonials: layout only; real reviews are added with patients' permission --}}
<section class="reviews">
    <div class="reviews__grid">
        <div class="reviews__head">
            <h2 class="display">
                <span>{{ __('home.reviews_title_1') }}</span>
                <span>{{ __('home.reviews_title_2') }}</span>
            </h2>
            <p class="script">{{ __('home.reviews_script') }}</p>
        </div>
        <figure class="reviews__photo reviews__photo--a">
            <img src="{{ $img('e819bd76-b353-4be7-acd5-6007aabec2ff.jpg') }}" alt="" width="1024" height="559" loading="lazy" decoding="async">
            <figcaption>— {{ __('home.reviews_label') }} —</figcaption>
        </figure>
        <blockquote class="quote quote--a"><p>{{ __('home.reviews_placeholder') }}</p></blockquote>
        <blockquote class="quote quote--b"><p>{{ __('home.reviews_placeholder') }}</p></blockquote>
        <figure class="reviews__photo reviews__photo--b">
            <img src="{{ $img('a90b92d7-2422-4758-8dcb-064349154ea9.jpg') }}" alt="" width="1024" height="559" loading="lazy" decoding="async">
            <figcaption>— {{ __('home.reviews_label') }} —</figcaption>
        </figure>
    </div>
</section>

{{-- 6. Recognized --}}
<section class="recognized">
    <div class="recognized__grid">
        <div class="recognized__text">
            <h2 class="display display--light">{{ __('home.recognized_title') }}</h2>
            <p class="script">{{ __('home.recognized_script') }}</p>
            <p class="recognized__kicker">{{ __('home.recognized_kicker_1') }} <strong>{{ __('home.recognized_kicker_2') }}</strong></p>
            <p>{{ __('home.recognized_text') }}</p>
            <a class="btn-black" href="https://www.instagram.com/dr.goravanchi/" rel="noopener">Instagram <span class="sr-only">{{ __('home.recognized_cta_sr') }}</span><span class="btn-black__arrow" aria-hidden="true">{{ $arrow }}</span></a>
        </div>
        <div class="phone" aria-hidden="true">
            <div class="phone__screen">
                <div class="phone__bar"><span class="phone__avatar"><img src="{{ $c['image'] }}" alt="" width="1280" height="1210" loading="lazy"></span><span>dr.goravanchi</span></div>
                <div class="phone__grid">
                    @foreach (['3cd4f4de-1db5-4ab7-864d-a5fa98462932.jpg', '6896d7b8-c03f-4564-a105-e5742058cff7.jpg', 'e819bd76-b353-4be7-acd5-6007aabec2ff.jpg', '17f24c08-b15d-4560-8cb9-a60cfa68d932.jpg', 'a90b92d7-2422-4758-8dcb-064349154ea9.jpg', 'd3b2d967-de44-48aa-a846-a43addd9b60b.jpg', '2a02d7ae-c21e-46c3-8919-99df6d037a76.jpg', '0dd041e7-c444-4d72-a591-f6a125295769.jpg', 'da27078c-5dc1-4870-9ae4-5d18e52fc062.jpg'] as $file)
                        <img src="{{ $img($file) }}" alt="" width="1024" height="559" loading="lazy" decoding="async">
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="recognized__logos">
        <span>{{ __('home.recognized_member') }}</span>
        <img src="{{ $img('11111111.jpg') }}" alt="{{ $t['member_of'][0] }}" width="1000" height="400" loading="lazy">
    </div>
</section>

{{-- 7. Book --}}
<section class="book" id="book">
    <div class="book__grid">
        <div class="book__text">
            <h2 class="display">
                <span>{{ __('home.book_title_1') }}</span>
                <span>{{ __('home.book_title_2') }}</span>
            </h2>
            <p class="script">{{ __('home.book_script') }}</p>
            <p>{{ __('home.book_text') }}</p>

            <form class="book__form" action="{{ $c['whatsapp'] }}" method="get" data-whatsapp-form data-wa="{{ $c['whatsapp'] }}">
                <input name="name" placeholder="{{ __('home.form_name') }}" aria-label="{{ __('home.form_name') }}" required autocomplete="name">
                <input name="phone" placeholder="{{ __('home.form_phone') }}" aria-label="{{ __('home.form_phone') }}" required autocomplete="tel" inputmode="tel">
                <input name="email" type="email" placeholder="{{ __('home.form_email') }}" aria-label="{{ __('home.form_email') }}" autocomplete="email" class="book__form-wide">
                <textarea name="interest" rows="4" placeholder="{{ __('home.form_interest') }}" aria-label="{{ __('home.form_interest') }}" class="book__form-wide"></textarea>
                <button class="btn-black book__form-wide" type="submit">{{ __('home.form_submit') }} <span class="btn-black__arrow" aria-hidden="true">{{ $arrow }}</span></button>
                <p class="book__note book__form-wide">{{ __('home.form_note') }}</p>
            </form>
        </div>
        <div class="book__visual">
            @include('partials.tehran-sketch', ['class' => 'tehran--book'])
            <figure class="arch arch--book">
                <img src="{{ $img('d3b2d967-de44-48aa-a846-a43addd9b60b.jpg') }}" alt="" width="1024" height="559" loading="lazy" decoding="async">
            </figure>
        </div>
    </div>
</section>

@if ($page?->body)
<section class="wrap prose home-body">
    {!! $page->body !!}
</section>
@endif
@endsection
