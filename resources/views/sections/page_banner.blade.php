<section class="pbanner">
    @if ($s->get('background'))
        <img class="pbanner__bg" src="{{ $s->get('background') }}" alt="" width="2160" height="540" decoding="async">
    @else
        <div class="pbanner__sketch">@include('partials.tehran-sketch', ['class' => 'tehran--banner'])@include('partials.tehran-sketch', ['class' => 'tehran--banner tehran--banner-2'])</div>
    @endif
    <p class="pbanner__title" aria-hidden="true"><span>{{ $s->get('title_1') }}</span><span>{{ $s->get('title_2') }}</span></p>
    @if ($s->get('person'))
        <img class="pbanner__person" src="{{ $s->get('person') }}" alt="" width="1280" height="1210" decoding="async">
    @endif
    @if ($s->get('box_text'))
        <a class="pbanner__box" href="{{ $s->get('box_url') ?: '#' }}">
            <span class="pbanner__box-text">{{ $s->get('box_text') }} <u>{{ $s->get('box_link_text') }}</u></span>
            @foreach (array_slice($s->get('box_images', []), 0, 1) as $b)
                @if (! empty($b['image']))<img src="{{ $b['image'] }}" alt="" width="220" height="220" loading="lazy">@endif
            @endforeach
        </a>
    @endif
</section>
