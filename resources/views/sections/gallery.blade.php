<section class="wrap gallery">
    @if ($s->get('title'))<h2 class="display">{{ $s->get('title') }}</h2>@endif
    <div class="gallery__grid">
        @foreach ($s->get('items', []) as $item)
            @if (! empty($item['image']))
                <figure class="gallery__item">
                    @if (! empty($item['url']))<a href="{{ $item['url'] }}">@endif
                    <img src="{{ $item['image'] }}" alt="{{ $item['caption'] ?? '' }}" width="600" height="600" loading="lazy" decoding="async">
                    @if (! empty($item['url']))</a>@endif
                    @if (! empty($item['caption']))<figcaption>{{ $item['caption'] }}</figcaption>@endif
                </figure>
            @endif
        @endforeach
    </div>
</section>
