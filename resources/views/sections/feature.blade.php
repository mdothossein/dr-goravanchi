<section class="aesthetic">
    <div class="wrap aesthetic__grid">
        <div class="aesthetic__media">
            @if ($s->get('video'))
                <video autoplay muted loop playsinline preload="metadata" @if ($s->get('poster')) poster="{{ $s->get('poster') }}" @endif>
                    <source src="{{ $s->get('video') }}" type="video/mp4">
                </video>
            @elseif ($s->get('image') || $s->get('poster'))
                <img src="{{ $s->get('image') ?: $s->get('poster') }}" alt="" width="800" height="1000" loading="lazy" decoding="async">
            @endif
        </div>
        <div class="aesthetic__text">
            @if ($s->get('kicker'))<p class="aesthetic__kicker">{{ $s->get('kicker') }}</p>@endif
            <h2 class="display">{{ $s->get('title') }}</h2>
            @if ($s->get('text'))<p>{{ $s->get('text') }}</p>@endif
            @if ($s->get('button_text') && $s->get('button_url'))
                <a class="btn-black" href="{{ $s->get('button_url') }}">{{ $s->get('button_text') }} <span class="btn-black__arrow" aria-hidden="true">{{ $arrow }}</span></a>
            @endif
        </div>
    </div>
</section>
