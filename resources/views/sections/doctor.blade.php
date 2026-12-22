<section class="doctor">
    <div class="doctor__grid">
        <div class="doctor__text">
            <h2 class="display">
                <span>{{ $s->get('title_1') }}</span>
                @if ($s->get('title_2'))<span>{{ $s->get('title_2') }}</span>@endif
            </h2>
            @if ($s->get('script'))<p class="script">{{ $s->get('script') }}</p>@endif
            @if ($s->get('text'))<p class="doctor__bio">{{ $s->get('text') }}</p>@endif

            @if ($badges = $s->get('badges', []))
                <ul class="badges">
                    @foreach ($badges as $b)
                        @if (! empty($b['image']))
                            <li class="badges__logo"><img src="{{ $b['image'] }}" alt="{{ $b['title'] ?? '' }}" width="160" height="160" loading="lazy"></li>
                        @endif
                        @if (! empty($b['title']))
                            <li><strong>{{ $b['title'] }}</strong>{{ $b['subtitle'] ?? '' }}</li>
                        @endif
                    @endforeach
                </ul>
            @endif

            @if ($s->get('button_text') && $s->get('button_url'))
                <a class="btn-black" href="{{ $s->get('button_url') }}">{{ $s->get('button_text') }} <span class="btn-black__arrow" aria-hidden="true">{{ $arrow }}</span></a>
            @endif
        </div>

        <div class="doctor__visual">
            @if ($s->get('image'))
                <figure class="arch arch--doctor">
                    <img src="{{ $s->get('image') }}" alt="{{ $s->get('script') }}" width="1280" height="1210" loading="lazy" decoding="async">
                </figure>
            @endif
        </div>
    </div>
    @if ($s->get('sketch', true))
        <div class="doctor__skyline">@include('partials.tehran-skyline')</div>
    @endif
</section>
