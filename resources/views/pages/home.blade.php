@php
    $area = 'home:'.app()->getLocale();
    $sections = \App\Models\Section::forArea($area);
    $first = $sections->first();
    $heroH1 = $first?->type === 'hero' && $first->get('eyebrow');
@endphp
@extends('layouts.site')

@section('body_class', ($first?->type === 'hero' ? 'has-hero ' : '').'page-home')

@push('preload')
<link rel="preload" href="{{ asset('fonts/mrs-saint-delafield-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
@endpush

@section('content')
@unless ($heroH1)
    {{-- the builder's first section is not a hero: keep exactly one H1 on the page --}}
    <header class="wrap page-head"><h1>{{ $page?->heading() ?? config('site.locales.'.app()->getLocale().'.home_title') }}</h1></header>
@endunless

@include('partials.sections', ['area' => $area, 'h1' => true])

@if ($page?->body)
<section class="wrap prose home-body">
    {!! $page->body !!}
</section>
@endif
@endsection
