@extends('layouts.site')

@section('content')
<article class="wrap">
    <header class="page-head">
        <h1>{{ $page->heading() }}</h1>
        @if ($page->excerpt)
            <p class="lead">{{ $page->excerpt }}</p>
        @endif
    </header>

    @if ($page->image_url)
        <img class="page-image" src="{{ $page->image_url }}" alt="{{ $page->title }}" width="1200" height="675" fetchpriority="high">
    @endif

    <div class="prose">
        {!! $page->body !!}
    </div>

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
@endsection
