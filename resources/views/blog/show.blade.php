@extends('layouts.site')

@section('content')
<article class="wrap">
    <header class="page-head">
        <h1>{{ $article->title }}</h1>
        <p class="meta">
            @if ($article->published_at)
                {{ __('site.published') }}:
                <time datetime="{{ $article->published_at->toDateString() }}">
                    {{ app()->getLocale() === 'fa' ? fa_digits($article->published_at->toDateString()) : $article->published_at->format('j F Y') }}
                </time>
                ·
            @endif
            {{ __('site.reviewed_by') }}
        </p>
    </header>

    @if ($article->image_url)
        <img class="page-image" src="{{ $article->image_url }}" alt="{{ $article->title }}" width="1200" height="675" fetchpriority="high">
    @endif

    <div class="prose">
        {!! $article->body !!}
    </div>

    @if ($article->page?->isPublished())
        <p class="related">{{ __('site.related_service') }}: <a href="{{ $article->page->url() }}">{{ $article->page->title }}</a></p>
    @endif
</article>
@endsection
