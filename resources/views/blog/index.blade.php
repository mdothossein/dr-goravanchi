@extends('layouts.site')

@section('content')
<section class="wrap">
    <header class="page-head">
        <h1>{{ __('site.blog') }}</h1>
        <p class="lead">{{ __('site.blog_description') }}</p>
    </header>

    @forelse ($articles as $article)
        <article class="card">
            <h2><a href="{{ $article->url() }}">{{ $article->title }}</a></h2>
            @if ($article->metaDescription())
                <p>{{ $article->metaDescription() }}</p>
            @endif
        </article>
    @empty
        <p>{{ __('site.no_articles') }}</p>
    @endforelse

    {{ $articles->links('partials.pagination') }}
</section>
@endsection
