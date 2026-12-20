@php
    // unmatched URLs never reach SetLocale: pick the language from the path
    if (str_starts_with(request()->getPathInfo(), '/en/')) { app()->setLocale('en'); }
    seo()->title(__('site.not_found'))->noindex();
@endphp
@extends('layouts.site')

@section('content')
<section class="wrap page-head">
    <h1>{{ __('site.not_found') }}</h1>
    <p><a class="btn" href="{{ site_url() }}">{{ __('site.back_home') }}</a></p>
</section>
@endsection
