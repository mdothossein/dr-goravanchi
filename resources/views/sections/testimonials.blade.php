@php($items = array_values($s->get('items', [])))
<section class="reviews">
    <div class="reviews__grid">
        <div class="reviews__head">
            <h2 class="display">
                <span>{{ $s->get('title_1') }}</span>
                @if ($s->get('title_2'))<span>{{ $s->get('title_2') }}</span>@endif
            </h2>
            @if ($s->get('script'))<p class="script">{{ $s->get('script') }}</p>@endif
        </div>
        @if ($s->get('photo_a'))
            <figure class="reviews__photo reviews__photo--a">
                <img src="{{ $s->get('photo_a') }}" alt="" width="600" height="800" loading="lazy" decoding="async">
                @if ($s->get('label'))<figcaption>— {{ $s->get('label') }} —</figcaption>@endif
            </figure>
        @endif
        @foreach (array_slice($items, 0, 2) as $i => $item)
            <blockquote class="quote quote--{{ $i === 0 ? 'a' : 'b' }}">
                <p>{{ $item['quote'] ?? '' }}</p>
                @if (! empty($item['author']))<footer>— {{ $item['author'] }}</footer>@endif
            </blockquote>
        @endforeach
        @if ($s->get('photo_b'))
            <figure class="reviews__photo reviews__photo--b">
                <img src="{{ $s->get('photo_b') }}" alt="" width="600" height="800" loading="lazy" decoding="async">
                @if ($s->get('label'))<figcaption>— {{ $s->get('label') }} —</figcaption>@endif
            </figure>
        @endif
        @foreach (array_slice($items, 2) as $item)
            <blockquote class="quote quote--more">
                <p>{{ $item['quote'] ?? '' }}</p>
                @if (! empty($item['author']))<footer>— {{ $item['author'] }}</footer>@endif
            </blockquote>
        @endforeach
        @if ($s->get('more_text') && $s->get('more_url'))
            <p class="reviews__more"><a class="btn-black" href="{{ $s->get('more_url') }}">{{ $s->get('more_text') }} <span class="btn-black__arrow" aria-hidden="true">{{ $arrow }}</span></a></p>
        @endif
    </div>
</section>
