{{-- Hero: video (or photo), H1 eyebrow, big name, copper script --}}
@php($overlay = max(0, min(90, (int) $s->get('overlay', 45))) / 100)
<section class="hero" data-overlay="{{ $overlay }}">
    @if ($s->get('video'))
        <video class="hero__media" autoplay muted loop playsinline preload="auto" @if ($s->get('poster')) poster="{{ $s->get('poster') }}" @endif>
            <source src="{{ $s->get('video') }}" type="video/mp4">
        </video>
    @elseif ($s->get('image'))
        <img class="hero__media hero__media--bw" src="{{ $s->get('image') }}" alt="" width="1600" height="900" fetchpriority="high" decoding="async">
    @endif
    <div class="hero__shade hero__shade--{{ (int) round($overlay * 10) }}"></div>
    <div class="hero__content">
        @if ($s->get('eyebrow'))
            @if ($first)<h1 class="hero__eyebrow">{{ $s->get('eyebrow') }}</h1>@else<p class="hero__eyebrow">{{ $s->get('eyebrow') }}</p>@endif
        @endif
        <p class="hero__title" aria-hidden="true">
            <span class="hero__name">{{ $s->get('name') }}</span>
            @if ($s->get('script'))<span class="hero__script">{{ $s->get('script') }}</span>@endif
        </p>
    </div>
</section>
