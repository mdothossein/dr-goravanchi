<div class="logos">
    @foreach ($s->get('items', []) as $l)
        @if (! empty($l['image']))
            @if (! empty($l['url']))<a href="{{ $l['url'] }}" rel="noopener">@endif
            <img src="{{ $l['image'] }}" alt="{{ $l['alt'] ?? '' }}" width="160" height="80" loading="lazy">
            @if (! empty($l['url']))</a>@endif
        @endif
    @endforeach
</div>
