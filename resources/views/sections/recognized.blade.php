<section class="recognized">
    @if ($s->get('background'))<img class="recognized__bg" src="{{ $s->get('background') }}" alt="" width="1425" height="1200" loading="lazy" decoding="async">@endif
    <div class="recognized__grid">
        <div class="recognized__text">
            <h2 class="display display--light">{{ $s->get('title') }}</h2>
            @if ($s->get('script'))<p class="script">{{ $s->get('script') }}</p>@endif
            @if ($s->get('kicker_1') || $s->get('kicker_2'))
                <p class="recognized__kicker">{{ $s->get('kicker_1') }} <strong>{{ $s->get('kicker_2') }}</strong></p>
            @endif
            @if ($s->get('text'))<p>{{ $s->get('text') }}</p>@endif
            @if ($s->get('button_text') && $s->get('button_url'))
                <a class="btn-black" href="{{ $s->get('button_url') }}" rel="noopener">{{ $s->get('button_text') }} <span class="btn-black__arrow" aria-hidden="true">{{ $arrow }}</span></a>
            @endif
        </div>
        @if ($s->get('phone_image'))
            <img class="recognized__phone-img" src="{{ $s->get('phone_image') }}" alt="" width="1334" height="959" loading="lazy" decoding="async">
        @elseif ($s->get('phone_images'))
            <div class="phone" aria-hidden="true">
                <div class="phone__screen">
                    <div class="phone__bar"><span class="phone__avatar"><img src="{{ config('clinic.image') }}" alt="" width="64" height="64" loading="lazy"></span><span>dr.goravanchi</span></div>
                    <div class="phone__grid">
                        {{-- repeated so the screen is always full, like a real feed --}}
                        @foreach ([...$s->get('phone_images'), ...$s->get('phone_images'), ...$s->get('phone_images')] as $p)
                            @if (! empty($p['image']))<img src="{{ $p['image'] }}" alt="" width="300" height="300" loading="lazy" decoding="async">@endif
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
    @if ($logos = $s->get('logos', []))
        <div class="recognized__logos">
            @if ($s->get('logos_label'))<span>{{ $s->get('logos_label') }}</span>@endif
            @foreach ($logos as $l)
                @if (! empty($l['image']))<img src="{{ $l['image'] }}" alt="{{ $l['alt'] ?? '' }}" width="240" height="60" loading="lazy">@endif
            @endforeach
        </div>
    @endif
</section>
