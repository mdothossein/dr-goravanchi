<section class="wrap prose builder-text">
    @if ($s->get('title'))<h2>{{ $s->get('title') }}</h2>@endif
    {!! \App\Support\Content\HtmlSanitizer::clean($s->get('content')) !!}
</section>
