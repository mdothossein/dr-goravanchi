@php
    $items = array_values($s->get('items', []));
    // interlocking pyramid: 3, 2, 1, then repeat
    $rows = [];
    for ($i = 0, $size = 3; $i < count($items); $i += $size, $size = $size === 1 ? 3 : $size - 1) {
        $rows[] = array_slice($items, $i, $size);
    }
@endphp
<section class="procedures" id="procedures">
    <header class="section-head">
        <h2 class="display display--center">{{ $s->get('title') }}</h2>
        @if ($s->get('subtitle'))<p class="section-head__sub">— {{ $s->get('subtitle') }} —</p>@endif
    </header>

    <div class="diamonds">
        @foreach ($rows as $row)
            <div class="diamonds__row">
                @foreach ($row as $item)
                    <a class="diamond" href="{{ $item['url'] ?? '#' }}">
                        @if (! empty($item['image']))<img src="{{ $item['image'] }}" alt="" width="800" height="800" loading="lazy" decoding="async">@endif
                        <span class="diamond__label">{{ $item['label'] ?? '' }} <span class="diamond__arrow" aria-hidden="true">{{ $arrow }}</span></span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>

    @if ($s->get('catalogue', true))
        <div class="wrap catalogue">
            <h3 class="catalogue__title">{{ __('home.procedures_all') }}</h3>
            <div class="catalogue__grid">
                @foreach (\App\Support\Procedures::categories() as $cat)
                    <div>
                        <p class="catalogue__head">{{ $cat['label'] }}</p>
                        <ul>
                            @foreach ($cat['items'] as $item)
                                <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
