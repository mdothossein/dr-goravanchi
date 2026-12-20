@php
    if (str_starts_with(request()->getPathInfo(), '/en/')) { app()->setLocale('en'); }
    seo()->title(__('site.gone'))->noindex();
@endphp
@extends('layouts.site')

@section('content')
<section class="wrap page-head">
    <h1>{{ __('site.gone') }}</h1>
    <p><a class="btn" href="{{ site_url() }}">{{ __('site.back_home') }}</a></p>
</section>
@endsection
