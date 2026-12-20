@extends('layouts.site')

@section('body_class', 'page-home')

@section('content')
{{-- Placeholder home. The Ghavami-style design (hero, stats, procedures, results, reviews, booking) replaces this next. --}}
<section class="hero">
    <div class="wrap">
        <h1>{{ $page?->heading() ?? config('clinic.i18n.'.app()->getLocale().'.doctor_name').' – '.config('clinic.i18n.'.app()->getLocale().'.job_title') }}</h1>
        @if ($page?->excerpt)
            <p class="lead">{{ $page->excerpt }}</p>
        @endif
        <a class="btn" href="tel:{{ config('clinic.telephone') }}">{{ __('site.book_consultation') }}</a>
    </div>
</section>

@if ($page?->body)
<section class="wrap prose">
    {!! $page->body !!}
</section>
@endif
@endsection
