@php
    use App\Models\Section;
    use App\Support\Procedures;

    $locale = app()->getLocale();
    $en = $locale === 'en';
    $built = Section::query()->where('area', 'page:'.$page->id)->exists();
    $category = Procedures::categoryFor($page->url());
    $others = array_filter(Procedures::categories(), fn ($c) => $c['key'] !== ($category['key'] ?? null));
    $updated = $page->updated_at ?? $page->published_at;
@endphp
@extends('layouts.site')

@section('body_class', 'page-inner')
@section('no_breadcrumbs', '1')

@section('content')
@include('partials.sections', ['area' => 'banner:'.$locale])

<div class="inner">
    <article class="inner__main">
        @include('partials.breadcrumbs')
        <header class="inner__head">
            <h1>{{ $page->heading() }}</h1>
            @if ($page->excerpt)<p class="inner__sub">{{ $page->excerpt }}</p>@endif
            <p class="inner__author">
                <span class="inner__author-k">{{ $en ? 'Written by' : 'نویسنده' }}</span>
                <a href="{{ site_url($en ? 'about-us' : 'درباره-دکتر-فرهود-گوراوانچی') }}">{{ config('clinic.i18n.'.$locale.'.doctor_name') }}</a>
                @if ($updated)
                    · {{ $en ? 'Updated' : 'به‌روزرسانی' }} <time datetime="{{ $updated->toDateString() }}">{{ $en ? $updated->format('F j, Y') : fa_digits($updated->toDateString()) }}</time>
                @endif
                <br>{{ config('clinic.i18n.'.$locale.'.job_title') }}
            </p>
        </header>

        @if ($built)
            @include('partials.sections', ['area' => 'page:'.$page->id])
        @else
            @if ($page->image_url)
                <img class="page-image" src="{{ $page->image_url }}" alt="{{ $page->title }}" width="1200" height="675" fetchpriority="high">
            @endif
            <div class="prose">{!! $page->body !!}</div>
        @endif

        @if ($articles->isNotEmpty())
            <aside class="related">
                <h2>{{ __('site.read_more') }}</h2>
                <ul>
                    @foreach ($articles as $article)
                        <li><a href="{{ $article->url() }}">{{ $article->title }}</a></li>
                    @endforeach
                </ul>
            </aside>
        @endif
    </article>

    <aside class="inner__side">
        @if ($category)
            <nav class="side-box" aria-label="{{ $category['label'] }}">
                <p class="side-box__title">{{ $category['label'] }}</p>
                <ul>
                    @foreach ($category['items'] as $item)
                        <li><a href="{{ $item['url'] }}" @if ($item['url'] === $page->url()) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif
        @foreach (array_slice($others, 0, 3) as $cat)
            <a class="side-promo" href="{{ $cat['url'] }}">
                <img src="{{ $cat['image'] }}" alt="" width="400" height="500" loading="lazy" decoding="async">
                <span>{{ $cat['label'] }}</span>
            </a>
        @endforeach
    </aside>
</div>

@include('partials.sections', ['area' => 'after:'.$locale])
@endsection
